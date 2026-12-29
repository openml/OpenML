<?php
class Api_splits extends CI_Controller {
  
  function __construct() {
    parent::__construct();
    
    $this->content_folder_modulo = 10000; // DO NOT CHANGE
    $this->directory = DATA_PATH . '/.cache/tasks/';
    
    $this->load->model('Dataset');
    $this->load->model('Task');
    $this->load->model('Task_inputs');
    $this->load->model('Estimation_procedure');
    $this->load->model('Log');
    $this->load->model('Run');
    
    $this->load->helper('file_upload');
    
    $this->db = $this->load->database('read',true);
    $this->task_types = array(1, 2, 3, 6, 7, 9, 10, 11);
    $this->challenge_types = array(9);
    $this->evaluation = APPPATH . 'third_party/OpenML/Java/evaluate.jar';
    $this->eval_engine_config = " -config 'cache_allowed=false;server=".BASE_URL.";api_key=".API_KEY."' ";
  }
  
  function different_predictions($run_ids) {
    if (is_cs_natural_numbers($run_ids) == false) {
      die('run id input not safe. ');
    }
    
    $parsed_run_ids = array_map('intval', explode(',', $run_ids));
    $run_query = $this->Run->db->where_in("rid", $parsed_run_ids)->get('run');
    $runs = $run_query->result();
    if (count($runs) == 0) {
      die('no runs found.');
    }
    
    $task_id = $runs[0]->task_id;
    
    $command = 'java -jar ' . escapeshellarg($this->evaluation) . ' -f ' . escapeshellarg('different_predictions') . ' -t ' . escapeshellarg($task_id) . ' -r ' . escapeshellarg($run_ids) . $this->eval_engine_config;
    
    $this->Log->cmd('API Splits::different_predictions(' . $run_ids . ')', $command);
    
    if (function_enabled('system')) {
      header('Content-type: text/plain');
      system(CMD_PREFIX . $command);
    } else {
      die('failed to generate arff file: php "system" function disabled. ');
    }
  }
  
  function all_wrong($run_ids) {
    if (is_cs_natural_numbers($run_ids) == false) {
      die('run id input not safe. ');
    }
    
    $runs = $this->Run->getWhere('`rid` IN (' . $run_ids . ')');
    if (count($runs) == 0) {
      die('no runs found.');
    }
    
    $task_id = $runs[0]->task_id;
    
    $command = 'java -jar ' . escapeshellarg($this->evaluation) . ' -f ' . escapeshellarg('all_wrong') . ' -t ' . escapeshellarg($task_id) . ' -r ' . escapeshellarg($run_ids) . $this->eval_engine_config;
    
    $this->Log->cmd('API Splits::all_wrong(' . $run_ids . ')', $command);
    
    if (function_enabled('system')) {
      header('Content-type: text/plain');
      system(CMD_PREFIX . $command);
    } else {
      die('failed to generate arff file: php "system" function disabled. ');
    }
  }
  
  function challenge($task_id, $testtrain, $offset_arg, $size_arg) {
    if (is_numeric($task_id) == false) {
      die('argument 1 should be numeric');
    }
    if (in_array($testtrain, array('test', 'train')) == false) {
      die('argument 2 should be in {test,train}');
    }
    $offset = "";
    $size = "";
    if (is_numeric($offset_arg)) {
      $offset = ' -o ' . escapeshellarg($offset_arg) . ' ';

      if (is_numeric($size_arg)) {
        $size = ' -size ' . escapeshellarg($size_arg) . ' ';
      }
    }

    $task = $this->Task->getById($task_id);
    if ($task === false || in_array($task->ttid, $this->challenge_types) === false) {
      die('Task not valid challenge.');
    }

    $command = 'java -jar ' . escapeshellarg($this->evaluation) . ' -f ' . escapeshellarg('challenge') . ' -t ' . escapeshellarg($task_id) . ' -mode ' . escapeshellarg($testtrain) . ' ' . $offset . $size . $this->eval_engine_config;
    
    $this->Log->cmd('API Splits::challenge(' . $task_id . ', ' . $testtrain . ')', $command);
    
    if (function_enabled('system')) {
      header('Content-type: text/plain');
      system(CMD_PREFIX . $command);
    } else {
      die('failed to generate arff file: php "system" function disabled. ');
    }
  }
  
  function merge_datasets($task_id) {
    $this->abort_on_invalid_task($task_id);
    $dir_idx = floor($task_id / $this->content_folder_modulo) * $this->content_folder_modulo;
    $directory = $this->directory . '/' . $dir_idx . '/' . $task_id;
    
    $filepath = $directory . '/merged_dataset.arff';
    if (file_exists($filepath) == false) {
      $this->generate("merge_datasets", $task_id, $filepath);
    }
    
    header('Content-type: text/plain');
    header('Content-Length: ' . filesize($filepath));
    readfile_chunked($filepath);
  }
  
  function get($task_id) {
    $this->abort_on_invalid_task($task_id);
    # Splits are generated and cached on the fly. In case a request is writing the 
    # splits to disk, a second request may see the partially written file. To avoid
    # reading that partial file, we must acquire a lock during writing. Because the 
    # split file is being written to from a Java subprocess, we lock a proxy file.

    $dir_idx = floor($task_id / $this->content_folder_modulo) * $this->content_folder_modulo;
    $directory = $this->directory . '/' . $dir_idx . '/' . $task_id;

    # This is to avoid a race condition in the creation of the cache directory itself
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
      log_message('error', "Failed to create task cache directory: " . $directory);
      die("Unable to process request. Please contact the developers");
    }
    
    $split_path = $directory . '/splits.arff';
    $lock_path = $directory . '/splits.arff.lock';

    $lock = fopen($lock_path, 'c');
    if (!flock($lock, LOCK_EX)) {
      fclose($lock);
      log_message('error', "Failed to acquire lock on: " . $lock_path);
      die("Unable to process request. Please contact the developers");
    }

    if (file_exists($split_path) == false) {
      $this->generate("generate_folds", $task_id, $split_path);
    }
    fclose($lock);
    
    header('Content-type: text/plain');
    header('Content-Length: ' . filesize($split_path));
    readfile_chunked($split_path);
  }

  private function abort_on_invalid_task($task_id) {
    $task = $this->Task->getById((int)$task_id);
    // JvR: in hindsight, this check belongs in the eval engine, and not here.
    if ($task === false || in_array($task->ttid, $this->task_types) === false) {
      http_response_code($this->config->item('general_http_error_code'));
      die('Task not providing datasplits.');
    }
  }
  
  private function generate($function, $task_id, $filepath) {
    $this->abort_on_invalid_task($task_id);
    $values = $this->Task_inputs->getTaskValuesAssoc($task_id);
    
    // TODO: very important. sanity check input
    $testset_str = array_key_exists('custom_testset', $values) && is_cs_natural_numbers($values['custom_testset']) ? '-test "' . $values['custom_testset'] . '"' : '';
    
    $command = 'java -jar ' . escapeshellarg($this->evaluation) . ' -f ' . escapeshellarg($function) . ' -id ' . escapeshellarg($task_id) . ' ' . $this->eval_engine_config;

    if (array_key_exists('custom_testset', $values)) {
      $command .= '-test ' . escapeshellarg($values['custom_testset']) . ' ';
    }

    $command .= ' -o ' . escapeshellarg($filepath);
    
    if (function_enabled('exec')) {
      header('Content-type: text/plain');
      $result_status = 0;
      // note that result does not need to be displayed, this 
      // is just a generate function
      $result = array();
      exec(CMD_PREFIX . $command, $result, $return_status);
      
      if ($return_status != 0 && defined('EMAIL_API_LOG')) {
        $to      = EMAIL_API_LOG;
        $subject = 'OpenML API [' . $function . '] Exception: ' . $result_status;
        $content = 'Time: ' . now() . "\nTask_id:" . $task_id . "\nOutput: " . implode("\n", $result);
        sendEmail($to, $subject, $content, 'text');
        http_response_code($this->config->item('general_http_error_code'));
        die('failed to perform action ' . $function . '. Evaluation Engine result send to EMAIL_API_LOG account.');
      }
      
      if ($return_status != 0) {
        http_response_code($this->config->item('general_http_error_code'));
        die('failed to perform action ' . $function . '. Evaluation Engine result omitted (no EMAIL_API_LOG defined). ');
      }
    } else {
      http_response_code($this->config->item('general_http_error_code'));
      die('failed to perform action ' . $function . ': php "exec" function disabled. ');
    }
  }
}
?>

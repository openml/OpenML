<?php
class Data extends CI_Controller {

  function __construct() {
    parent::__construct();

    $this->controller = strtolower(get_class ($this));
    $this->nr_segments = count($this->uri->segments);
    
    $this->load->Library('ion_auth');
    $this->load->Model('Author');
    $this->load->Model('Database_singleton');
    
    
    // ------------- EVERYTHING BELOW SHOULD NOT BE IN CONSTRUCTOR -------------
    //               (because of undesired return statement)
    $this->database_connection_error = true;
    if ($this->Database_singleton->connected()) {
      $this->database_connection_error = false;
    } else {
      return;
    }
    
    // authentication
    $getPostHash = @$this->input->get_post('api_key');
    $this->provided_hash = is_string($getPostHash) && $getPostHash !== '';
    $this->provided_valid_hash = $this->provided_hash ? $this->Author->getWhere(array('session_hash' => $getPostHash, "active"=>1)) : false;
    $this->authenticated = $this->provided_valid_hash || $this->ion_auth->logged_in();
    $this->user_id = false;
    if($this->provided_valid_hash) {
      $this->user_id = $this->provided_valid_hash[0]->id;
    } elseif($this->ion_auth->logged_in()) {
      $this->user_id = $this->ion_auth->user()->row()->id;
    }
    
    // in the case of session hash authentication, destroy the session (ION AUTH Can't be used anymore)
    if ($this->provided_valid_hash && !$this->ion_auth->logged_in()) {
      $this->session->sess_destroy();
    }
  }
  
  public function v1(...$args) {
    $this->load->Model('data/v1/Data_server');
    $this->bootstrap('1');
  }
  
  private function bootstrap($version) {
    if ($this->database_connection_error) {
      die('Database connection error. Usually due to high server load. Please wait N seconds and try again. ');
    }
    
    $segs = $this->uri->segment_array();

    $controller = array_shift($segs);
    $this->version = array_shift($segs);
    $function = array_shift($segs);

    $function_whitelist = array('download', 'view', 'get_csv');

    if (!in_array($function, $function_whitelist)) {
      http_response_code(404);
      echo 'Function not valid.';
      return;
    }

    if (!$segs) {
      http_response_code(400);
      echo 'Missing value for argument id.';
      return;
    }

    if (count($segs) > 2) {
      http_response_code(400);
      echo 'Expected at most two arguments: id (required) and name (optional).';
      return;
    }
    
    call_user_func_array(array($this->Data_server, $function), $segs);
  }
  
  /* LEGACY START */
  function download($id, $name = 'undefined') {
    $this->load->Model('data/v1/Data_server');
    $this->Data_server->download($id, $name);
  }
  
  function view($id, $name = 'undefined') {
    $this->load->Model('data/v1/Data_server');
    $this->Data_server->view($id, $name);
  }
  
  function get_csv($id, $name = 'undefined') {
    $this->load->Model('data/v1/Data_server');
    $this->Data_server->get_csv($id, $name);
  }
}
?>

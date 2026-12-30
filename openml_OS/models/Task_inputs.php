<?php
class Task_inputs extends MY_Database_Write_Model {
  
  function __construct() {
    parent::__construct();
    $this->table = 'task_inputs';
    $this->id_column = array('task_id', 'input');
  }

  function getTaskValuesAssoc($task_id) {
    $values = $this->getWhere(array("task_id"=>$task_id));
    $res = array();
    if(is_array($values)) {
      foreach($values as $value) {
        $res[$value->input] = $value->value;
      }
    }
    return $res;
  }
}
?>

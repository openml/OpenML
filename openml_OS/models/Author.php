<?php
// deprecated, please don't use.
class Author extends MY_Community_Model {
	
	function __construct()
    {
		parent::__construct();
		$this->table = 'users';
		$this->id_column = 'id';
		$this->deleted_activated = 'id IS NOT NULL ';
    }
    
    function getGamificationSettings($u_id){
      $query = $this->db->select("gamification_visibility")->from($this->table)->where(array("id"=>$u_id));
      return $query->get()->result();
    }
}
?>

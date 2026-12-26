<?php

class Like extends MY_Database_Write_Model {

    function __construct() {
        parent::__construct();
        $this->table = 'likes';
        $this->id_column = 'lid';
        $this->user_id_column = 'user_id';
        $this->knowledge_id_column = 'knowledge_id';
        $this->knowledge_type_column = 'knowledge_type';
        $this->time_column = 'time';
    }

    function getLike($id) {
        $sql = 'SELECT `l`.*
            FROM `' . $this->table . '` AS `l`
            WHERE `l`.`' . $this->id_column . '` = ?';

        return $this->Like->query($sql, array($id));
    }

    function getLikesByUser($userid) {
        $sql = 'SELECT `l`.*
            FROM `' . $this->table . '` AS `l`
            WHERE `l`.`' . $this->user_id_column . '` = ?';

        return $this->Like->query($sql, array($userid));
    }

    function getLikesByType($type) {
        $sql = 'SELECT `l`.*
            FROM `' . $this->table . '` AS `l`
            WHERE `l`.`' . $this->knowledge_type_column . '` = ?';
        return $this->Like->query($sql, array($type));
    }

    function getLikesByUserAndType($userid, $type) {
        $sql = 'SELECT `l`.*
            FROM `' . $this->table . '` AS `l`
            WHERE `l`.`' . $this->user_id_column . '` = ?
            AND `l`.`' . $this->knowledge_type_column . '` = ?';

        return $this->Like->query($sql, array($userid, $type));
    }

    function getLikesByKnowledgePiece($type, $id) {
        $sql = 'SELECT `l`.*
            FROM `' . $this->table . '` AS `l`
            WHERE `l`.`' . $this->knowledge_type_column . '` = ?
            AND `l`.`' . $this->knowledge_id_column . '` = ?';

        return $this->Like->query($sql, array($type, $id));
    }

    function getByIds($u_id, $k_type, $k_id) {
        $sql = 'SELECT `l`.*
            FROM `' . $this->table . '` AS `l`
            WHERE `l`.`' . $this->knowledge_type_column . '` = ?
            AND `l`.`' . $this->knowledge_id_column . '` = ?
            AND `l`.`' . $this->user_id_column . '` = ?';
        return $this->Like->query($sql, array($k_type, $k_id, $u_id));
    }

    function getFromToUser($u_id, $from, $to){
         $sql = 'SELECT `l`.*
            FROM `' . $this->table . '` AS `l`
            WHERE `l`.`' . $this->user_id_column . '` = ?
                AND `'.$this->time_column.'` >= ?';
         $binds = array($u_id, $from);
         if($to!=null){
            $sql.=' AND `'.$this->time_column.'` < ?';
            $binds[] = $to;
         }
        return $this->Like->query($sql, $binds);
    }

    function getFromToKnowledge($k_type, $k_id, $from, $to){
         $sql = 'SELECT `l`.*
            FROM `' . $this->table . '` AS `l`
            WHERE `l`.`' . $this->knowledge_type_column . '` = ?
                AND `l`.`' . $this->knowledge_id_column . '` = ?
                AND `'.$this->time_column.'` >= ?';
         $binds = array($k_type, $k_id, $from);
         if($to!=null){
            $sql.=' AND `'.$this->time_column.'` < ?';
            $binds[] = $to;
         }

        return $this->Like->query($sql, $binds);
    }

    function deleteByIds($u_id, $k_type, $k_id) {
        $sql = 'DELETE FROM `' . $this->table . '`
            WHERE `' . $this->knowledge_type_column . '` = ?
            AND `' . $this->knowledge_id_column . '` = ?
            AND `' . $this->user_id_column . '` = ?';

        return $this->Like->query($sql, array($k_type, $k_id, $u_id));
    }

    function insertByIds($u_id, $k_type, $k_id) {
        $like_data = array(
            $this->user_id_column => $u_id,
            $this->knowledge_type_column => $k_type,
            $this->knowledge_id_column => $k_id
        );

        return $this->Like->insert($like_data);
    }

}

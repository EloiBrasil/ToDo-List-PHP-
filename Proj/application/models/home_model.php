<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Home_model extends CI_Model {

    function __construct() {
        parent::__construct();
    }

    public function addTask($user_id, $task_name, $task_priority) {
        $data = array(
            'user_id' => $user_id,
            'name' => $task_name,
            'priority' => $task_priority,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('tasks', $data);
        return $this->db->insert_id();
    }

    public function getTasksByUserId($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('tasks');
        return $query->result();
    }

    public function completeTask($task_id) {
        $this->db->where('id', $task_id);
        $this->db->update('tasks', array('status' => 'concluida'));
    }

    public function deleteTask($task_id, $user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('id', $task_id);
        $this->db->delete('tasks');
    }
}
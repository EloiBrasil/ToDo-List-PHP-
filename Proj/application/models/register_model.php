<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Register_model extends CI_Model {

    function __construct() {
        parent::__construct();
    }

    public function get_user($username){
        $query = $this->db->where('name', $username)->get('users');
        if($query->num_rows() == 1){
            return $query->row();
        } else{
            return null;
        }
    }

    public function create_user($username, $password) {
        $data = array(
            'name' => $username,
            'password' => $password
        );
         $this->db->insert('users', $data);
         return $this->db->insert_id();
    } 

}
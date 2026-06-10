<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model {

    function __construct(){
        parent::__construct();
    }
   
    // Este único método resolve tudo o que precisamos
    public function get_user($username) {
        $query = $this->db->where('name', $username)->get('users');
        
        if ($query->num_rows() == 1) {
            return $query->row(); // Retorna o objeto com ID, name, password, etc.
        } 
        
        return false;
    }

}
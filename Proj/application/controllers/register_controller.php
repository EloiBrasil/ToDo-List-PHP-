<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Register_controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->model('register_model');
    }

    public function index() {
        $this->form_validation->set_rules('user', 'Usuario', 'required');
        $this->form_validation->set_rules('password', 'Senha', 'required');
        $this->form_validation->set_rules('confirm_password', 'Confirmar Senha', 'required|matches[password]');
        if ($this->form_validation->run() == FALSE) {
            if(validation_errors()){
                $this->session->set_flashdata('error', validation_errors());
            }
            $this->load->view('register');
        } else if($this->register_model->get_user($this->input->post('user'))){
            $this->session->set_flashdata('error', 'Usuario já existe');
            $this->load->view('register');
        } else  {
            $user = $this->input->post('user');
            $password = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            $this->register_model->create_user($user, $password);
            redirect('login_controller', 'refresh'); 
        }

    }

}
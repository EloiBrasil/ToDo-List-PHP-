<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->model('login_model'); 
    }

    public function index() {
        $this->form_validation->set_rules('user', 'Usuario', 'required');
        $this->form_validation->set_rules('password', 'Senha', 'required');

        if ($this->form_validation->run() == FALSE) {
            if(validation_errors()){
                $this->session->set_flashdata('error', validation_errors());
            }
            $this->load->view('login');
            return;
        } 

        $user_input = $this->input->post('user');
        $password_input = $this->input->post('password');

        // 1. Buscamos o usuário UMA única vez
        $user = $this->login_model->get_user($user_input); 
        

        // 2. Se o usuário existir E a senha que está dentro dele (->password) for válida...
        if ($user && password_verify($password_input, $user->password)) {
            
            $this->session->set_userdata('logged_in', $user);
            $this->session->set_userdata('user_id', $user->id);
            $this->session->set_userdata('user_name', $user->name);
            
            $name = $user->name;
            

            $this->session->set_flashdata('success', 'Login bem sucedido');
            redirect('home_controller', 'refresh', $user, $name);
        } else {
            $this->session->set_flashdata('error', 'Usuário ou senha incorretos');
            $this->load->view('login');
        }
}
}
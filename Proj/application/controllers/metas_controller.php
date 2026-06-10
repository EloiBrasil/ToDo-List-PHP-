<?php defined('BASEPATH') OR exit('No direct script access allowed'); 



class Metas_controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->library('form_validation');

        // Verificar se o usuário está logado
        if (!$this->session->userdata('logged_in')) {  
            // Se não estiver logado, redirecionar para a página de login
            redirect('login_controller', 'refresh');
        }
        $this->load->model('metas_model');
    }

    public function index() {
        $user_id = $this->session->userdata('user_id');
        $metas_diarias = $this->metas_model->getMetasByType($user_id, 'diaria');
        $metas_semanal = $this->metas_model->getMetasByType($user_id, 'semanal');
        $data['metas_diarias'] = $metas_diarias;
        $data['metas_semanal'] = $metas_semanal;
        $this->load->view('metas', $data);
    }

    public function createMeta(){
        $this->form_validation->set_rules('title', 'Título', 'required');
        $this->form_validation->set_rules('duration_minutes', 'Duração', 'required|numeric');
        $this->form_validation->set_rules('deadline', 'Prazo', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->index();
        } else if(strtotime($this->input->post('deadline')) < time()) {
            $this->session->set_flashdata('error', 'A data de prazo deve ser no futuro.');
            $this->index();
         }
        
        
        else {
            $data = array(
                'id_users' => $this->session->userdata('user_id'),
                'title' => $this->input->post('title'),
                'tempo' => $this->input->post('duration_minutes'),
                'prazo' => $this->input->post('deadline'),
                'tipo_meta' => $this->input->post('meta_type')
            );

            $this->metas_model->createMeta($data);
            redirect('metas_controller/index', 'refresh');
        }
    }

    public function concluirMeta($meta_id) {
        $idUser = $this->session->userdata('user_id');

        $this->metas_model->conclude($meta_id, $idUser);
        redirect('metas_controller/index', 'refresh');
    }

    public function deleteMeta($meta_id){
        $idUser = $this->session->userdata('user_id');

        $this->metas_model->exclude($meta_id, $idUser);
        redirect('metas_controller/index', 'refresh');
    }
}

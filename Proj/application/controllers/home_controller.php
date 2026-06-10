<?php 
defined('BASEPATH') OR exit('No direct script access allowed');


class Home_controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->library('session');
        // Verificar se o usuário está logado
        if (!$this->session->userdata('logged_in')) {
            // Se não estiver logado, redirecionar para a página de login
            redirect('login_controller', 'refresh');
        }
        $this->load->model('home_model');
        $this->config->load('api', TRUE);


    }

    public function index() {
        // ... suas regras existentes de sessão/login aqui ...
        $user_id = $this->session->userdata('user_id'); // Adapte para a sua variável de ID da sessão

        // 1. Carrega o model de metas
        $this->load->model('metas_model');

        // 2. Coleta os dados que já existiam (exemplo: as tasks)
        $data['name'] = $this->session->userdata('user_name') ?: $this->session->userdata('name');
        $data['tasks'] = $this->home_model->getTasksByUserId($user_id);

        // 3. ADICIONE ESTA LINHA: Busca as 2 últimas metas do usuário no banco
        $data['recent_metas'] = $this->metas_model->getLastTwoMetas($user_id);

        $url = $this->config->item('frases_service_url', 'api');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
        curl_setopt($ch, CURLOPT_USERAGENT, 'ci-frases-client/1.0');

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch) || $httpCode < 200 || $httpCode >= 300) {
            $data['frase'] = "Não foi possível obter a frase do dia.";
        } else {
            $dados_servico = json_decode($response);
            // Suporta formatos: {frase: "..."} ou {texto: "...", autor: "..."}
            if ($dados_servico && isset($dados_servico->frase)) {
                $data['frase'] = $dados_servico->frase;
            } elseif ($dados_servico && isset($dados_servico->texto)) {
                $data['frase'] = $dados_servico->texto;
            } else {
                $data['frase'] = "Não foi possível obter a frase do dia.";
            }
        }
        curl_close($ch);


        $this->load->view('home', $data);



}

    public function add(){
        $user_id = $this->session->userdata('user_id');
        $task_name = $this->input->post('task_name');
        $task_priority = $this->input->post('myselect');
        $this->home_model->addTask($user_id, $task_name, $task_priority);
        redirect('home_controller', 'refresh');
    }

    public function complete($task_id) {
        $this->home_model->completeTask($task_id);
        redirect('home_controller', 'refresh');
    }

    public function delete($task_id) {
        $user_id = $this->session->userdata('user_id');
        $this->home_model->deleteTask($task_id, $user_id);
        redirect('home_controller', 'refresh');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login_controller', 'refresh');
    }

}
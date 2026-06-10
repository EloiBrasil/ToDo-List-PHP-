<?php defined ('BASEPATH') OR exit('No direct script access allowed');



class Metas_model extends CI_Model {

   

    function __construct() {
        parent::__construct();
    }

    
    public function getMetasByType($user_id, $type) {
        $this->db->where('id_users', $user_id);
        $this->db->where('tipo_meta', $type);
        $this->db->order_by('prazo', 'ASC');
        $query = $this->db->get('goals');
        return $query->result();
    }
    public function createMeta($data) {
        $this->db->insert('goals', $data);
        return $this->db->insert_id();
    }

    public function conclude($meta_id, $id_users){
        $this->db->where('id', $meta_id);
        $this->db->where('id_users', $id_users);
        $this->db->update('goals', array('status' => 'concluida'));
    }


    public function exclude($meta_id, $id_users){
        $this->db->where('id', $meta_id);
        $this->db->where('id_users', $id_users);

        $this->db->delete('goals');
    }

    // Adicione esta função dentro da sua classe Metas_model antes do último fechar chaves }
    public function getLastTwoMetas($user_id) {
        $this->db->where('id_users', $user_id);
        $this->db->order_by('id', 'DESC'); // Ordena pelo ID maior (mais recente)
        $this->db->limit(2);               // Limita o resultado a apenas 2 registros
        $query = $this->db->get('goals');
        return $query->result();
    }
}
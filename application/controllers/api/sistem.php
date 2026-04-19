<?php defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH.'/libraries/REST_Controller.php';

class Sistem extends REST_Controller{
    function __construct(){
        parent::__construct();
        $this->limit = 10;
        $this->load->model(array('m_sistem'));

        $status_kasir = $this->m_app->get_status_kasir();
		if (empty($status_kasir)) {
            $this->response(array('error' => 'Anda belum login'), 401);
        }
    }

    /* Log */
    function log_list_get(){
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
                'pencarian' => get_safe('pencarian')
            );

        $start = ($this->get('page') - 1) * $this->limit;

        $data = $this->m_sistem->get_list_log($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }

    function log_get(){
        if(!$this->get('id')){
            $this->response(NULL, 400);
        }
        
        $data['data'] = $this->db->where('id', $this->get('id'))->get('log')->row();
        $data['page'] = 1;
        $data['limit'] = $this->limit;
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Tidak ada data'), 404);
        }
    }

    function log_post(){
        $data = array(
            'waktu' => date('Y-m-d H:i:s'),
            'menu' => $this->input->post('menu'),
            'status' => $this->input->post('status'),
            'url' => $this->input->post('url'),
            'response' => $this->input->post('response')
        );

        $this->db->insert('log', $data);   
    }

    function log_delete(){
        $this->db->where('id', $this->get('id'))->delete('log');   
    }

    function log_all_delete(){
        $this->db->truncate('log');   
    }
    /* Log */

}
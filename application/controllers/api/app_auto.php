<?php defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH.'/libraries/REST_Controller.php';

class App_auto extends REST_Controller{
    function __construct(){
        parent::__construct();
        $this->limit = 50;

    }

    private function start($page){
        return (($page - 1) * $this->limit);
    }
    
	function barang_auto_get(){
        $q = get_safe('q');
        $start = $this->start(get_safe('page'));
        $data = $this->m_app->get_auto_barang($q, $start, $this->limit);
        $this->response($data, 200);
    }
	
	function barang_eceran_auto_get(){
        $q = get_safe('q');
        $start = $this->start(get_safe('page'));
        $data = $this->m_app->get_auto_barang_eceran($q, $start, $this->limit);
        $this->response($data, 200);
    }
	
    function barang_with_stok_auto_get() {
        $q['search']    = get_safe('q');
        $start = $this->start(get_safe('page'));
        $data = $this->m_app->get_auto_barang($q, $start, $this->limit);
        if ((get_safe('page') == 1) & ($q == '')) {
            $pilih[] = array('id'=>'', 'nama' =>'-', 'satuan_kekuatan'=>'');
            $data['data'] = array_merge($pilih, $data['data']);
            $data['total'] += 1;
        }
        $this->response($data, 200);
    }
	
	function anggota_auto_get(){
        $q = get_safe('q');
        $start = $this->start(get_safe('page'));
        $data = $this->m_app->get_auto_anggota($q, $start, $this->limit);
        $this->response($data, 200);
    }
	
}
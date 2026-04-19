<?php defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH.'/libraries/REST_Controller.php';

class Masterdata_auto extends REST_Controller{
    function __construct(){
        parent::__construct();
        $this->limit = 20;

        $status_kasir = $this->m_app->get_status_kasir();
		if (empty($status_kasir)) {
            $this->response(array('error' => 'Anda belum login'), 401);
        }
    }

    private function start($page){
        return (($page - 1) * $this->limit);
    }
	
	function barang_auto_get() {
        $param['search']    = get_safe('q');
		$param['jenissppb'] = get_safe('jenissppb');
        $start = $this->start(get_safe('page'));
        $data = $this->m_masterdata->get_auto_barang($param, $start, $this->limit);
        if ((get_safe('page') == 1) & (get_safe('q') == '')) {
            $pilih[] = array('id'=>'', 'nama' =>'');
            $data['data'] = array_merge($pilih, $data['data']);
            $data['total'] += 1;
        }
        $this->response($data, 200);
    }
	
	function barang_diskon_auto_get() {
        $param['search']    = get_safe('q');
		$param['jenissppb'] = get_safe('jenissppb');
        $start = $this->start(get_safe('page'));
        $data = $this->m_masterdata->get_auto_barang_diskon($param, $start, $this->limit);
        if ((get_safe('page') == 1) & (get_safe('q') == '')) {
            $pilih[] = array('id'=>'', 'nama' =>'');
            $data['data'] = array_merge($pilih, $data['data']);
            $data['total'] += 1;
        }
        $this->response($data, 200);
    }
	
	function label_barang_auto_get() {
        $param['search']    = get_safe('q');
		$param['jenissppb'] = get_safe('jenissppb');
        $start = $this->start(get_safe('page'));
        $data = $this->m_masterdata->get_auto_label_barang($param, $start, $this->limit);
        if ((get_safe('page') == 1) & (get_safe('q') == '')) {
            $pilih[] = array('id'=>'', 'nama' =>'');
            $data['data'] = array_merge($pilih, $data['data']);
            $data['total'] += 1;
        }
        $this->response($data, 200);
    }

    function pabrik_auto_get() {
        $q = $this->get('q');
        $start = $this->start(get_safe('page'));
        $data = $this->m_masterdata->get_auto_pabrik($q, $start, $this->limit);
        if ((get_safe('page') == 1) & ($q == '')) {
            $pilih[] = array('id'=>'', 'nama' =>' ');
            $data['data'] = array_merge($pilih, $data['data']);
            $data['total'] += 1;
        }
        $this->response($data, 200);
    }

    function supplier_auto_get(){
        $q = get_safe('q');
        $start = $this->start(get_safe('page'));
        $data = $this->m_masterdata->get_auto_supplier($q, $start, $this->limit);
        if ((get_safe('page') == 1) & ($q == '')) {
            $pilih[] = array('id'=>'', 'nama' =>' ');
            $data['data'] = array_merge($pilih, $data['data']);
            $data['total'] += 1;
        }
        $this->response($data, 200);
    }
    
    
    function sediaan_auto_get(){
        $q = get_safe('q');
        $start = $this->start(get_safe('page'));
        $data = $this->m_masterdata->get_auto_sediaan($q, $start, $this->limit);
        if ((get_safe('page') == 1) & ($q == '')) {
            $pilih[] = array('id'=>'', 'nama' =>' ');
            $data['data'] = array_merge($pilih, $data['data']);
            $data['total'] += 1;
        }
        $this->response($data, 200);
    }

    function satuan_auto_get(){
        $q = get_safe('q');
        if(!$this->get('view_on')){
            $view_on = '';
        }else{
            $view_on = $this->get('view_on');            
        }

        $start = $this->start(get_safe('page'));
        $data = $this->m_masterdata->get_auto_satuan($q, $view_on, $start, $this->limit);
        if ((get_safe('page') == 1) & ($q == '')) {
            $pilih[] = array('id'=>'', 'nama' =>' ');
            $data['data'] = array_merge($pilih, $data['data']);
            $data['total'] += 1;
        }
        $this->response($data, 200);
    }
	
}
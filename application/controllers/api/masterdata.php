<?php defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH.'/libraries/REST_Controller.php';

class Masterdata extends REST_Controller{
    function __construct(){
        parent::__construct();
        $this->limit = 10;

        $status_kasir = $this->m_app->get_status_kasir();
		if (empty($status_kasir)) {
            $this->response(array('error' => 'Anda belum login'), 401);
        }
    }

    private function start($page){
        return (($page - 1) * $this->limit);
    }
	
	/* barang */
    function barang_get(){
        if(!$this->get('id')){
            $this->response(NULL, 400);
        }
        
        $data['data'] = $this->m_masterdata->get_data_barang($this->get('id'))->row();
        $data['page'] = 1;
        $data['limit'] = $this->limit;
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Tidak ada data'), 404);
        }
    }
    
    function barang_delete(){
        $this->m_masterdata->delete_data_barang($this->get('id'));
    }
    
    function barang_list_get(){
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
                'pencarian' => get_safe('pencarian')
            );

        $start = $this->start($this->get('page'));

        $data = $this->m_masterdata->get_list_barang($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }
    
    function get_kemasan_barang($id_barang) {
        $data = $this->m_masterdata->get_kemasan_barang($id_barang)->result();
        die(json_encode($data));
    }
    
    function barang_post() {
        $data = $this->m_masterdata->save_data_barang();
        $this->response($data, 200); // 200 being the HTTP response code
    }
    
    function kemasan_barang_delete() {
        $this->m_masterdata->delete_data_kemasan_barang($this->get('id'));
    }
    
    function barang_no_post() {
        $data = $this->m_masterdata->save_data_barang_no();
        $this->response($data, 200); // 200 being the HTTP response code
    }

    /* Barang */
	
	/* Diskon */
	
	function diskon_list_get(){
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
                'pencarian' => get_safe('pencarian')
            );

        $start = $this->start($this->get('page'));

        $data = $this->m_masterdata->get_list_diskon($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }
	
	function diskon_post(){
        $diskon = ((post_safe('diskon') !== '')?currencyToNumber(post_safe('diskon')):0);
		$add = array(
                'id' => post_safe('barang'),
                'harga_diskon' => $diskon,
				'keterangan' => post_safe('keterangan'),
				'batas_diskon' => (post_safe('tanggal_diskon') != '')?date2mysql(post_safe('tanggal_diskon')):NULL,
            );
        $id = $this->m_masterdata->update_data_diskon($add);
        $message = array('id' => $id);
        
        $this->response($message, 200); // 200 being the HTTP response code
    }
	
	function diskon_delete(){
        $this->m_masterdata->delete_data_diskon($this->get('id'));
        
    }
	 
	 
	/* Diskon */

    /* Supplier */

    function supplier_get(){
        if(!$this->get('id')){
            $this->response(NULL, 400);
        }
        
        $data['data'] = $this->db->where('id', $this->get('id'))->get('supplier')->row();
        $data['page'] = 1;
        $data['limit'] = $this->limit;
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Tidak ada data'), 404);
        }
    }
    
    function supplier_post(){
        $add = array(
                'id' => $this->get('id'),
                'nama' => post_safe('supplier'),
                'alamat' => post_safe('alamat'),
                'email' => post_safe('email'),
                'telp' => post_safe('telp')
            );
        $id = $this->m_masterdata->update_data_supplier($add);
        $message = array('id' => $id);
        
        $this->response($message, 200); // 200 being the HTTP response code
    }
    
    function supplier_delete(){
        $this->m_masterdata->delete_data_supplier($this->get('id'));
        
    }
    
    function supplier_list_get(){
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
                'pencarian' => get_safe('pencarian')
            );

        $start = $this->start($this->get('page'));

        $data = $this->m_masterdata->get_list_supplier($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }

    /* Supplier */

    /* Sediaan */
    function sediaan_get(){
        if(!$this->get('id')){
            $this->response(NULL, 400);
        }
        
        $data['data'] = $this->db->where('id', $this->get('id'))->get('sediaan')->row();
        $data['page'] = 1;
        $data['limit'] = $this->limit;
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Tidak ada data'), 404);
        }
    }
    
    function sediaan_post(){
        $add = array(
                'id' => $this->get('id'),
                'nama' => post_safe('sediaan')
            );
        $id = $this->m_masterdata->update_data_sediaan($add);
        $message = array('id' => $id);
        
        $this->response($message, 200); // 200 being the HTTP response code
    }
    
    function sediaan_delete(){
        $this->m_masterdata->delete_data_sediaan($this->get('id'));
        
    }
    
    function sediaan_list_get(){
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
                'pencarian' => get_safe('pencarian')
            );

        $start = $this->start($this->get('page'));

        $data = $this->m_masterdata->get_list_sediaan($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }

    /* Sediaan */

    /* Satuan */
    function satuan_get(){
        if(!$this->get('id')){
            $this->response(NULL, 400);
        }
        
        $data['data'] = $this->db->where('id', $this->get('id'))->get('satuan')->row();
        $data['page'] = 1;
        $data['limit'] = $this->limit;
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Tidak ada data'), 404);
        }
    }
    
    function satuan_post(){
        $add = array(
                'id' => $this->get('id'),
                'nama' => post_safe('satuan'),
                'view_on' => post_safe('jenis'),
            );
        $id = $this->m_masterdata->update_data_satuan($add);
        $message = array('id' => $id);
        
        $this->response($message, 200); // 200 being the HTTP response code
    }
    
    function satuan_delete(){
        $this->m_masterdata->delete_data_satuan($this->get('id'));
        
    }
    
    function satuan_list_get(){
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
                'pencarian' => get_safe('pencarian')
            );

        $start = $this->start($this->get('page'));

        $data = $this->m_masterdata->get_list_satuan($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }

    /* Satuan */
	
	
}
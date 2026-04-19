<?php defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH.'/libraries/REST_Controller.php';

class Toko extends REST_Controller{
    function __construct(){
        parent::__construct();
        $this->limit = 10;
		$this->load->model(array('m_toko'));

        $status_kasir = $this->m_app->get_status_kasir();
		if (empty($status_kasir)) {
            $this->response(array('error' => 'Anda belum login'), 401);
        }
    }

    private function start($page){
        return (($page - 1) * $this->limit);
    }
	
	/*STOK OPNAMES*/
    function stok_opnames_get() {
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
            'key' => get_safe('pencarian')
        );

        $start = ($this->get('page') - 1) * $this->limit;

        $data = $this->m_toko->get_list_stok_opname($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }
    
    function stok_opname_post() {
        $data = $this->m_toko->save_stok_opname();
        die(json_encode($data));
    }
    
    function stok_opname_delete() {
        $id = $this->get('id');
        $data = $this->m_toko->stok_opname_delete($id);
        die(json_encode($data));
    }
	
	function get_kemasan_barang_get() {
        $data['id'] = get_safe('id');
        $data['kemasan'] = get_safe('kemasan');
        $data = $this->m_toko->kemasan_load_data($data)->result();
        die(json_encode($data));
    }
    
    /*STOK OPNAMES*/
	
	/*Label Price*/
    function label_harga_get() {
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
            'key' => get_safe('pencarian')
        );

        $start = ($this->get('page') - 1) * $this->limit;

        $data = $this->m_toko->get_list_label_harga($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }
    
	function daftar_label_post() {
        $data = $this->m_toko->save_daftar_label();
        die(json_encode($data));
    }

    function label_price_delete() {
        $data = $this->m_toko->delete_label_price();
        die(json_encode($data));
    }
	
    /*Label Price*/
	
	/*Label Barcode*/
    function label_barcode_get() {
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
            'key' => get_safe('pencarian')
        );

        $start = ($this->get('page') - 1) * $this->limit;

        $data = $this->m_toko->get_list_label_barcode($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }
    
	function daftar_barcode_post() {
        $data = $this->m_toko->save_daftar_barcode();
        die(json_encode($data));
    }

    function label_barcode_delete() {
        $data = $this->m_toko->delete_label_barcode();
        die(json_encode($data));
    }
	
	function label_barcodes_delete() {
        $id = $this->get('id');
        $data = $this->m_toko->label_barcodes_delete($id);
        die(json_encode($data));
    }
	
    /*Label Barcode*/
	
	/*Lembar SO*/
	
	function lembar_so_list_get(){
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
                'pencarian' => get_safe('pencarian')
            );

        $start = $this->start($this->get('page'));

        $data = $this->m_toko->get_list_lembar_so($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }
	
	/*Lembar SO*/
	
	/*Status SO*/
    function status_so_list_get(){
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
                'pencarian' => get_safe('pencarian')
            );

        $start = $this->start($this->get('page'));

        $data = $this->m_toko->get_list_status_so($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }
	
	function aktivating_get() { // aktifasi dan non aktifasi barang
        $param = array(
            'id' => $this->get('id'),
            'value' => $this->get('status')
        );
        $data = $this->m_toko->aktivating_so($param);
        $this->response($data, 200);
    }
	
	/*Status SO*/
	
	/*SO Barang*/
	function so_barang_list_get(){
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
                'pencarian' => get_safe('pencarian')
            );

        $start = $this->start($this->get('page'));

        $data = $this->m_toko->get_list_so_barang($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }
	
	/*SO Barang*/
	
	/*KOREKSI*/
    function koreksi_stoks_get() {
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $search = array(
            'key' => get_safe('pencarian')
        );

        $start = ($this->get('page') - 1) * $this->limit;

        $data = $this->m_toko->get_list_koreksi_stok($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }
	
	function stoks_get() {
        $search = array(
            'jenis' => get_safe('jenis'),
            'awal' => date2mysql(get_safe('awal')),
            'akhir' => date2mysql(get_safe('akhir')),
            'id_barang' => get_safe('nama'),
            'transaksi' => get_safe('transaksi')
        );

        $start = ($this->get('page') - 1) * $this->limit;

        $data = $this->m_toko->get_list_stok($this->limit, $start, $search);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Data tidak ditemukan'), 404);
        }
    }
    
    function koreksi_stok_post() {
        $data = $this->m_toko->save_koreksi_stok();
        $this->response($data, 200); // 200 being the HTTP response code
    }
	
	function sisa_barang_get() {
        $param['barang'] = get_safe('barang');
        $data = $this->m_toko->get_sisa_barang($param)->row();
        die(json_encode($data));
    }
	
	function get_ed_barang_get($id_barang) {
        $data = $this->m_toko->get_ed_barang($id_barang)->result();
        die(json_encode($data));
    }
    
    function koreksi_stok_delete() {
        $id = $this->get('id');
        $data = $this->m_toko->koreksi_stok_delete($id);
        die(json_encode($data));
    }
	/*KOREKSI*/
	
}
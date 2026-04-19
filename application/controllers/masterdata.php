<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Masterdata extends CI_Controller{
    
    function __construct(){
        parent::__construct();
        $this->load->model(array('m_masterdata'));
        
    }

    function index(){
        $data['title'] = "Master Data";
    	$data['active'] = 'Master Data';
        $data['module'] = $this->m_app->get_data_module();
        $this->load->view('admin/admin', $data);
    }

    function barang(){
		$data['satuan'] = $this->m_masterdata->satuan_load_data()->result();
        $data['kemasan'] = $this->m_masterdata->satuan_load_data()->result();
        $data['kategori'] = $this->m_masterdata->kategori_barang_load()->result();
		$data['status'] = $this->m_masterdata->status_barang();
		$data['jenis_margin'] = $this->m_masterdata->get_jenis_margin();
        $this->load->view('admin/masterdata/barang/barang', $data); 
    }

    function supplier(){
        $data['title'] = "Supplier";
        $this->load->view('admin/masterdata/supplier/supplier', $data); 
    }
    
    function diskon() {
        $data['title'] = "Diskon";
		$this->load->view('admin/masterdata/diskon/diskon', $data); 
    }
	
	function get_kemasan_barang($id_barang) {
        $data = $this->m_masterdata->get_kemasan_barang($id_barang)->result();
        die(json_encode($data));
    }

    
    function sediaan_satuan(){
        $data['title'] = "Sediaan & Satuan";
        $this->load->view('admin/masterdata/sediaan_satuan/sediaan_satuan', $data); 
    }

    function sediaan(){
        $data['title'] = "Sediaan";
        $this->load->view('admin/masterdata/sediaan_satuan/sediaan', $data); 
    }

    function satuan(){
        $data['title'] = "Satuan";
        $data['jenis'] = array(''=>'Pilih','Inventory'=>'Inventory','Pemeriksaan'=>'Pemeriksaan');
        $this->load->view('admin/masterdata/sediaan_satuan/satuan', $data); 
    }
    
}
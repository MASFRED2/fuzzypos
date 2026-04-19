<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Toko extends CI_Controller{
    
    function __construct(){
        parent::__construct();
        $this->load->model(array('m_toko'));
        
        
    }

    function index(){
        $data['title'] = "Toko";
    	$data['active'] = 'Toko';
        $data['module'] = $this->m_app->get_data_module();
        $this->load->view('admin/admin', $data);
    }

    /*STOK OPNAME*/
    function stok_opname() {
        $data['kategori'] = $this->m_toko->kategori_barang_load('')->result();
        $this->load->view('admin/toko/stok/stok-opname', $data);
    }
	
	/*Label Price*/
    function label_price() {
        $data['kategori'] = $this->m_toko->kategori_barang_load('')->result();
        $this->load->view('admin/toko/label/label-price', $data);
    }
	
	/*Label Barcode*/
    function label_barcode() {
        $data['kategori'] = $this->m_toko->kategori_barang_load('')->result();
        $this->load->view('admin/toko/label/label-barcode', $data);
    }
	
	/*Lembar SO*/
    function lembar_so() {
        $data['title'] = "Lembar SO";
        $this->load->view('admin/toko/stok_opname/lembar_so', $data);
    }
	
	/*Status SO*/
    function status_so() {
        $data['title'] = "Status SO";
        $this->load->view('admin/admin/toko/status_so/status_so', $data);
    }
	
	/*SO Barang*/
    function so_barang() {
        $data['title'] = "Status SO Barang";
        $this->load->view('admin/toko/so_barang/so_barang', $data);
    }
	
	/*KOREKSI STOK*/
    function koreksi_stok() {
        $this->load->view('admin/toko/stok/koreksi-stok');
    }
    
}
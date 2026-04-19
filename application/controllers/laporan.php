<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller{
    
    function __construct(){
        parent::__construct();
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        $network = 2;
        if (strpos($ip,'192.168.100.') !== false) {
            // local
            $network = 1;
        }
        $this->dg_auth_url = $this->m_app->get_dg_auth_url($network);
        $this->avatar_url = $this->m_app->get_avatar_url($network);
    }

    function index(){
        $data['title'] = "Laporan";
    	$data['active'] = 'Laporan';
        $data['module'] = $this->m_app->get_data_module($this->session->userdata('id_group'));
        $data['avatar_url'] = $this->avatar_url;
        $data['dg_auth_url'] = $this->dg_auth_url;
        $id_user = $this->session->userdata('id_user');
        
        if (!empty($id_user)) {
            $this->load->view('dashboard', $data);
        } else {
            redirect('/');
        }
    }

    function minat_bakat(){
        $data['title'] = "Laporan Minat Bakat";
		$this->load->view('laporan/minat_bakat/minat-bakat', $data);	
    }
	
}

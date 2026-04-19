<?php 
	
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller{
    
    function __construct(){
        parent::__construct();
    }

    function test(){
        $this->load->view('test');
    }

    function index(){
    	$data['title'] = "Admin";
    	$data['active'] = '';
        $data['module'] = $this->m_app->get_data_module();
        $data['page'] = 'home_admin';
		$status_kasir = $this->m_app->get_status_kasir();
        
        if (!empty($status_kasir)) {
            $this->load->view('admin/admin', $data);
        } else {
            redirect(base_url());
        }
    }
	
	
}

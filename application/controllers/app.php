<?php 
	
defined('BASEPATH') OR exit('No direct script access allowed');

class APP extends CI_Controller{
    
    function __construct(){
        parent::__construct();
    }

    function test(){
        $this->load->view('test');
    }

    function index(){
    	$data['title'] = "Home";
    	$data['active'] = '';
        $data['page'] = 'home_page';
		$data['sub_total'] = $this->m_app->get_sub_total();
		$data['cara_bayar'] = $this->m_app->get_bayar();
		$status_kasir = $this->m_app->get_status_kasir();
		if (!empty($status_kasir)) {
			$this->load->view('dashboard', $data);
		} else {
			$this->toko();
        }  
    }
	
	function toko(){
        $data['shift'] = array(
                            '1' => 'Shift 1',
                            '2' => 'Shift 2',
                            '3' => 'Shift 3'
                        );
        $data['shift_now'] = $this->get_shift_now();
        $this->load->view('toko', $data);
    }

    function cek_shift($shift = null){
        if ($shift !== null) {
             $shift_now = $this->get_shift_now();
            if ($shift !== $shift_now) {
                $status = false;
                $message = "Shift saat ini adalah shift <b>".$shift_now."</b><br/> Apakah anda akan tetap menggunakan shift yang anda pilih?";
            }else{
                $status = true;
                $message = "";
            }

            die(json_encode(array('status' => $status, 'shift'=>$shift_now, 'message' => $message)));
        }else{
            die();
        }
       
    }
    private function get_shift_now(){
        $jam7 = strtotime("07:00:00");
        $jam15 = strtotime("15:00:00");
        $jam21 = strtotime("21:00:00");
        $jam6 = strtotime("06:00:00");
        $now = time();
        $shift = '1';
        if (($now >= $jam7) & ($now < $jam15)) {
            $shift = '1';
        }else if (($now >= $jam15) & ($now < $jam21)) {
            $shift = '2';
        }else if (($now >= $jam21) & ($now < $jam6)) {
            $shift = '3';
        }

        return $shift;
    }
	
	function admin(){
    	$data['title'] = "Admin";
    	$data['active'] = '';
        $data['module'] = $this->m_app->get_data_module();
        $data['page'] = 'home_admin';
        
        $this->load->view('admin/admin', $data);

    }
	
	function get_data_penjualan() {
        $data_exist = $this->m_app->get_last_exist_data_penjualan()->row();
        $prethel= explode('-', $data_exist->tanggal);
        $date   = mktime(0, 0, 0, $prethel[1], $prethel[2]-6, $prethel[0]);
        $start  = date("Y-m-d", $date);
        $tgl = createRange($start, $data_exist->tanggal);
        $status = $this->m_app->get_data_penjualan($tgl);
        $result['data'] = array(
                array('type'=>'spline', 'name'=>'Penjualan', 'data'=>$status['penjualan']),
                
            );

        $result['title'] = "Grafik Penjualan";
        foreach ($tgl as $key => $value) {
             $result['tanggal'][] = date('d M', strtotime($value));
        }
       
        die(json_encode($result));

    }
	
}

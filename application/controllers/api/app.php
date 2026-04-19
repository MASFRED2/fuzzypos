<?php defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH.'/libraries/REST_Controller.php';

class App extends REST_Controller{
    function __construct(){
        parent::__construct();
        $this->limit = 100;
        
    }

    private function start($page){
        return (($page - 1) * $this->limit);
    }
	
	function toko(){
        $data['shift'] = array(
                            '1' => 'Shift 1',
                            '2' => 'Shift 2'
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
        $jam12 = strtotime("12:00:00");
        $jam21 = strtotime("21:00:00");
        $jam6 = strtotime("06:00:00");
        $now = time();
        $shift = '1';
        if (($now >= $jam7) & ($now < $jam12)) {
            $shift = '1';
        }else if (($now >= $jam12) & ($now < $jam21)) {
            $shift = '2';
        }

        return $shift;
    }
	
	function masuk_kas_post(){
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		$kas_awal = ((post_safe('kas_awal') !== '')?currencyToNumber(post_safe('kas_awal')):0);
		if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
		//$this->m_app->get_cek_diskon();
		
		$add = array(
                'id' => $this->get('id'),
				'id_komputer' => $ip,
				'kas_awal' => $kas_awal,
				'status_kasir' => 'On',
				'tanggal' => $tgl,
				'jam' => $jam,
				'shift' => post_safe('shift')
            );
        $id = $this->m_app->update_data_masuk_kas($add);
        redirect('');
    }

    function keranjang_get(){
        if(!$this->get('page')){
            $this->response(NULL, 400);
        }

        $start = ($this->get('page') - 1) * $this->limit;

        $data = $this->m_app->get_list_keranjang($this->limit, $start);
        $data['page'] = (int)$this->get('page');
        $data['limit'] = $this->limit;
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Couldn\'t find any users!'), 404);
        }
    }
	
	function sub_total_get(){
        
        $data = $this->m_app->get_sub_total();
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Couldn\'t find any users!'), 404);
        }
    }
	
	function cek_barcode_get(){
        $barcode = $this->get('barcode');
        $data = $this->m_app->get_cek_barcode($barcode);
        
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Couldn\'t find any users!'), 404);
        }
    }

    function masuk_keranjang_post(){
        $sql = "select b.*, b.harga_jual, b.margin_barang_rp 
				from barang b 
				where b.barcode_barang='".$this->get('id')."'";
				
		$harga_barang = $this->db->query($sql)->row()->harga_jual;
		$margin = $this->db->query($sql)->row()->margin_barang_rp;
		
		$add = array(
                'barcode' => $this->get('id'),
				'jumlah' => $this->get('jumlah'),
				'harga' => $harga_barang,
				'margin_barang' => $margin,
				'ip_komputer' => '127.0.0.1'
            );
        $id = $this->m_app->update_data_keranjang($add);
        $message = array('id' => $id);
        
        $this->response($message, 200); // 200 being the HTTP response code
    }
	
	function ambil_barang_post(){
        $satuan_manual = $this->get('satuan_manual');
		$harga = (($this->get('harga') !== '')?currencyToNumber($this->get('harga')):0);
		$add = array(
                'barcode' => $this->get('barcode_barang'),
				'jumlah' => '1',
				'satuan_manual' => $satuan_manual,
				'harga' => $harga,
				'ip_komputer' => '127.0.0.1'
            );
        $barcode_barang = $this->m_app->update_data_ambil_barang($add);
        $message = array('barcode_barang' => $barcode_barang);
        
        $this->response($message, 200); // 200 being the HTTP response code
    }
	
	function pilih_barang_post(){
        $sql = "select b.*, b.harga_jual, b.margin_barang_rp 
				from .barang b 
				where b.barcode_barang='".$this->get('barcode_barang')."'";
				
		$harga_barang = $this->db->query($sql)->row()->harga_jual;
		$margin = $this->db->query($sql)->row()->margin_barang_rp;
		
		$add = array(
                'barcode' => $this->get('barcode_barang'),
				'jumlah' => $this->get('jumlah_barang'),
				'harga' => $harga_barang,
				'margin_barang' => $margin,
				'ip_komputer' => '127.0.0.1'
            );
        $barcode_barang = $this->m_app->update_data_pilih_barang($add);
        $message = array('barcode_barang' => $barcode_barang);
        
        $this->response($message, 200); // 200 being the HTTP response code
    }
	
	function pilih_barang2_post(){
        $sql = "select b.*, b.harga_jual, b.margin_barang_rp 
				from .barang b 
				where b.barcode_barang='".$this->get('barcode_barang')."'";
				
		$harga_barang = $this->db->query($sql)->row()->harga_jual;
		$margin = $this->db->query($sql)->row()->margin_barang_rp;
		
		
		$add = array(
                'barcode' => $this->get('barcode_barang'),
				'jumlah' => $this->get('jumlah'),
				'harga' => $harga_barang,
				'margin_barang' => $margin,
				'ip_komputer' => '127.0.0.1'
            );
        $barcode_barang = $this->m_app->update_data_pilih_barang2($add);
        $message = array('barcode_barang' => $barcode_barang);
        
        $this->response($message, 200); // 200 being the HTTP response code
    }
	
	function produk_keranjang_delete(){
        $this->m_app->delete_data_produk_keranjang($this->get('id'));
        
    }
	
	function simpan_penjualan_post(){
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		$sql = "select lk.*, lk.shift 
				from login_kasir lk 
				where lk.id_komputer = '127.0.0.1' AND lk.status_kasir = 'On' order by lk.id desc limit 0, 1";
				
        $shift_kasir = $this->db->query($sql)->row()->shift;
		$no_transaksi = $this->m_app->get_no_data_transaksi();
		$transaksi_total = $this->m_app->get_total_transaksi();
		$margin_transaksi_total = $this->m_app->get_total_margin_transaksi();
		$diskon_transaksi_total = $this->m_app->get_total_diskon_transaksi();
		$serah = ((post_safe('serah') !== '')?currencyToNumber(post_safe('serah')):0);

		$kembalian = $serah - $transaksi_total;
		$add = array(
                'id' => $this->get('id'),
				'no_transaksi' => $no_transaksi,
				'tanggal' => $tgl,
				'jam' => $jam,
				'total_transaksi' => $transaksi_total,
				'total_margin_transaksi' => $margin_transaksi_total,
				'diskon' => $diskon_transaksi_total,
				'serah_uang' => $serah,
				'kembalian' => $kembalian,
				'ip_komputer' => '127.0.0.1',
				'kantong_plastik' => '1',
				'shift_kasir' => $shift_kasir,
				'status_penjualan' => 'Tunai'
            );
        $id = $this->m_app->update_data_penjualan($add);
        $message = array('id' => $id);
        
        $this->response($message, 200); // 200 being the HTTP response code
    }
	
	function simpan_penjualan_diskon_post(){
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		$sql = "select lk.*, lk.shift 
				from login_kasir lk 
				where lk.id_komputer = '127.0.0.1' AND lk.status_kasir = 'On'order by lk.id desc limit 0, 1";
				
        $shift_kasir = $this->db->query($sql)->row()->shift;
		$no_transaksi = $this->m_app->get_no_data_transaksi();
		$transaksi_total = $this->m_app->get_total_transaksi();
		$margin_transaksi_total = $this->m_app->get_total_margin_transaksi();
		$serah = ((post_safe('serah_diskon') !== '')?currencyToNumber(post_safe('serah_diskon')):0);
		$diskon = ((post_safe('diskon') !== '')?currencyToNumber(post_safe('diskon')):0);
		
		$kembalian = $serah - ($transaksi_total - $diskon);
		$add = array(
                'id' => $this->get('id'),
				'no_transaksi' => $no_transaksi,
				'tanggal' => $tgl,
				'jam' => $jam,
				'total_transaksi' => $transaksi_total,
				'total_margin_transaksi' => $margin_transaksi_total,
				'diskon' => $diskon,
				'serah_uang' => $serah,
				'kembalian' => $kembalian,
				'ip_komputer' => '127.0.0.1',
				'kantong_plastik' => '1',
				'shift_kasir' => $shift_kasir,
				'status_penjualan' => 'Tunai'
            );
        $id = $this->m_app->update_data_penjualan($add);
        $message = array('id' => $id);
        
        $this->response($message, 200); // 200 being the HTTP response code
    }
	
    function diskon_get(){
        if(!$this->get('id')){
            $this->response(NULL, 400);
        }
        
        $data['data'] = $this->db->where('barcode_barang', $this->get('id'))->get('barang')->row();
        $data['page'] = 1;
        $data['limit'] = $this->limit;
        if($data){
            $this->response($data, 200); // 200 being the HTTP response code
        }else{
            $this->response(array('error' => 'Tidak ada data'), 404);
        }
    }
	
	function diskon_post(){
        $tgl = date('Y-m-d');
		$diskon_barang = ((post_safe('diskon_barang') !== '')?currencyToNumber(post_safe('diskon_barang')):0);
		$add = array(
                'id_barang' => $this->get('id'),
                'harga_diskon' => $diskon_barang,
				'tanggal' => $tgl
            );
        $id = $this->m_app->update_data_diskon($add);
        $message = array('id' => $id);
        
        $this->response($message, 200); // 200 being the HTTP response code
    }
	
	function tutup_kasir_post(){
        $data = $this->m_app->save_data_tutup_kasir();
        $this->response($data, 200); // 200 being the HTTP response code
		
    }
	
	function simpan_sementara_post(){
        $data = $this->m_app->save_data_sementara_penjualan();
		$this->response($data, 200); // 200 being the HTTP response code
    }
	
	function tampil_pending_post(){
        $data = $this->m_app->save_data_pending_penjualan();
		$this->response($data, 200); // 200 being the HTTP response code
    }
		
}
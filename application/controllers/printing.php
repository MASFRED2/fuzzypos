<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Printing extends CI_Controller{

    function __construct(){
        parent::__construct();
        $this->load->model(array('m_app'));
    }
	
	function cetak_struk() {
		$data = $this->m_app->get_identitas_struk();
		foreach ($data['struk'] as $key => $val) {
			$val->billing_struk = $this->m_app->get_produk_struk($val->no_transaksi);
            $val->item_struk += sizeof($val->billing_struk);
		}
		$data['title_kop'] = 'Toko Fuzza Mart';
		$data['title_alamat'] = 'Jl. Pabuaran Perum Pasundan 1 Blok A5 No. 5';
		$data['title_prov'] = 'Tangerang - Banten';
		
		$this->load->view('printing/struk/cetak-struk', $data);
    }
	
	function cetak_struk_diskon() {
        $data['title_kop'] = 'Toko Fuzza Mart';
		$data['title_alamat'] = 'Jl. Pabuaran Perum Pasundan 1 Blok A5 No. 5';
		$data['title_prov'] = 'Tangerang - Banten';
		$data['identitas_struk'] = $this->m_app->get_identitas_struk();
		$data['produk_struk'] = $this->m_app->get_produk_struk();
		$data['total_diskon'] = $this->m_app->get_data_total_diskon();
		$data['title_bawah'] = 'TERIMA KASIH SUDAH BERBELANJA DITOKO KAMI';
		$data['title_bawah2'] = 'SILAHKAN DATANG KEMBALI';
		$this->load->view('printing/struk/cetak-struk-diskon', $data);
    }
	
	function tutup_kasir() {
        $data['title_kop'] = 'Toko Fuzza Mart';
		$data['title_alamat'] = 'Jl. Pabuaran Perum Pasundan 1 Blok A5 No. 5';
		$data['title_prov'] = 'Tangerang - Banten';
		$data['tutup_kasir'] = $this->m_app->get_tutup_kasir();
		$this->load->view('printing/tutup_kasir/tutup-kasir', $data); 
    }
	
	/* Label Price */
    function cetak_label($awal = null, $akhir = null) {
        $data = $this->m_toko->get_status_price_cetak($awal, $akhir);
		$data['title'] = 'PRINT LABEL PRICE';
		$data['produk'] = $this->m_toko->get_price_cetak($awal, $akhir);
		$this->load->view('printing/label/label-price', $data);
    }
	
	/* Label Barcode */
    function cetak_barcode($awal = null, $akhir = null) {
        $data = $this->m_toko->get_status_barcode_cetak($awal, $akhir);
		$data['title'] = 'PRINT LABEL BARCODE';
		$data['produk'] = $this->m_toko->get_barcode_cetak($awal, $akhir);
		$this->load->view('printing/label/label-barcode', $data);
    }
	
}

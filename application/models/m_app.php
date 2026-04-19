<?php defined('BASEPATH') OR exit('No direct script access allowed');

class M_app extends CI_Model{

	function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
    }
	
	function get_status_kasir(){
		$sql = "select s.* from komputer_kasir s 
				where s.ip_komputer='127.0.0.1' AND s.status_komputer='Buka'";
		return $this->db->query($sql)->row();
	}
	
	function update_data_masuk_kas($data){
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		$sql = "select id as id_barang 
				from barang where batas_diskon < '".$tgl."' AND batas_diskon <> '0000-00-00'";
		$diskon = $this->db->query($sql)->result();
    
        foreach ($diskon as $key => $value) {
			$update_diskon = array( 
							'harga_diskon' => '0',
							'batas_diskon' => '0000-00-00',
							'keterangan' => ''
						);
			$this->db->where('id', $value->id_barang)->update('barang', $update_diskon);
		}
		$this->db->where('ip_komputer', '127.0.0.1')->update('komputer_kasir', array('status_komputer' => 'Buka', 'shift' => $data['shift'], 'tanggal_buka' => $tgl, 'jam_buka' => $jam));
		
		$this->db->insert('login_kasir', $data);
        $id = $this->db->insert_id();
		
        return $id;
    }
	
	function get_bayar(){
        return array(
                'Tunai' => 'Tunai',
                'Grosir' => 'Grosir'
            );
    }
	
	function get_auto_barang2($q, $start, $limit){
        $param = NULL;
		$limit = " limit $start, $limit";
        $sql = "select b.*, concat_ws(' ',b.nama, b.kekuatan, s.nama from barang b
            left join satuan s on (b.satuan_kekuatan = s.id) 
            join kemasan_barang k on (k.id_barang = b.id)
            join satuan stn on (k.id_kemasan = stn.id)
            inner join (
                select min(isi*isi_satuan) as minisi, id_barang from kemasan_barang
                group by id_barang
            ) km on (k.isi*k.isi_satuan = km.minisi and k.id_barang = km.id_barang)
            where b.nama like ('%".$q['search']."%') $param order by b.nama";
        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query($sql)->num_rows();
        return $data;
    }
	
	function kemasan_load_data($id) {
        $sql = "select k.*, s.nama, (b.harga_jual*k.isi*k.isi_satuan) as hna from kemasan_barang k
        join satuan s on (k.id_kemasan = s.id) 
        join barang b on (k.id_barang = b.id)
        where k.id_barang = '$id'";
        return $this->db->query($sql);
    }
	
	function get_auto_barang1($q, $start, $limit){
        $param = NULL;
        $limit = " limit $start, $limit";
        $sql = "select b.*, concat_ws(' ',b.nama, b.kekuatan, s.nama, 
			IFNULL(s.nama,'') as satuan_kekuatan from barang b
            left join satuan s on (b.satuan_kekuatan = s.id) 
            join kemasan_barang k on (k.id_barang = b.id)
            join satuan stn on (k.id_kemasan = stn.id)
            inner join (
                select min(isi*isi_satuan) as minisi, id_barang from kemasan_barang
                group by id_barang
            ) km on (k.isi*k.isi_satuan = km.minisi and k.id_barang = km.id_barang)
            where b.nama like ('%".$q['search']."%') $param order by b.nama";
        
        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query($sql)->num_rows();
        return $data;
    }
	
	function get_detail_harga_barang_penjualan($param) {
        $q = NULL;
        if (isset($param['default'])) {
            $q.=" and k.default_kemasan = '1'";
        }
        $sql = "select b.*, k.id as id_packing, k.isi, k.isi_satuan, s.nama as nama_kemasan,
            (b.harga_jual)*(k.isi*k.isi_satuan) as harga_jual, 
            (b.harga_jual)*(k.isi*k.isi_satuan) as harga_jual_nr,
            (select IFNULL(sum(masuk)-sum(keluar),0) from stok_toko where id_barang = '".$param['id_barang']."') as sisa,
            (select s.nama
                from kemasan_barang k 
                join satuan s on (k.id_kemasan = s.id) 
                inner join (
                    select min(isi*isi_satuan) as min_isi, id_barang from kemasan_barang group by id_barang
                ) i on (k.id_barang = i.id_barang and k.isi = i.min_isi)
                where k.id_barang = '".$param['id_barang']."') as kemasan_kecil
            from kemasan_barang k 
            join barang b on (k.id_barang = b.id) 
            join satuan s on (k.id_kemasan = s.id)
             
            where k.id_barang = '".$param['id_barang']."' 
                and k.id_kemasan = '".$param['id_kemasan']."' 
                ";
        return $this->db->query($sql);
    }
	
	function get_no_data_transaksi(){
        $format = date('y').date('m').date('d');
		
		$sql1 = "select lk.*, lk.shift 
				from komputer_kasir lk 
				where lk.status_komputer = 'Buka' order by lk.id desc";
				
        $shift_kasir = $this->db->query($sql1)->row()->shift;
		$kode = "FM".$shift_kasir."";

        $sql = "select no_transaksi from transaksi_kasir_temp 
                where year(tanggal) = '".date('Y')."' AND month(tanggal) = '".date('m')."' AND day(tanggal) = '".date('d')."' 
                order by id desc limit 0, 1";

        $query = $this->db->query($sql)->row();
        if (sizeof($query) < 1) {
            $last_no_reg = "001";
        }else{
            // format 150101xxxx
            $last_no_reg = ltrim(substr($this->db->query($sql)->row()->no_transaksi, 9 , 3), 0) + 1;
        }

        return $kode.$format.str_pad($last_no_reg, 3,"0",STR_PAD_LEFT);
    }
	
	function update_data_keranjang($data){
        //$cek_adm = $this->db->where('barcode', $data['barcode'])->get('stok_temp')->row();
		//if (sizeof($cek_adm) < 1) {
            
			//$this->db->insert('stok_temp', $data);
            //$id = $this->db->insert_id();
        //}else{
            
            //$id = $data['barcode'];
            //$this->db->where('barcode', $data['barcode'])->update('stok_temp', $data);
        //}
		$cek_adm = $this->db->where('barcode_barang', $data['barcode'])->get('barang')->row();
		if (sizeof($cek_adm) == 1) {
		$this->db->insert('stok_temp', $data);
        $id = $this->db->insert_id();
		}else{
			alert('Produk tidak ditemukan');
		}

        return $id;
    }
	
	function get_auto_barang($q, $start, $limit, $param = NULL){
        $limit = " limit $start, $limit";
        $sql = "select b.*, IFNULL(b.barcode_barang,'') as id, IFNULL(b.nama,'') as nama 
			from barang b 
			where b.nama like ('%$q%') order by b.nama";
        
        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query($sql)->num_rows();
        return $data;
    }
	
	function get_auto_barang_eceran($q, $start, $limit, $param = NULL){
        $limit = " limit $start, $limit";
        $sql = "select b.*, IFNULL(b.barcode_barang,'') as id, IFNULL(b.nama,'') as nama, b.harga_jual as harga_jual 
			from barang b 
			where b.status_barang='Eceran' AND (b.nama like ('%$q%') or b.barcode_barang like ('%$q%')) order by b.nama";
        
        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query($sql)->num_rows();
        return $data;
    }
	
	function update_data_ambil_barang($data){
        //$cek_adm = $this->db->where('barcode', $data['barcode'])->get('stok_temp')->row();
		//if (sizeof($cek_adm) < 1) {
            
			//$this->db->insert('stok_temp', $data);
            //$id = $this->db->insert_id();
        //}else{
            
            //$id = $data['barcode'];
            //$this->db->where('barcode', $data['barcode'])->update('stok_temp', $data);
        //}
		$cek_adm = $this->db->where('barcode_barang', $data['barcode'])->get('barang')->row();
		if (sizeof($cek_adm) == 1) {
		$this->db->insert('stok_temp', $data);
        $id = $this->db->insert_id();
		}else{
			alert('Produk tidak ditemukan');
		}

        return $id;
    }
	
	function update_data_pilih_barang($data){
        //$cek_adm = $this->db->where('barcode', $data['barcode'])->get('stok_temp')->row();
		//if (sizeof($cek_adm) < 1) {
            
			//$this->db->insert('stok_temp', $data);
            //$id = $this->db->insert_id();
        //}else{
            
            //$id = $data['barcode'];
            //$this->db->where('barcode', $data['barcode'])->update('stok_temp', $data);
        //}
		$cek_adm = $this->db->where('barcode_barang', $data['barcode'])->get('barang')->row();
		if (sizeof($cek_adm) == 1) {
		$this->db->insert('stok_temp', $data);
        $id = $this->db->insert_id();
		}else{
			alert('Produk tidak ditemukan');
		}

        return $id;
    }
	
	function update_data_pilih_barang2($data){
        //$cek_adm = $this->db->where('barcode', $data['barcode'])->get('stok_temp')->row();
		//if (sizeof($cek_adm) < 1) {
            
			//$this->db->insert('stok_temp', $data);
            //$id = $this->db->insert_id();
        //}else{
            
            //$id = $data['barcode'];
            //$this->db->where('barcode', $data['barcode'])->update('stok_temp', $data);
        //}
		$cek_adm = $this->db->where('barcode_barang', $data['barcode'])->get('barang')->row();
		if (sizeof($cek_adm) == 1) {
		$this->db->insert('stok_temp', $data);
        $id = $this->db->insert_id();
		}else{
			alert('Produk tidak ditemukan');
		}

        return $id;
    }
	
	function get_list_keranjang($limit, $start){
        $limit = " limit $start , $limit";
		//IFNULL(IFNULL((sum(st.jumlah) * d.harga_diskon), '0') + (sum(st.jumlah) * b.harga_diskon), '0') as diskon, 
        $sql = "select IFNULL(st.barcode, '') as barcode, sum(st.jumlah) as jumlah, 
				sum(st.jumlah*st.harga) - sum(st.jumlah*b.harga_diskon) - IFNULL(d.harga_diskon, '0') as sub_total_sembako, IFNULL(st.harga, '') as harga, 
				IFNULL(b.harga_jual, '') as harga_jual, IFNULL(st.satuan_manual, '0') as satuan_manual, 
				IFNULL(b.harga_diskon, '') as harga_diskon, 
				IFNULL(sum(st.jumlah*d.harga_diskon) + sum(st.jumlah*b.harga_diskon), '0') as total_diskon, 
				IFNULL(IFNULL(d.harga_diskon, '0') + (sum(st.jumlah) * b.harga_diskon), '0') as diskon, 
				IFNULL((sum(st.jumlah) * b.harga_jual) - (sum(st.jumlah) * b.harga_diskon), '0') as sub_total, IFNULL(b.nama, '') as nama_barang 
                from stok_temp st
                join barang b on (b.barcode_barang = st.barcode) 
				left join diskon_barang_temp d on (st.barcode = d.id_barang) 
                where b.barcode_barang is not null AND st.ip_komputer='127.0.0.1' AND st.status_barang='Proses'";
        $order = " group by st.barcode order by st.id_produk ";
        $query = $this->db->query($sql.$order.$limit);
        $result['data'] = $query->result();
        $result['jumlah'] = $this->db->query($sql)->num_rows();
        return $result;
    }
	
	function get_sub_total(){
		$sql = "select IFNULL(sum(st.jumlah*st.harga), '0') as sub_total, b.harga_diskon as potongan_harga, 
				IFNULL((select IFNULL(sum(harga_diskon),'0') from diskon_barang_temp), '0') as pot_disc,
				IFNULL(sum(st.jumlah*b.harga_diskon), '0') as total_diskon, 
				IFNULL(sum(st.jumlah*st.harga) - IFNULL(sum(st.jumlah*b.harga_diskon),'0'), '0') as sub_total_diskon 
				from stok_temp st 
				join barang b on (b.barcode_barang = st.barcode) 
				left join diskon_barang_temp d on (d.id_barang = st.barcode) 
				where st.barcode is not null AND st.ip_komputer='127.0.0.1' AND st.status_barang='Proses'";
		return $this->db->query($sql)->row();
	}
	
	function get_cek_barcode($barcode){
		$sql = "select b.harga_diskon as harga_diskon, b.nama as nama_barang, b.batas_diskon as batas_promo, b.keterangan as keterangan 
				from barang b 
				where b.barcode_barang = '".$barcode."'";
		return $this->db->query($sql)->row();
	}
	
	function delete_data_produk_keranjang($id){
        $this->db->where(array('barcode' => $id, 'ip_komputer' => '127.0.0.1', 'status_barang' => 'Proses'))->delete('stok_temp');
		$this->db->where('id_barang', $id)->delete('diskon_barang_temp');
    }
	
	function get_total_transaksi(){
        $sql = "select IFNULL(sum(st.jumlah*st.harga) - IFNULL(sum(st.jumlah*b.harga_diskon),'0') - IFNULL(sum(d.harga_diskon),'0'),'0') as sub_total 
				from stok_temp st 
				join barang b on (b.barcode_barang = st.barcode) 
				left join diskon_barang_temp d on (st.barcode = d.id_barang) 
				where st.barcode is not null AND st.ip_komputer='127.0.0.1' AND st.status_barang='Proses'";

        return $this->db->query($sql)->row()->sub_total;
    }
	
	function get_total_margin_transaksi(){
        $sql = "select st.*, IFNULL(sum(st.jumlah*b.margin_barang_rp), '0') as sub_total_margin 
				from stok_temp st 
				join barang b on (b.barcode_barang = st.barcode) 
				where st.barcode is not null AND st.ip_komputer='127.0.0.1' AND st.status_barang='Proses'";
        return $this->db->query($sql)->row()->sub_total_margin;
    }
	
	function get_total_diskon_transaksi(){
        $sql = "select st.*, IFNULL(sum(st.jumlah*b.harga_diskon) + IFNULL(sum(d.harga_diskon),'0'), '0') as sub_total_diskon 
				from stok_temp st 
				join barang b on (b.barcode_barang = st.barcode) 
				left join diskon_barang_temp d on (st.barcode = d.id_barang) 
				where st.barcode is not null AND st.ip_komputer='127.0.0.1' AND st.status_barang='Proses'";
        return $this->db->query($sql)->row()->sub_total_diskon;
    }
	
	function update_data_penjualan($data){
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		$sql = "select lk.*, lk.shift 
				from komputer_kasir lk 
				where lk.ip_komputer = '127.0.0.1' AND lk.status_komputer = 'Buka' order by lk.id desc";
				
        $this->db->where(array('barcode' => '0'))->delete('stok_temp');
		
		$shift_kasir = $this->db->query($sql)->row()->shift;
		$no_transaksi = $this->get_no_data_transaksi();
		$this->db->query('INSERT INTO stok (id_barang, keluar, satuan_manual, total_harga, total_margin, id_transaksi, transaksi, tanggal, jam, ip_komputer, shift_kasir)
                     SELECT barcode, jumlah, satuan_manual, jumlah*harga, jumlah*margin_barang, "'.$no_transaksi.'", "Penjualan", "'.$tgl.'", "'.$jam.'", "127.0.0.1", "'.$shift_kasir.'" from stok_temp 
					 where ip_komputer="127.0.0.1" AND status_barang="Proses"');
		
		$no_transaksi_diskon = $this->get_no_data_transaksi();
		$this->db->query('INSERT INTO diskon_barang (id_transaksi_diskon, id_barang, harga_diskon, tanggal)
                     SELECT "'.$no_transaksi_diskon.'", id_barang, harga_diskon, "'.$tgl.'" from diskon_barang_temp');
					 
		$this->db->insert('transaksi_kasir_temp', $data);
        $id = $this->db->insert_id();
		
		$this->db->where(array('ip_komputer' => '127.0.0.1', 'status_barang' => 'Proses'))->delete('stok_temp');
		$this->db->truncate('diskon_barang_temp');
		
        return $id;
    }
	
	function update_data_penjualan_diskon($data){
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		$sql = "select lk.*, lk.shift 
				from komputer_kasir lk 
				where lk.ip_komputer = '127.0.0.1' AND lk.status_komputer = 'Buka' order by lk.id desc";
				
        $this->db->where(array('barcode' => '0'))->delete('stok_temp');
		
		$shift_kasir = $this->db->query($sql)->row()->shift;
		$no_transaksi = $this->get_no_data_transaksi();
		$this->db->query('INSERT INTO stok (id_barang, keluar, total_harga, total_margin, id_transaksi, transaksi, tanggal, jam, ip_komputer, shift_kasir)
                     SELECT barcode, jumlah, jumlah*harga, jumlah*margin_barang, "'.$no_transaksi.'", "Penjualan", "'.$tgl.'", "'.$jam.'", "127.0.0.1", "'.$shift_kasir.'" from stok_temp 
					 where ip_komputer="127.0.0.1" AND status_barang="Proses"');
		
		$this->db->insert('transaksi_kasir_temp', $data);
        $id = $this->db->insert_id();
		
		$this->db->where(array('ip_komputer' => '127.0.0.1', 'status_barang' => 'Proses'))->delete('stok_temp');
		
        return $id;
    }
	
	function get_identitas_struk() {
        $tgl = date('Y-m-d');
		$sql = "select tk.* 
                from transaksi_kasir_temp tk 
				where tk.tanggal = '".$tgl."' order by tk.id desc limit 0, 1";
				
		$data['transaksi'] = $this->db->query($sql)->row();
		$no_transaksi = $this->db->query($sql)->row()->no_transaksi;
		
		$sql_struk = "select kw.no_transaksi as no_transaksi, 
				null as billing_struk,
                0 as total_bayar,
                0 as item_struk 
				from transaksi_kasir_temp kw
				where kw.no_transaksi='".$no_transaksi."'";
		
        $struk = $this->db->query($sql_struk)->result();
		$data['struk'] = $struk;
		
        return $data;
    }
	
	function get_produk_struk($no_transaksi){
        $sql = "select tk.*, null as detail 
                from transaksi_kasir_temp tk 
				left join stok s on (s.id_transaksi = tk.no_transaksi) 
				left join barang b on (b.barcode_barang = s.id_barang) 
				left join satuan st on (st.id = b.satuan)
				where tk.no_transaksi = '".$no_transaksi."' group by tk.no_transaksi";
        //echo $sql;
        
        $struk = $this->db->query($sql)->result();
    
        foreach ($struk as $key => $value) {
            $sql = "select sum(s.total_harga) as total_harga, 
					b.barcode_barang as barcode_barang, st.nama as nama_satuan, 
					IFNULL(s.satuan_manual, '0') as satuan_manual, 
					IFNULL(s.total_harga, '0') as total_harga_manual, 
					sum(s.total_harga) as sum_total_harga_manual, 
					sum(s.keluar*b.harga_diskon) as harga_diskon, 
					b.nama as nama_barang, sum(s.keluar) as jumlah, b.harga_jual as harga_jual, 
					sum(s.total_harga) - sum(s.keluar*b.harga_diskon) as sub_total,
					IFNULL((select d.harga_diskon from diskon_barang d where 
					d.id_transaksi_diskon = s.id_transaksi AND d.id_barang = s.id_barang), '0') as harga_potongan 
					from stok s 
					left join barang b on (b.barcode_barang = s.id_barang) 
					left join satuan st on (st.id = b.satuan)
					where s.id_transaksi = '".$value->no_transaksi."' group by s.id_barang order by s.id ASC";
            $value->detail = $this->db->query($sql)->result();
        }
    
        return $struk;
    }
	
	function get_data_produk_diskon($barcode_barang){
		$tgl = date('Y-m-d');
		$sql1 = "select tk.*, tk.no_transaksi 
				from transaksi_kasir_temp tk 
				where tk.tanggal = '".$tgl."' order by tk.id desc limit 0, 1";
				
        $no_transaksi = $this->db->query($sql1)->row()->no_transaksi;
		
		$sql = "select IFNULL(sum(s.keluar*b.harga_diskon), '0') as harga_diskon 
                from stok s 
                join barang b on (b.barcode_barang = s.id_barang) 
				join transaksi_kasir_temp tk on (tk.no_transaksi = s.id_transaksi) 
				where tk.no_transaksi = '".$no_transaksi."' AND b.barcode_barang = '".$barcode_barang."' group by s.id_barang order by s.id ASC";

        return $this->db->query($sql);
    }
	
	function get_data_jumlah_potongan($barcode_barang){
		$tgl = date('Y-m-d');
		$sql1 = "select tk.*, tk.no_transaksi 
				from transaksi_kasir_temp tk 
				where tk.tanggal = '".$tgl."' order by tk.id desc limit 0, 1";
				
        $no_transaksi = $this->db->query($sql1)->row()->no_transaksi;
		
		$sql = "select count(d.id_barang) as jumlah_potongan 
                from diskon_barang d 
				where d.id_transaksi_diskon = '".$no_transaksi."' AND d.id_barang = '".$barcode_barang."'";

        return $this->db->query($sql);
    }
	
	function get_data_produk_potongan($barcode_barang){
		$tgl = date('Y-m-d');
		$sql1 = "select tk.*, tk.no_transaksi 
				from transaksi_kasir_temp tk 
				where tk.tanggal = '".$tgl."' order by tk.id desc limit 0, 1";
				
        $no_transaksi = $this->db->query($sql1)->row()->no_transaksi;
		
		$sql = "select sum(d.harga_diskon) as harga_potongan 
                from diskon_barang d 
				where d.id_transaksi_diskon = '".$no_transaksi."' AND d.id_barang = '".$barcode_barang."'";

        return $this->db->query($sql);
    }
	
	function get_total_diskon(){
		$tgl = date('Y-m-d');
		$sql1 = "select tk.*, tk.no_transaksi 
				from transaksi_kasir_temp tk 
				where tk.tanggal = '".$tgl."' order by tk.id desc limit 0, 1";
				
        $no_transaksi = $this->db->query($sql1)->row()->no_transaksi;
		
		$sql = "select d.harga_diskon as harga_diskons 
				from diskon_barang d 
				where d.id_transaksi_diskon = '".$no_transaksi."'";
		
		return $this->db->query($sql)->result();
		
    }
	
	function update_data_diskon($data){
        $cek_adm = $this->db->where('id_barang', $data['id_barang'])->get('diskon_barang_temp')->row();
		if (sizeof($cek_adm) == 0) {
		$this->db->insert('diskon_barang_temp', $data);
        $id = $this->db->insert_id();
		}else{
			$this->db->where('id_barang', $data['id_barang'])->update('diskon_barang_temp', $data);
		}
        return $id;	
    }
	
	function get_data_total_produk($no_transaksi){
		$sql = "select count(s.id_barang) as jumlah, 
				tk.total_transaksi as sub_total 
				from stok s 
				left join transaksi_kasir_temp tk on (s.id_transaksi=tk.no_transaksi) 
				left join barang b on (b.barcode_barang = s.id_barang) 
				where s.id_transaksi='".$no_transaksi."'
				group by s.id_transaksi order by s.id desc";

        return $this->db->query($sql);
    }
	
	function save_data_tutup_kasir($data){
		$setor = ((post_safe('setor') !== '')?currencyToNumber(post_safe('setor')):0);
		$tgl = date('Y-m-d');
		$jam = date('H:i:s');
		
		$array = array('id_komputer' => '127.0.0.1', 'tanggal' => $tgl);
        $this->db->where($array)->update('login_kasir', array('status_kasir' => 'Off', 'kas_akhir' => $setor));
		
		$array = array('ip_komputer' => '127.0.0.1');
        $this->db->where($array)->update('komputer_kasir', array('status_komputer' => 'Tutup', 'shift' => '0', 'tanggal_tutup' => $tgl, 'jam_tutup' => $jam));
		
        $this->db->query('INSERT INTO transaksi_kasir (no_transaksi, no_anggota, tanggal, jam, total_transaksi, total_margin_transaksi, serah_uang, kembalian, ip_komputer, kantong_plastik, shift_kasir, status_penjualan)
                     SELECT no_transaksi, no_anggota, tanggal, jam, total_transaksi, total_margin_transaksi, serah_uang, kembalian, ip_komputer, kantong_plastik, shift_kasir, status_penjualan from transaksi_kasir_temp');
		
		$this->db->truncate('transaksi_kasir_temp');
		
		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $result['status'] = FALSE;
        } else {
            $this->db->trans_commit();
			$result['status'] = TRUE;
        }
        return $result;
	}
	
	function get_tutup_kasir() {
        $tgl = date('Y-m-d');
		$sql1 = "select lk.*, lk.tanggal, lk.shift 
				from login_kasir lk 
				where lk.tanggal = '".$tgl."' order by lk.id desc";
				
		$tanggal = $this->db->query($sql1)->row()->tanggal;
        $shift = $this->db->query($sql1)->row()->shift;
		
		$sql = "select IFNULL(k.shift, '-') as shift, k.kas_awal, k.kas_akhir, 
				(select sum(t.total_transaksi) from transaksi_kasir t where t.tanggal='".$tgl."' AND t.shift_kasir='".$shift."') as penjualan, 
				(k.kas_akhir - (k.kas_awal + (select sum(t.total_transaksi) from transaksi_kasir t where t.tanggal='".$tgl."' AND t.shift_kasir='".$shift."'))) selisih
				from login_kasir k left join transaksi_kasir t on (k.id_komputer = t.ip_komputer)
				where k.tanggal='".$tanggal."' AND k.shift='".$shift."' AND t.tanggal='".$tgl."' AND t.shift_kasir='".$shift."' group by k.tanggal='".$tgl."'";
		
		return $this->db->query($sql)->row();
    }
	
	function save_data_sementara_penjualan($data){
		$tgl = date('Y-m-d');
		$jam = date('H:i:s');
		
		$date = new DateTime($tgl);
		/*
		$date2->add(new DateInterval('P1D'));
		$tgl_shift_2 = $date2->format('Y-m-d');

		$array2 = array('shift_kasir' => '2', 'status_penjualan' => 'Tunai', 'ip_komputer' => $ip, 'tanggal' => $tgl);
        $this->db->where($array2)->update('transaksi_kasir_temp', array('tanggal' => $tgl_shift_2));
		*/
		$array = array('ip_komputer' => '127.0.0.1');
        $this->db->where($array)->update('stok_temp', array('status_barang' => 'Pending'));
		
		
		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $result['status'] = FALSE;
        } else {
            $this->db->trans_commit();
			$result['status'] = TRUE;
        }
        return $result;
	}
	
	function save_data_pending_penjualan($data){
		$tgl = date('Y-m-d');
		$jam = date('H:i:s');
		
		$date = new DateTime($tgl);
		$array = array('ip_komputer' => '127.0.0.1', 'status_barang' => 'Pending');
        $this->db->where($array)->update('stok_temp', array('status_barang' => 'Proses'));
		
		
		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $result['status'] = FALSE;
        } else {
            $this->db->trans_commit();
			$result['status'] = TRUE;
        }
        return $result;
	}
	
	function get_data_jumlah_pending(){
		$sql = "select count(s.status_barang) as jumlah_produk_pending 
				from stok_temp s 
				where s.status_barang='Pending'";

        return $this->db->query($sql);
		
    }
	
	
	
	function get_data_module(){
		$sql = "select m.* from module m
				join privileges p on (m.id = p.id_module) 
				join grant_privileges g on (p.id = g.id_privileges)
				where g.id_group_users = '3'
				group by m.id order by m.urut";
		return $this->db->query($sql)->result();
	}
	
	function get_data_privileges($id_module){
		$sql = "select p.* from privileges p
				join grant_privileges g on (p.id = g.id_privileges)
				where g.id_group_users = '3'
				and p.id_module = '".$id_module."' 
				order by p.urutan asc, p.menu asc";
		return $this->db->query($sql)->result();
	}
	
	function get_last_exist_data_penjualan() {
        $sql = "select tanggal as tanggal 
            from transaksi_kasir order by id desc limit 1
            ";
        return $this->db->query($sql);
    }
	
	function get_data_penjualan($tgl) {
        $data = array();

        foreach ($tgl as $key => $value) {

            $sqltelat = "select count(*) as data from transaksi_kasir
                    where tanggal = '$value'"; 


            $data['penjualan'][] = (int) $this->db->query($sqltelat)->row()->data;
        }
        
        return $data;
    }

}
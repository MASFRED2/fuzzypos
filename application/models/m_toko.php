<?php defined('BASEPATH') OR exit('No direct script access allowed');

class M_toko extends CI_Model{
    
    function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
    }
	
	function get_auto_pegawai1($q, $start, $limit, $param = NULL){
        $limit = " limit $start, $limit";
        $sql = "select p.*, IFNULL(p.id, '') as id, 
				IFNULL(p.nama, '') as nama 
                from pegawai p 
				left join jabatan j on (j.id = p.id_jabatan) 
                where p.nama like ('%$q%') AND j.nama='Kasir' 
				order by p.nama";
        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query($sql)->num_rows();
        return $data;
    }
	
	function get_auto_pegawai($q, $start, $limit, $param = NULL){
        $limit = " limit $start, $limit";
        $p = NULL;
        if ($param !== '') {
            $p = " AND p.id not in (select id_users from login_kasir where status_kasir='On')";
        }
        $sql = "select p.*, IFNULL(p.id, '') as id, 
                IFNULL(p.nama, '') as nama 
                from pegawai p 
				left join jabatan jb on (jb.id = p.id_jabatan) 
                where p.nama like ('%$q%') AND jb.nama='Kasir' $p order by p.nama";
        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query($sql)->num_rows();
        return $data;
    }
	
	/* Buka Kasir */
	
	/*STOK OPNAME*/
    function kategori_barang_load() {
        $sql = "select * from kategori_barang ORDER by nama";
        return $this->db->query($sql);
    }
	
	function get_list_stok_opname($limit, $start, $search) {
        $q = null;
        if ($search['key'] !== '') {
            $q.=" having b.nama like '%".$search['key']."%'";
        }

        $sql = "select s.*, b.nama as nama_barang, 
            stn.nama as satuan from stok s
            join barang b on (s.id_barang = b.id)
            join kemasan_barang kb on (kb.id_barang = b.id)
            join satuan stn on (kb.id_kemasan = stn.id) 
			left join users u on (s.id_users = u.id)
            left join satuan st on (b.satuan = st.id) 
			left join supplier sp on (b.id_supplier = sp.id) 
            where s.transaksi = 'Stok Opname' $q order by s.id desc";
        $limitation = null;
        $limitation.=" limit $start , $limit";
        
        $query = $this->db->query($sql . $limitation);
        //echo $sql . $limitation;
        $queryAll = $this->db->query($sql);
        $data['data'] = $query->result();
        $data['jumlah'] = $queryAll->num_rows();
        return $data;
    }
    
    function save_stok_opname() {
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		$id_barang  = post_safe('id_barang');
        $kemasan    = post_safe('kemasan');
        $expired    = post_safe('ed');
        $jumlah     = post_safe('jumlah');
        $alasan     = post_safe('alasan');
        foreach ($id_barang as $key => $data) {
            //echo "select * from kemasan_barang where id_barang = '$data' and id_kemasan = '$kemasan[$key]'<br/>";
            $barang = $this->db->query("select * from kemasan_barang where id_barang = '$data' and id_kemasan = '$kemasan[$key]'")->row();
            $data_so= array(
                'tanggal' => $tgl,
				'jam' => $jam,
                'transaksi' => 'Stok Opname',
                'id_barang' => $data,
                'ed' => $expired[$key],
                'masuk' => ($jumlah[$key]*$barang->isi*$barang->isi_satuan),
                'keterangan' => $alasan[$key],
                'id_users' => $this->session->userdata('id_user')
            );
            $this->db->insert('stok', $data_so);
        }
        return array('status' => TRUE);
    }
    
    function stok_opname_delete($id) {
        $this->db->delete('stok', array('id' => $id));
        return TRUE;
    }
	
	function kemasan_load_data($data) {
        $q = NULL;
        if ($data['kemasan'] === 'get_smallest') {
            $q.=" limit 1";
        }
        $sql = "select k.*, s.nama, (k.isi*k.isi_satuan) as isi_kemasan from kemasan_barang k
        join satuan s on (k.id_kemasan = s.id) 
        join barang b on (k.id_barang = b.id)
        where k.id_barang = '".$data['id']."' order by (k.isi*k.isi_satuan) asc $q";
        return $this->db->query($sql);
    }
	
	/*STOK OPNAME*/
	
	/*Label Price*/
	function get_list_label_harga($limit, $start, $search) {
        $q = null;
        if ($search['key'] !== '') {
            $q.=" having b.nama like '%".$search['key']."%'";
        }

        $sql = "select pb.*, pb.tanggal as tanggal, u.username as username, b.nama as nama_barang from perubahan_barang pb
            join barang b on (pb.id_barang = b.id)
            left join users u on (pb.create_users = u.id)
            where pb.id is not null $q order by pb.id ASC";
        $limitation = null;
        $limitation.=" limit $start , $limit";
        
        $query = $this->db->query($sql . $limitation);
        //echo $sql . $limitation;
        $queryAll = $this->db->query($sql);
        $data['data'] = $query->result();
        $data['jumlah'] = $queryAll->num_rows();
        return $data;
    }
	
	function save_daftar_label() {
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		$id_barang  = post_safe('id_barang');
        foreach ($id_barang as $key => $data) {
            //echo "select * from kemasan_barang where id_barang = '$data' and id_kemasan = '$kemasan[$key]'<br/>";
            $data_so= array(
                'id_barang' => $data,
                'tanggal' => $tgl,
				'jam' => $jam,
                'create_users' => $this->session->userdata('id_user'),
				'status_print' => 'Belum'
            );
            $this->db->insert('perubahan_barang', $data_so);
        }
        return array('status' => TRUE);
    }
	
	function get_status_price_cetak($awal, $akhir) {
        $awal_cetak = ($awal - 1);
		$limit = " limit $awal_cetak , $akhir";
		$sql = "select pb.*, pb.id as id 
			from perubahan_barang pb 
            order by pb.id ASC ";
        $piutang = $this->db->query($sql.$limit)->result();
        foreach ($piutang as $data) {
			$array = array('id' => $data->id);
			$this->db->where($array)->update('perubahan_barang', array('status_print' => 'Sudah'));
            
        }
		return $this->db->query($sql)->result();
    }
	
	function get_price_cetak($awal, $akhir) {
		$awal_cetak = ($awal - 1);
		$limit = " limit $awal_cetak , $akhir";
		$sql2 = "select b.nama as nama_barang, b.harga_jual, b.barcode_barang, b.batas_diskon, 
				b.harga_diskon as harga_diskon, 
				b.harga_jual - b.harga_diskon as harga_jual_diskon 
				from perubahan_barang pb 
				join barang b on (pb.id_barang = b.id)
				order by pb.id ASC ";
				
		return $this->db->query($sql2.$limit)->result();
    }
	
	function delete_label_price() {
		$sql3 = "select pb.*, pb.id as id 
			from perubahan_barang pb 
            where pb.status_print = 'Sudah'";
        $status_pengajuan = $this->db->query($sql3)->result();
        foreach ($status_pengajuan as $data) {
			$array = array('id' => $data->id);
			$this->db->where($array)->delete('perubahan_barang');
			if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $result['status'] = FALSE;
            }
        }
		return $this->db->query($sql3)->result();
    }
	
	/*Label Price*/
	
	/*Label Barcode*/
	function get_list_label_barcode($limit, $start, $search) {
        $q = null;
        if ($search['key'] !== '') {
            $q.=" having b.nama like '%".$search['key']."%'";
        }

        $sql = "select pb.*, pb.tanggal as tanggal, u.username as username, b.nama as nama_barang from barcode_barang pb
            join barang b on (pb.id_barang = b.id)
            left join users u on (pb.create_users = u.id)
            where pb.id is not null $q order by pb.id ASC";
        $limitation = null;
        $limitation.=" limit $start , $limit";
        
        $query = $this->db->query($sql . $limitation);
        //echo $sql . $limitation;
        $queryAll = $this->db->query($sql);
        $data['data'] = $query->result();
        $data['jumlah'] = $queryAll->num_rows();
        return $data;
    }
	
	function save_daftar_barcode() {
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		$id_barang  = post_safe('id_barang');
        foreach ($id_barang as $key => $data) {
            //echo "select * from kemasan_barang where id_barang = '$data' and id_kemasan = '$kemasan[$key]'<br/>";
            $data_so= array(
                'id_barang' => $data,
                'tanggal' => $tgl,
				'jam' => $jam,
                'create_users' => $this->session->userdata('id_user'),
				'status_print' => 'Belum'
            );
            $this->db->insert('barcode_barang', $data_so);
        }
        return array('status' => TRUE);
    }
	
	function get_status_barcode_cetak($awal, $akhir) {
        $awal_cetak = ($awal - 1);
		$limit = " limit $awal_cetak , $akhir";
		$sql = "select pb.*, pb.id as id 
			from barcode_barang pb 
            order by pb.id ASC";
        $piutang = $this->db->query($sql.$limit)->result();
        foreach ($piutang as $data) {
			$array = array('id' => $data->id);
			$this->db->where($array)->update('barcode_barang', array('status_print' => 'Sudah'));
            
        }
		return $this->db->query($sql)->result();
    }
	
	function get_barcode_cetak($awal, $akhir) {
		$awal_cetak = ($awal - 1);
		$limit = " limit $awal_cetak , $akhir";
		$sql2 = "select b.nama as nama_barang, b.id as id_produk, pb.id as id_barcode, b.harga_jual, b.barcode_barang as barcode_produk 
				from barcode_barang pb 
				join barang b on (pb.id_barang = b.id)
				order by pb.id ASC";
				
		return $this->db->query($sql2.$limit)->result();
    }
	
	function delete_label_barcode() {
		$sql3 = "select pb.*, pb.id as id 
			from barcode_barang pb 
            where pb.status_print = 'Sudah'";
        $status_pengajuan = $this->db->query($sql3)->result();
        foreach ($status_pengajuan as $data) {
			$array = array('id' => $data->id);
			$this->db->where($array)->delete('barcode_barang');
			if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $result['status'] = FALSE;
            }
        }
		return $this->db->query($sql3)->result();
    }
	
	function label_barcodes_delete($id) {
        $this->db->delete('barcode_barang', array('id' => $id));
        return TRUE;
    }
	
	/*Label Barcode*/
	
	/*Lembar SO*/
	
	function get_list_lembar_so($limit, $start, $search){
        $q = '';

        if ($search['pencarian'] !== '') {
            $q = " and kb.nama like '%".$search['pencarian']."%' ";
        }

        $limit = " limit $start , $limit";
		
		$select = "select kb.*, kb.nama as nama_kategori ";
        $count = "select count(kb.id) as count ";

        $sql = "from kategori_barang kb 
				where kb.id is not null $q";
        $order = " order by kb.id";
		$query = $this->db->query($select.$sql.$order.$limit);
        $result['data'] = $query->result();
        $result['jumlah'] = $this->db->query($count.$sql)->row()->count;
        return $result;
    }
	
	function get_kategori_cetak($id) {
        $sql = "select kb.nama as kategori_barang 
				from kategori_barang kb 
				where kb.id = '".$id."'";
        return $this->db->query($sql)->row();
    }
	
	function get_produk_cetak($id) {
        $sql = "select b.nama as nama_barang, 
				IFNULL((select sum(s.masuk)-sum(s.keluar) from stok s where s.id_barang=b.barcode_barang), '0') as sisa, 
				IFNULL((select count(so.barcode) from stok_so so where so.barcode=b.barcode_barang), '0') as stok_opname, 
				(IFNULL((select sum(s.masuk)-sum(s.keluar) from stok s where s.id_barang=b.barcode_barang), '0') + 
				IFNULL((select sum(so.jumlah) from stok_so so where so.barcode=b.barcode_barang), '0')) as selisih 
				from barang b left join kategori_barang kb on (b.kategori = kb.id) 
				left join stok s on (s.id_barang=b.barcode_barang) 
				left join stok_so so on (so.barcode=b.barcode_barang) 
				where b.kategori = '".$id."' group by b.id";
        return $this->db->query($sql)->result();
    }
	/*Lembar SO*/
	
	/*Status SO*/
	
	function get_list_status_so($limit, $start, $search){
        $q = '';

        if ($search['pencarian'] !== '') {
            $q = " and s.status_so like '%".$search['pencarian']."%' ";
        }

        $limit = " limit $start , $limit";
		
		$select = "select s.*, s.status_so as status_so ";
        $count = "select count(s.id) as count ";

        $sql = "from status_so s 
				where s.id is not null $q";
        $order = " order by s.id";
		$query = $this->db->query($select.$sql.$order.$limit);
        $result['data'] = $query->result();
        $result['jumlah'] = $this->db->query($count.$sql)->row()->count;
        return $result;
    }
	
	function aktivating_so($param) {
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		if ($param['value'] === 'off') {
            $status = 'Tutup';
			$this->db->query('INSERT INTO stok (tanggal, jam, transaksi, id_barang, masuk)
                     SELECT "'.$tgl.'", "'.$jam.'", ket_so, barcode, jumlah from stok_so');
		
			$this->db->truncate('stok_so');
        } else {
            $status = 'Buka';
			$add = array(
                'tanggal' => $tgl,
				'jam' => $jam
            );
			$this->db->insert('history_so', $add);
			$id = $this->db->insert_id();
        }
	$array = array('id' => $param['id']);
        $this->db->where($array);
        $this->db->update('status_so', array('status_so' => $status));
        return TRUE;
    }
	
	/*Status SO*/
	
	/*KOREKSI*/
	function get_list_so_barang($limit, $start, $search){
        $q = NULL;
        if ($search['pencarian'] !== '') {
            $q = " and b.nama like '%".$search['pencarian']."%' ";
        }
        $limitation = "";
        if ($limit !== NULL) {
            $limitation = " limit $start, $limit";
        }
        $sql = "select b.*, IFNULL(b.nama,'') as nama_barang, kt.nama as kategori, 
			IFNULL((select sum(s.masuk)-sum(s.keluar) from stok s where s.id_barang=b.barcode_barang), '0') as sisa, 
			IFNULL((select sum(so.jumlah) from stok_so so where so.barcode=b.barcode_barang), '0') as stok_opname, 
			(IFNULL((select sum(s.masuk)-sum(s.keluar) from stok s where s.id_barang=b.barcode_barang), '0') + 
			IFNULL((select sum(so.jumlah) from stok_so so where so.barcode=b.barcode_barang), '0')) as selisih, 
            IFNULL(b.barcode_barang,'') as barcode_barang, IFNULL(st.nama,'') as nama_satuan, IFNULL(st.nama,'') as satuan, b.aktif as aktif 
            from stok_so so 
			left join barang b on (so.barcode = b.barcode_barang) 
			left join stok s on (s.id_barang=b.barcode_barang) 
            join kategori_barang kt on (b.kategori = kt.id)
            left join satuan st on (b.satuan = st.id)
            where b.id is not NULL $q
            ";
        $order = " group by so.barcode order by b.nama ";
        $result = $this->db->query($sql.$order.$limitation)->result();
        
        //echo "<pre>".$sql.$q.$order.$limit."</pre>";
        $result['data'] = $result;
        $result['jumlah'] = $this->db->query($sql.$q)->num_rows();
        return $result;
    }
	/*SO Barang*/
	function get_auto_barang_stok($q, $start, $limit){
        $param = NULL; $having = NULL;
        if ($q['jenissppb'] !== '') {
            $param.=" and b.kategori = '".$q['jenissppb']."'";
        }
		if ($q['cekstok'] !== '') {
            $having.=" having sisa > 0";
        }
        $limit = " limit $start, $limit";
        $sql = "select b.*, b.barcode_barang as id, concat_ws(' ',b.nama, IFNULL(s.nama,'')) as nama, 
            IFNULL(s.nama,'') as satuan, CONCAT_WS(' ',(sum(st.masuk)-sum(st.keluar)), s.nama) as sisa, 
			b.nama as nama_barang from barang b 
			join stok st on (st.id_barang = b.barcode_barang)
            left join satuan s on (b.satuan = s.id) 
            left join supplier pb on (b.id_supplier = pb.id) 
            where b.nama like ('%".$q['search']."%') $param group by st.id_barang $having order by b.nama";
        
        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query($sql)->num_rows();
        return $data;
    }
	
	function get_sisa_barang($param) {
        $sql = "select IFNULL(sum(s.masuk)-sum(s.keluar),'0') as sisa from stok s 
            where s.id_barang = '".$param['barang']."'";
        return $this->db->query($sql);
    }
	
	function get_ed_barang($id_barang) {
        $sql = "select sum(s.masuk-s.keluar) as sisa from stok s where s.id_barang = '$id_barang' having sisa > 0";
        return $this->db->query($sql);
    }
	
	function get_list_koreksi_stok($limit, $start, $search) {
        $q = null;
        if ($search['key'] !== '') {
            $q.=" and nama_barang like '%".$search['key']."%'";
        }
        $sql = "select s.*, concat_ws(' ',b.nama, st.nama, IFNULL(pb.nama,'')) as nama_barang 
			from stok s
            join barang b on (s.id_barang = b.barcode_barang)
            join users u on (s.id_users = u.id)
            left join satuan st on (b.satuan = st.id)
            left join supplier pb on (b.id_supplier = pb.id)
        where s.transaksi = 'Koreksi Stok' order by s.id desc";
        $limitation = null;
        $limitation.=" limit $start , $limit";
        
        $query = $this->db->query($sql . $limitation);
        //echo $sql . $limitation;
        $queryAll = $this->db->query($sql);
        $data['data'] = $query->result();
        $data['jumlah'] = $queryAll->num_rows();
        return $data;
    }
	
	function save_koreksi_stok() {
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		$id_barang  = post_safe('id_barang');
        $penyesuaian= post_safe('penyesuaian');
        $keterangan = post_safe('alasan');
        $id_user    = $this->session->userdata('id_user');
		
		if (is_array($id_barang)) {
            foreach ($id_barang as $key => $data) {
                if ($penyesuaian[$key] > 0) {
                    $data_stok = array(
                        'tanggal' => $tgl,
					'jam' => $jam,
                    'transaksi' => 'Koreksi Stok',
                    'id_barang' => $data,
                    'masuk' => abs($penyesuaian[$key]),
                    'id_users' => $id_user,
                    'keterangan' => $keterangan[$key]
                );
                $this->db->insert('stok', $data_stok);
            } else {
                $data_stok = array(
                    'tanggal' => $tgl,
					'jam' => $jam,
                    'transaksi' => 'Koreksi Stok',
                    'id_barang' => $data,
                    'keluar' => abs($penyesuaian[$key]),
                    'id_users' => $id_user,
                    'keterangan' => $keterangan[$key]
                );
                $this->db->insert('stok', $data_stok);
                }
            }
            return TRUE;
        } else {
            return FALSE;
        }
    }
    
    function koreksi_stok_delete($id) {
        $this->db->delete('stok', array('id' => $id));
    }
	/*KOREKSI*/    
}

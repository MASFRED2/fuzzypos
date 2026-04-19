<?php defined('BASEPATH') OR exit('No direct script access allowed');

class M_masterdata extends CI_Model{
    
    function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
    }
	
	function status_barang() {
        return array(
            'Ya' => 'Aktif',
            'Tidak' => 'Tidak Aktif'
        );
    }
	
	function get_jenis_margin() {
        return array(
            'Rupiah' => 'Rp'
        );
    }
	
	/*BARANG*/
    function get_kategori_barang() {
        return $this->db->query("select * from kategori_barang");
    }
    
    function get_kemasan_barang($id_barang) {
        $sql = "select k.*, s.nama 
            from kemasan_barang k
            join barang b on (k.id_barang = b.id)
            join satuan s on (k.id_kemasan = s.id)
            where k.id_barang = '$id_barang'";
        return $this->db->query($sql);
    }
	
	function get_list_barang($limit, $start, $search){
        $q = NULL;
        if ($search['pencarian'] !== '') {
            $q = " and b.nama like '%".$search['pencarian']."%' 
			or barcode_barang like '%".$search['pencarian']."%' ";
        }
        $limitation = "";
        if ($limit !== NULL) {
            $limitation = " limit $start, $limit";
        }
        $sql = "select b.*, IFNULL(b.nama,'') as nama_barang, IFNULL(s.nama,'') as supplier, kt.nama as kategori, b.rak as rak,
            IFNULL(b.barcode_barang,'') as barcode_barang, IFNULL(st.nama,'') as nama_satuan, IFNULL(st.nama,'') as satuan, b.aktif as aktif 
            from barang b 
            join kategori_barang kt on (b.kategori = kt.id)
            left join supplier s on (b.id_supplier = s.id)
            left join satuan st on (b.satuan = st.id)
            where b.id is not NULL $q
            ";
        $order = " order by b.aktif DESC ";
        $result = $this->db->query($sql.$order.$limitation)->result();
        foreach ($result as $key => $value) {
            $sql_child = "select kb.isi, s.nama as kemasan, st.nama as satuan from kemasan_barang kb
                join satuan s on (kb.id_kemasan = s.id)
                join satuan st on (kb.id_satuan = st.id)
                where kb.id_barang = '".$value->id."'
                ";
            $result[$key]->kemasan = $this->db->query($sql_child)->result();
        }
        //echo "<pre>".$sql.$q.$order.$limit."</pre>";
        $result['data'] = $result;
        $result['jumlah'] = $this->db->query($sql.$q)->num_rows();
        return $result;
    }
    
    function save_data_barang(){
        $id         = post_safe('id');
        $supplier   = (post_safe('supplier') !== '')?post_safe('supplier'):'NULL';
        $code       = post_safe('code');
		$nama       = post_safe('nama');
		$status     = post_safe('status');
		$asal       = post_safe('asal');
		$merk       = post_safe('merk');
        $barcode    = post_safe('barcode_barang'); // ARRAY BARCODE
        $rak        = post_safe('rak');
        $satuan 	= (post_safe('s_sediaan') !== '')?post_safe('s_sediaan'):'NULL';
        $stok_min   = post_safe('stok_min');
        $harga_supplier = ((post_safe('harga_supplier') !== '')?currencyToNumber(post_safe('harga_supplier')):0);
        $margin_persen   = post_safe('margin_persen');
		$margin_barang_rp = ((post_safe('margin_barang_rp') !== '')?currencyToNumber(post_safe('margin_barang_rp')):0);
		$harga_jual = ((post_safe('harga_jual') !== '')?currencyToNumber(post_safe('harga_jual')):0);
		$margin_barang_rp_r = ((post_safe('margin_barang_rp_r') !== '')?currencyToNumber(post_safe('margin_barang_rp_r')):0);
		$harga_jual_r = ((post_safe('harga_jual_r') !== '')?currencyToNumber(post_safe('harga_jual_r')):0);
        $kategori   = post_safe('kategori');
		$jenis_margin  = post_safe('jenis_margin');
        $tgl = date('Y-m-d');
		$jam = date('H:i:s');
		
        $this->db->trans_begin();
        if ($id === '') {
            if ($jenis_margin === 'Rupiah') {
			$data = array(
                    'barcode_barang' => $barcode,
                    'code' => $code,
                    'nama' => $nama,
                    'asal' => $asal,
                    'merk' => $merk,
                    'id_supplier' => $supplier,
                    'rak' => $rak,
                    'satuan' => $satuan,
                    'stok_minimal' => $stok_min,
                    'harga_supplier' => $harga_supplier,
                    'margin_persen' => '0',
                    'margin_barang_rp' => $margin_barang_rp_r,
                    'harga_jual' => $harga_jual_r,
                    'kategori' => $kategori,
					'jenis_margin' => $jenis_margin,
					'aktif' => $status
                    );	
			} else {
			$data = array(
                    'barcode_barang' => $barcode,
                    'code' => $code,
                    'nama' => $nama,
                    'asal' => $asal,
                    'merk' => $merk,
                    'id_supplier' => $supplier,
                    'rak' => $rak,
                    'satuan' => $satuan,
                    'stok_minimal' => $stok_min,
                    'harga_supplier' => $harga_supplier,
                    'margin_persen' => $margin_persen,
                    'margin_barang_rp' => $margin_barang_rp,
                    'harga_jual' => $harga_jual,
                    'kategori' => $kategori,
					'jenis_margin' => $jenis_margin,
					'aktif' => $status
                    );
			}
            $this->db->insert('barang',$data);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $result['status'] = FALSE;
            }
            $result['id'] = $this->db->insert_id();
			$barang = $result['id'];
			$data2 = array(
                    'id_barang' => $barang,
                    'tanggal' => $tgl,
					'jam' => $jam,
					'create_users' => $id_user,
					'status_print' => 'Belum'
                    );
            $this->db->insert('perubahan_barang',$data2);
            
            if (isset($_POST['jumlah'])) {
                $jumlah     = $_POST['jumlah'];
                if (isset($jumlah)) {
                    for ($i = 0; $i <= $jumlah; $i++) {
                        
                        //$id_kemasan = $_POST['id_kemasan'.$i];
                        $barcode    = $_POST['barcode'.$i];
                        $kemasan    = $_POST['kemasan'.$i]; // kemasan terbesar
                        $isi        = $_POST['isi'.$i];
                        $satuan     = $_POST['satuan'.$i]; // kemasan terkecil
                        $isi_satuan = $_POST['isi_kecil'.$i];

                        $query="insert into kemasan_barang set 
                            id_barang = '".$result['id']."',
                            barcode = '$barcode',
                            id_kemasan = '$kemasan',
                            isi = '$isi',
                            id_satuan = '$satuan',
                            isi_satuan = '$isi_satuan'";
                        $this->db->query($query);
                    }
                    
                    if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        $result['status'] = FALSE;
                    } else {
                        $this->db->trans_commit();
                        $result['status'] = TRUE;
                    }
                }
            }
            $this->db->where('id_barang', $result['id']);
            $this->db->update('kemasan_barang', array('default_kemasan' => '0'));
            $get    = $this->db->query("select id, (isi*isi_satuan) as jml from kemasan_barang where id_barang = '".$result['id']."' order by jml asc limit 1")->row();
            $update = "update kemasan_barang set default_kemasan = '1' where id = '".$get->id."'";
            $this->db->query($update);
        } else {
            $data = array(
                    'barcode_barang' => $barcode,
                    'code' => $code,
                    'nama' => $nama,
                    'asal' => $asal,
                    'merk' => $merk,
                    'id_supplier' => $supplier,
                    'rak' => $rak,
                    'satuan' => $satuan,
                    'stok_minimal' => $stok_min,
                    'harga_supplier' => $harga_supplier,
                    'margin_persen' => '0',
                    'margin_barang_rp' => $margin_barang_rp_r,
                    'harga_jual' => $harga_jual_r,
                    'kategori' => $kategori,
					'jenis_margin' => $jenis_margin,
					'aktif' => $status
                    );	
			
//			$data = array(
//                    'barcode_barang' => $barcode,
//                    'code' => $code,
//                    'nama' => $nama,
//                    'asal' => $asal,
//                    'merk' => $merk,
//                    'id_supplier' => $supplier,
//                    'rak' => $rak,
//                    'satuan' => $satuan,
//                    'stok_minimal' => $stok_min,
//                    'harga_supplier' => $harga_supplier,
//                    'margin_persen' => $margin_persen,
//                    'margin_barang_rp' => $margin_barang_rp,
//                    'harga_jual' => $harga_jual,
//                    'kategori' => $kategori,
//					'aktif' => $status
//                    );
            $this->db->where('id', $id);
            $this->db->update('barang', $data);
            $result['id'] = $id;
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $result['status'] = FALSE;
            } else {
                $this->db->trans_commit();
                $result['status'] = TRUE;
            }
            
//            if (isset($_POST['jumlah'])) {
//                $jumlah     = $_POST['jumlah'];
//                for ($i = 0; $i <= $jumlah; $i++) {
//                    
//                    $id_kemasan = $_POST['id_kemasan'.$i];
//                    $barcode    = $_POST['barcode'.$i];
//                    $kemasan    = $_POST['kemasan'.$i]; // kemasan terbesar
//                    $isi        = $_POST['isi'.$i];
//                    $satuan     = $_POST['satuan'.$i]; // kemasan terkecil
//                    $isi_satuan = $_POST['isi_kecil'.$i];
//                    if ($id_kemasan !== '') {
//                        $query="update kemasan_barang set 
//                            id_barang = '$id',
//                            barcode = '$barcode',
//                            id_kemasan = '$kemasan',
//                            isi = '$isi',
//                            id_satuan = '$satuan',
//                            isi_satuan = '$isi_satuan'
//                            where id = '$id_kemasan'";
//                    } else {
//                        $query="insert into kemasan_barang set 
//                            id_barang = '$id',
//                            barcode = '$barcode',
//                            id_kemasan = '$kemasan',
//                            isi = '$isi',
//                            id_satuan = '$satuan',
//                            isi_satuan = '$isi_satuan'";
//                    }
//                    $this->db->query($query);
//                    if ($this->db->trans_status() === FALSE) {
//                        $this->db->trans_rollback();
//                        $result['status'] = FALSE;
//                    } else {
//                        $this->db->trans_commit();
//                        $result['status'] = TRUE;
//                    }
//                }
//            }
//            $this->db->where('id_barang', $id);
//            $this->db->update('kemasan_barang', array('default_kemasan' => '0'));
//            $get    = $this->db->query("select id, (isi*isi_satuan) as jml from kemasan_barang where id_barang = '$id' order by jml asc limit 1")->row();
//            $update = "update kemasan_barang set default_kemasan = '1' where id = '".$get->id."'";
//            $this->db->query($update);
        }
        return $result;
    }
    
    function delete_data_kemasan_barang($id_kemasan) {
        $this->db->where('id', $id_kemasan)->delete('kemasan_barang');
    }
            
    function get_data_barang($id) {
        $sql = "select b.*, IFNULL(b.nama,'') as nama_barang, IFNULL(s.nama,'') as supplier, kt.nama as kategori_barang,
            kb.barcode as barcode, IFNULL(st.nama,'') as nama_satuan, IFNULL(b.code,'') as code, IFNULL(b.satuan,'') as satuan, IFNULL(b.merk,'') as merk, 
			IFNULL(b.margin_barang_rp,'0') as margin_barang_rp, IFNULL(b.margin_persen,'') as margin_persen 
            from barang b 
            join kategori_barang kt on (b.kategori = kt.id)
            left join supplier s on (b.id_supplier = s.id)
            left join satuan st on (b.satuan = st.id) 
			left join kemasan_barang kb on (b.id = kb.id_barang) where b.id = '$id'
            ";
        return $this->db->query($sql);
    }
    
    function delete_data_barang($id){
        $this->db->where('id', $id)->delete('barang');
    }
    
    function satuan_load_data($status = null) {
        $q = NULL;
        if ($status != NULL) {
            $q = "and is_satuan_kemasan = '$status' ";
        }
        $sql = "select * from satuan where view_on = 'Inventory' $q order by nama asc";
        return $this->db->query($sql);
    }

    
    function golongan_load_data() {
        $sql = "select * from golongan order by nama asc";
        return $this->db->query($sql);
    }
    
    function sediaan_load_data($status = null) {
        $q = NULL;
        if ($status != NULL) {
            $q = "where id = '$status'";
        }
        $sql = "select * from sediaan $q order by nama asc";
        return $this->db->query($sql);
    }
    
    function kategori_barang_load() {
        $sql = "select * from kategori_barang ORDER by nama";
        return $this->db->query($sql);
    }
	/* Barang */
	
	/* Diskon */
	function get_list_diskon($limit = null, $start, $search){
        $q = NULL;
		
        if ($search['pencarian'] !== '') {
            $q.= "and b.nama = '".$search['pencarian']."'";
        }
        
        if($limit != null){
            $limit = " limit $start , $limit";
        }else{
            $limit = '';
        }

        $select = "select b.*, b.nama as nama, b.harga_jual as harga_jual, b.harga_diskon as harga_diskon, 
		(b.harga_jual - b.harga_diskon) as harga_setelah_diskon ";
		
		$sql = "from barang b where (b.harga_diskon > 0 OR b.keterangan <> '') $q";
        $order = " order by b.batas_diskon DESC";
		$query = $this->db->query($select.$sql.$order.$limit);
        $result['data'] = $query->result();
        $result['jumlah'] = $this->db->query($select.$sql.$order)->num_rows();
        return $result;
    }
	
	function get_auto_barang_diskon($q, $start, $limit){
        $param = NULL;
        if ($q['jenissppb'] !== '') {
            $param.=" and b.kategori = '".$q['jenissppb']."'";
        }
        $limitation = " limit $start, $limit";
        $select = "select b.*, b.nama as nama, 
            IFNULL(s.nama,'') as satuan, b.nama as nama_barang ";
        $count = "select count(b.id) as count ";
        $sql = "from barang b 
            left join satuan s on (b.satuan = s.id) 
            left join supplier pb on (b.id_supplier = pb.id) 
            where b.nama like ('%".$q['search']."%') $param order by b.nama";
        
        $data['data'] = $this->db->query($select.$sql.$limitation)->result();
        if ($this->db->query($select.$sql.$limitation)->num_rows() > 0) {
            $data['total'] = $this->db->query($count.$sql)->row()->count;
        }
        return $data;
    }
	
	function update_data_diskon($data){
        $id = $data['id'];
        $this->db->where('id', $data['id'])->update('barang', $data);

        return $id;
    }
	
	function delete_data_diskon($id){
        $this->db->where('id', $id)->update('barang', array('harga_diskon' => '0', 'batas_diskon' => '0000-00-00', 'keterangan' => ''));
    }
	
	/* Diskon */
	
    /* Pabrik */    
    function get_list_pabrik($limit, $start, $search){
        $q = '';

        if ($search['pencarian'] !== '') {
            $q = " and nama like '%".$search['pencarian']."%'  ";
        }

        $limit = " limit $start , $limit";

        $sql = "select * from pabrik where id is not null $q";
        $order = " order by nama ";
        $query = $this->db->query($sql.$order.$limit);
        $result['data'] = $query->result();
        $result['jumlah'] = $this->db->query(sql_count("pabrik", $q))->row()->count;
        return $result;
    }

    function update_data_pabrik($data){
        if ($data['id'] === false) {
            // insert
            $this->db->insert('pabrik', $data);
            $id = $this->db->insert_id();
        }else{
            // Update
            $id = $data['id'];
            $this->db->where('id', $data['id'])->update('pabrik', $data);
        }

        return $id;
    }

    function delete_data_pabrik($id){
        $this->db->where('id', $id)->delete('pabrik');
    }

    function get_auto_pabrik($q, $start, $limit) {
        $limit = " limit $start, $limit";
        $w = "nama like ('%$q%')";
        $sql = "select * from pabrik 
            where $w order by nama";

        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query(sql_count_auto("pabrik", $w))->row()->count;
        return $data;
    }

    /* Pabrik */

    /* Sediaan */
    function get_list_sediaan($limit, $start, $search){
        $q = '';

        if ($search['pencarian'] !== '') {
            $q = " and nama like '%".$search['pencarian']."%'  ";
        }

        $limit = " limit $start , $limit";

        $sql = "select * from sediaan where id is not null $q";
        $order = " order by nama ";
        $query = $this->db->query($sql.$order.$limit);
        $result['data'] = $query->result();
        $result['jumlah'] = $this->db->query(sql_count("sediaan", $q))->row()->count;
        return $result;
    }

    function update_data_sediaan($data){
        if ($data['id'] === false) {
            // insert
            $this->db->insert('sediaan', $data);
            $id = $this->db->insert_id();
        }else{
            // Update
            $id = $data['id'];
            $this->db->where('id', $data['id'])->update('sediaan', $data);
        }

        return $id;
    }

    function delete_data_sediaan($id){
        $this->db->where('id', $id)->delete('sediaan');
    }

    function get_auto_sediaan($q, $start, $limit){
        $limit = " limit $start, $limit";
        $w = "nama like ('%$q%')";
        $sql = "select * from sediaan 
            where $w order by nama";
        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query(sql_count_auto("sediaan", $w))->row()->count;
        return $data;
    }

    /* Sediaan */

    /* Satuan */
    function get_list_satuan($limit, $start, $search){
        $q = '';

        if ($search['pencarian'] !== '') {
            $q = " and nama like '%".$search['pencarian']."%'  ";
        }

        $limit = " limit $start , $limit";

        $sql = "select * from satuan where id is not null $q";
        $order = " order by nama ";
        $query = $this->db->query($sql.$order.$limit);
        $result['data'] = $query->result();
        $result['jumlah'] = $this->db->query(sql_count("satuan", $q))->row()->count;
        return $result;
    }

    function update_data_satuan($data){
        if ($data['id'] === false) {
            // insert
            $this->db->insert('satuan', $data);
            $id = $this->db->insert_id();
        }else{
            // Update
            $id = $data['id'];
            $this->db->where('id', $data['id'])->update('satuan', $data);
        }

        return $id;
    }

    function delete_data_satuan($id){
        $this->db->where('id', $id)->delete('satuan');
    }

    function get_auto_satuan($q, $view_on, $start, $limit){
        $limit = " limit $start, $limit";
        $w = "nama like ('%$q%')";

        if ($view_on !== '') {
            $w .= " and view_on = '".$view_on."' ";
        }
        $sql = "select * from satuan 
            where  
            $w 
            order by nama";
        //echo $sql;
        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query(sql_count_auto("satuan", $w))->row()->count;
        return $data;
    }

    /* Satuan */
    
	function get_auto_barang($q, $start, $limit){
        $param = NULL;
        if ($q['jenissppb'] !== '') {
            $param.=" and b.kategori = '".$q['jenissppb']."'";
        }
        $limitation = " limit $start, $limit";
        $select = "select b.*, concat_ws(' ',b.nama, IFNULL(s.nama,''), IF(b.aktif='Tidak','<font color=red><b>(BARANG TIDAK AKTIF)</b></font>',''), '<small><i>', IFNULL(pb.nama,''), '</i></small>') as nama, 
            IFNULL(s.nama,'') as satuan, b.nama as nama_barang ";
        $count = "select count(b.id) as count ";
        $sql = "from barang b 
            left join satuan s on (b.satuan = s.id) 
            left join supplier pb on (b.id_supplier = pb.id) 
            where b.nama like ('%".$q['search']."%') $param order by b.nama";
        
        $data['data'] = $this->db->query($select.$sql.$limitation)->result();
        if ($this->db->query($select.$sql.$limitation)->num_rows() > 0) {
            $data['total'] = $this->db->query($count.$sql)->row()->count;
        }
        return $data;
    }
	
	function get_auto_label_barang($q, $start, $limit){
        $param = NULL;
        if ($q['jenissppb'] !== '') {
            $param.=" and b.kategori = '".$q['jenissppb']."'";
        }
        $limitation = " limit $start, $limit";
        $select = "select b.*, b.barcode_barang as id, concat_ws(' ',b.nama, IFNULL(s.nama,''), IF(b.aktif='Tidak','<font color=red><b>(BARANG TIDAK AKTIF)</b></font>',''), '<small><i>', IFNULL(pb.nama,''), '</i></small>') as nama, 
            IFNULL(s.nama,'') as satuan, b.nama as nama_barang ";
        $count = "select count(b.id) as count ";
        $sql = "from barang b 
            left join satuan s on (b.satuan = s.id) 
            left join supplier pb on (b.id_supplier = pb.id) 
            where b.nama like ('%".$q['search']."%') $param order by b.nama";
        
        $data['data'] = $this->db->query($select.$sql.$limitation)->result();
        if ($this->db->query($select.$sql.$limitation)->num_rows() > 0) {
            $data['total'] = $this->db->query($count.$sql)->row()->count;
        }
        return $data;
    }

    function get_auto_barang_supplier($q, $start, $limit) {
        $limit = " limit $start, $limit";
        $id_supplier = get_safe('id_supplier');
        $select = "select b.* ";
        $src = "";
        if ($id_supplier !== '') {
            $src = " b.id_supplier = '$id_supplier'";
        }
        $count = "select count(b.id) as count ";
        $sql = "from barang_supplier b 
        join supplier s on (b.id_supplier = s.id)
        join barang br on (b.id_barang = br.id)
        where b.id is not NULL $src";
        //echo $select.$sql.$limit;
        $data['data'] = $this->db->query($select.$sql.$limit)->result();
        if ($this->db->query($select.$sql.$limit)->num_rows() > 0) {
            $data['total'] = $this->db->query($count.$sql)->row()->count;
        }
        return $data;
    }
    
    function get_auto_barang_stok($q, $start, $limit){
        $param = NULL; $having = NULL;
        if ($q['penjamin'] !== '') {
            $param.=" and bp.id_penjamin = '".$q['penjamin']."'";
        }
        if ($q['cekstok'] !== '') {
            //$having.=" group by st.id_barang";
        }
        $group = " group by st.id_barang having sisa > 0";
        $limit = " limit $start, $limit";
        $order = " order by b.nama";
        $select = "select b.*, concat_ws(' ',b.nama, b.kekuatan, IFNULL(s.nama,''), IFNULL(sd.nama,''), '<small><i>', IFNULL(pb.nama,''), '</i></small>') as nama, 
                IFNULL(s.nama,'') as satuan_kekuatan, (sum(masuk)-sum(keluar)) as sisa_stok, (b.hpp+(b.hpp*(b.margin_resep/100))) as harga_jual, 
                (sum(masuk)-sum(keluar)) as sisa ";
        
        $sql = "from barang b
            left join satuan s on (b.satuan_kekuatan = s.id) 
            left join barang_penjamin bp on (bp.id_barang = b.id)
            join stok st on (st.id_barang = b.id)
            join kemasan_barang k on (k.id_barang = b.id)
            join satuan stn on (k.id_kemasan = stn.id)
            left join sediaan sd on (b.id_sediaan = sd.id)
            left join pabrik pb on (b.id_pabrik = pb.id)
            inner join (
                select min(isi*isi_satuan) as minisi, id_barang from kemasan_barang
                group by id_barang
            ) km on (k.isi*k.isi_satuan = km.minisi and k.id_barang = km.id_barang)
            where st.id_unit = '".$this->session->userdata('id_unit')."' 
                and b.aktif = 'Ya'
                and st.ed > '".date("Y-m-d")."' 
                and b.nama like ('%".$q['search']."%') $param";
        $sql2 = "select count(*) as count from (select (sum(masuk)-sum(keluar)) as sisa from barang b
            left join satuan s on (b.satuan_kekuatan = s.id) 
            left join barang_penjamin bp on (bp.id_barang = b.id)
            join stok st on (st.id_barang = b.id)
            join kemasan_barang k on (k.id_barang = b.id)
            join satuan stn on (k.id_kemasan = stn.id)
            left join sediaan sd on (b.id_sediaan = sd.id)
            left join pabrik pb on (b.id_pabrik = pb.id)
            inner join (
                select min(isi*isi_satuan) as minisi, id_barang from kemasan_barang
                group by id_barang
            ) km on (k.isi*k.isi_satuan = km.minisi and k.id_barang = km.id_barang)
            where st.id_unit = '".$this->session->userdata('id_unit')."' and b.aktif = 'Ya' and st.ed > '".date("Y-m-d")."' and b.nama like ('%".$q['search']."%') $param $group) as count";
        //echo $select.$sql.$group.$having.$order.$limit;
        $data['data'] = $this->db->query($select.$sql.$group.$having.$order.$limit)->result();
        if ($this->db->query($select.$sql.$group.$having.$order.$limit)->num_rows() > 0) {
            $data['total'] = $this->db->query($sql2)->row()->count;
        }
        return $data;
    }
    
    function get_auto_barang_supplier2($q, $start, $limit){
        $param = NULL;
        if (isset($q['supplier']) and $q['supplier'] !== '') {
            $param = " and bp.id_supplier = '".$q['supplier']."'";
        }
        $limit = " limit $start, $limit";
        $sql = "select b.*, IFNULL(s.nama,'') as satuan_kekuatan, IFNULL(p.nama,'<i>Tidak ada nama pabrik</i>') as pabrik from barang b
            left join satuan s on (b.satuan_kekuatan = s.id) 
            left join barang_supplier bp on (bp.id_barang = b.id)
            left join pabrik p on (b.id_pabrik = p.id)
            where b.nama like ('%".$q['search']."%') $param order by b.nama";
        //echo $sql;
        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query($sql)->num_rows();
        return $data;
    }
	
	/* Supplier */    
    function get_list_supplier($limit, $start, $search){
        $q = '';

        if ($search['pencarian'] !== '') {
            $q = " and nama like '%".$search['pencarian']."%'  ";
        }

        $limit = " limit $start , $limit";

        $sql = "select * from supplier where id is not null";
        $order = " order by nama ";
        $query = $this->db->query($sql.$q.$order.$limit);
        $result['data'] = $query->result();
        $result['jumlah'] = $this->db->query($sql.$q)->num_rows();
        return $result;
    }
	
	function get_auto_supplier($q, $start, $limit){
        $limit = " limit $start, $limit";
        $sql = "select IFNULL(s.id,'') as id, IFNULL(s.nama,'') as nama 
		from supplier s 
		where s.nama like ('%$q%') order by s.nama";
        $data['data'] = $this->db->query($sql.$limit)->result();
        $data['total'] = $this->db->query($sql)->num_rows();
        return $data;
    }
	
	function update_data_supplier($data){
        if ($data['id'] === false) {
            // insert
            $this->db->insert('supplier', $data);
            $id = $this->db->insert_id();
        }else{
            // Update
            $id = $data['id'];
            $this->db->where('id', $data['id'])->update('supplier', $data);
        }

        return $id;
    }
	
	function delete_data_supplier($id){
        $this->db->where('id', $id)->delete('supplier');
    }
	/* Supplier */    
}

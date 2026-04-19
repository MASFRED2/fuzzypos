<?php

class M_users extends CI_Model {
    
    function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
    }
    
    function validate_my_account($username, $password, $with_md5 = false) {
        $key = $password;
        if ($with_md5) {
            $key = md5($password);
        }
        $sql = "select u.*, g.nama as profesi, p.nama as nama_pegawai, p.jenis_kelamin_pegawai as kelamin 
                from rtd_users u
                join rtd_group_users g on (u.id_group_users = g.id)
                join rtd_pegawai p on (u.id_pegawai = p.id) 
				where u.username = '$username' and u.password = '".$key."'";
        return $this->db->query($sql);
    }
	
	function validate_my_licensi($licensi, $with_md5 = false) {
        $key = $licensi;
        if ($with_md5) {
            $key = md5($licensi);
        }
        $sql = "select l.* 
                from rtd_lisensi l
                where l.kode_lisensi = '".$key."'";
        return $this->db->query($sql);
    }

    function check_my_account($id_user, $password) {
        $sql = "select u.*
            from rtd_users u
            where u.id = '$id_user' and u.password = '".md5($password)."'";
        return $this->db->query($sql);
    }

}
?>

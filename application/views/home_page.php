<link rel="stylesheet" href="<?= base_url('assets/css/full-slider.css') ?>" />
<style type="text/css">

        

        /*@import url(<?= base_url() ?>assets/login2/googleapis/opensans.css?family=Open+Sans:400,300,600);*/
        #slider {
          position: relative;
          overflow: hidden;
          margin: 0 auto 0 auto;
          border-radius: 4px;
        }

        #slider ul {
          position: relative;
          margin: 0;
          padding: 0;
          height: 190px;
          list-style: none;
        }

        #slider ul li {
          position: relative;
          display: block;
          float: left;
          margin: 0;
          padding: 0;
          width: 190px;
          height: 250px;
          background: #fff;
          text-align: center;
          line-height: 250px;
        }

        a.control_prev, a.control_next {
          position: absolute;
          top: 86%;
          z-index: 999;
          display: block;
          padding: 4% 3%;
          width: auto;
          height: auto;
          background: #fff;
          color: #fff;
          text-decoration: none;
          font-weight: 600;
          font-size: 18px;
          opacity: 0.5;
          cursor: pointer;
        }

        a.control_prev:hover, a.control_next:hover {
          opacity: 1;
          -webkit-transition: all 0.2s ease;
        }

        a.control_prev {
          border-radius: 0 2px 2px 0;
        }

        a.control_next {
          right: 0;
          border-radius: 2px 0 0 2px;
        }

        .slider_option {
          position: relative;
          margin-left: 590px;
          /*margin: 10px auto;*/
          /*width: 160px;*/
          font-size: 12px;
          color: #FFFFFF;
        }
    </style>
<script type="text/javascript">
    $(function(){
        get_list_keranjang(1); 
        //$('#wizards').bwizard();
        sub_total_harga()
		$('#bt_tambah').click(function(){
            $('#datamodal_no').modal('show');
            reset_form();
            $('#tanggal').val('<?= date("d/m/Y") ?>');
        });

        $('#reset-penjualan').click(function(){
            get_list_keranjang(1);
        });

        $('.form-control').keyup(function(){
            if($(this).val() !== ''){
                dc_validation_remove(this);
            }
        });
		
		$('#barang').select2({
            minimumInputLength:2,
			ajax: {
                url: "<?= base_url('api/app_auto/barang_auto') ?>",
                dataType: 'json',
                quietMillis: 100,
                data: function (term, page) { // page is the one-based page number tracked by Select2
                    return {
                        q: term, //search term
                        page: page, // page number
                    };
                },
                results: function (data, page) {
                    var more = (page * 20) < data.total; // whether or not there are more results available
         
                    // notice we return the value of more so Select2 knows if more results can be loaded
                    return {results: data.data, more: more};
                }
            },
            formatResult: function(data){
                var markup = '<b>'+data.nama+'</b> <i>Rp.'+money_format(data.harga_jual)+'</i>';
                return markup;
            }, 
            formatSelection: function(data){
                return data.nama;
            }
        });
		
		$('#barang_eceran').select2({
            minimumInputLength:2,
			ajax: {
                url: "<?= base_url('api/app_auto/barang_eceran_auto') ?>",
                dataType: 'json',
                quietMillis: 100,
                data: function (term, page) { // page is the one-based page number tracked by Select2
                    return {
                        q: term, //search term
                        page: page, // page number
                    };
                },
                results: function (data, page) {
                    var more = (page * 20) < data.total; // whether or not there are more results available
         
                    // notice we return the value of more so Select2 knows if more results can be loaded
                    return {results: data.data, more: more};
                }
            },
            formatResult: function(data){
                var markup = '<b>'+data.nama+'</b> <i>Rp.'+money_format(data.harga_jual)+'</i>';
                return markup;
            }, 
            formatSelection: function(data){
                return data.nama;
            }
        });
		
		function reset_data_group(){
		$('#jumlah').val('1');
		$('#barcode').val('').focus();
		}
        
        $('#tunai').keyup(function() {
            hitung_kembali();
        });
		
		$('#tombol_hitung_disc').hide();
		$('#potongan_all').hide();
		$('#kembalian_diskon').hide();
		$('#serah_disc_all').hide();
		$('#kembali_disc_all').hide();
		$('#harga_diskon_all').hide();
		$('#simpan_diskon').hide();
		$('#cara_bayar').change(function(){
            var tipe = $(this).val();
			$('#serah_all').val('');
			if(tipe === 'Tunai'){
                $('#serah_all').show();
				$('#kembali_all').show();
				$('#kembalian').show();
				$('#simpan2').show();
				$('#potongan_all').hide();
				$('#serah_disc_all').hide();
				$('#kembali_disc_all').hide();
				$('#tombol_hitung_disc').hide();
				$('#kembalian_diskon').hide();
				$('#harga_diskon_all').hide();
				$('#simpan_diskon').hide();
            }else{
                $('#serah_all').hide();
				$('#kembali_all').hide();
				$('#serah_disc_all').show();
				$('#kembali_disc_all').show();
				$('#kembalian').hide();
				$('#simpan2').hide();
				$('#potongan_all').show();
				$('#tombol_hitung_disc').show();
				$('#kembalian_diskon').show();
				$('#harga_diskon_all').show();
				$('#simpan_diskon').show();
            }
        });
		
		$('#jumlah').val('1');
        
        $('#barcode, #jumlah').keydown(function(e) {
            if (e.keyCode === 13) {
			var stop = false;
			if ($('#barcode').val() === '') {
				$('#barcode').focus();
				message_custom('info', 'Info Keranjang', 'Barang belum dipilih', '');
				stop = true;
				
			};
			
			if ($('#jumlah').val() === '0') {
				$('#jumlah').focus();
				message_custom('info', 'Info Keranjang', 'Jumlah tidak boleh Nol.', '');
				stop = true;
				
			};
			
			if (stop) {
				return false;
			};
			var jumlah = $('#jumlah').val();
			var barcode_barang = $('#barcode').val();
			var update = '';
				if($('#barcode').val() !== ''){
				update = 'id/'+ $('#barcode').val();
			}
			
			reset_data_group();
			
            $.ajax({
				type : 'POST',
				url: '<?= base_url("api/app/masuk_keranjang") ?>/'+update+'/jumlah/'+jumlah,
				data: $('#formbarcode').serialize(),
				cache: false,
				dataType : 'json',
				success: function(data) {
                    
					get_list_keranjang(1);
					sub_total_harga();
					cek_diskon(barcode_barang);
					
				},
				error: function(data){
					if($('#barcode').val() !== ''){
						message_edit_failed();
					}else{
						$('#barcode').focus();
						message_custom('info', 'Info Barang', 'Barang tidak ditemukan', '');
						get_list_keranjang(1);
						sub_total_harga();
					}
					
				}
			});
			}
        });
		
    });
	
	function reset_data(){
		$('.form-control, .select2-input').val('');
		$('.select2-chosen').html('');
       dc_validation_remove('.form-control');
       dc_validation_remove('.select2-input');
	}
	
	function convertToCurrency(obj){
    	if ($(obj).val() !== '') {
    		var conv = currencyToNumber($(obj).val());
    		$(obj).val(numberToCurrency(conv));
    	}else{
    		$(obj).val(0);
    	}
    }
	
	/*fokus tunai*/
	shortcut.add("Alt+z",function(){
		$('#modal-id').modal('show');
	reset_data();
	});
	shortcut.add("Alt+x",function(){
		$('#barcode').focus();
		$('#modal-id').modal('hide');
		$('#modal-cari').modal('hide');
		$('#modal-tutup').modal('hide');
		$('#modal-bantuan').modal('hide');
		$('#modal-kembalian').modal('hide');
		$('#modal-kembalian-diskon').modal('hide');
		$('#modal-cari-barang').modal('hide');
	});
	shortcut.add("Alt+t",function(){
		$('#modal-tutup').modal('show');
	});
	shortcut.add("Alt+c",function(){
		$('#modal-simpan').modal('show');
	});
	shortcut.add("Alt+v",function(){
		$('#modal-tampil').modal('show');
	});
	shortcut.add("Alt+m",function(){
		$('#modal-cari').modal('show');
	reset_data();
	});
	//shortcut.add("alt+e",function(){
	//$('#modal-cari-barang').modal('show');
	//reset_data();
	//$('#jumlah_barang').val('1');
	//});
	shortcut.add("Alt+n",function() {
		document.getElementById('serah').focus();
		document.getElementById('serah_diskon').focus();
	});
	shortcut.add("Alt+d",function() {
		document.getElementById('diskon').focus();
	});
	shortcut.add("Alt+b",function() {
		document.getElementById('barcode').focus();
	});
	shortcut.add("Alt+Enter",function() {
		document.getElementById('simpan2').click();
		document.getElementById('ambil_barang').click();
		document.getElementById('pilih_barang').click();
		document.getElementById('simpan_diskon').click();
		document.getElementById('save_sementara').click();
		document.getElementById('save_tampil').click();
	});
	
	function reset_data_ambil_barang(){
	$('#jumlah').val('1');
	$('.select2-input').val('');
	$('.select2-chosen').html('');
    dc_validation_remove('.select2-input');
	}
	
	function sub_total_harga() {
		$.ajax({
            type : 'GET',
            url: '<?= base_url("api/app/sub_total") ?>/page/',
            cache: false,
            dataType : 'json',
            success: function(data) {
				$('#total-penjualan').html('Rp. '+money_format(data.sub_total));
				$('#sub_total-penjualan').html('Rp. '+money_format(parseInt(data.sub_total_diskon - data.pot_disc)));
				$('#total_diskon-penjualan').html('Rp. '+money_format(parseInt(data.total_diskon)+parseInt(data.pot_disc)));
				$('#sub_total-bayar').html('Rp. '+money_format(parseInt(data.sub_total_diskon - data.pot_disc)));
				$('#sub_total-bayar2').html(parseInt(data.sub_total_diskon)-parseInt(data.pot_disc));
				hitung_kembali();
				hitung_diskon();
				hitung_kembali_diskon();
            },
            error: function(e){
                access_failed(e.status);
            }
        });
	}
	
	function cek_diskon(barcode_barang) {
		$.ajax({
            type : 'GET',
            url: '<?= base_url("api/app/cek_barcode") ?>/barcode/'+barcode_barang,
            cache: false,
            dataType : 'json',
            success: function(data) {
				if ((data.harga_diskon > '0')) {
                   message_promo('success', 'Info Promo', 'Potongan Harga <b><i>'+data.nama_barang+'</i></b></br> Sampai Tanggal '+datetime2date(data.batas_promo)+'', '');
				}
				if ((data.keterangan != '')) {
                   message_promo('success', 'Info Promo', 'Promo <b><i>'+data.nama_barang+'</i></b></br> '+data.keterangan+'</br> Berlaku Sampai Tanggal '+datetime2date(data.batas_promo)+'', '');
				}
            },
            error: function(e){
                access_failed(e.status);
            }
        });
	}
	
	function hitung_hja() {
            var margin_barang_rp = $('#margin_barang_rp').val();
            hitung_hpr();
        }

		function hitung_hpr() {
            var harga_supplier = parseFloat(currencyToNumber($('#sub_total-bayar2').val()));
			var margin_p   = parseFloat(currencyToNumber($('#margin_barang_rp_r').val()));
            var margin_barang_rp = harga_supplier + margin_p;
			$('#total').val(money_format(Math.ceil(margin_barang_rp)));
        }
	
	function hitung_kembali() {
		$('#kembalian').click(function() {
			total   = $('#sub_total-bayar2').html();
			serah   = currencyToNumber($('#serah').val());
			kembali = serah - total;
			$('#kembali').html('<h2 class="totalan">'+money_format(kembali)+'</h2>');
		});

    }
	
	function hitung_diskon() {
		$('#potongan').click(function() {
			total   = $('#sub_total-bayar2').html();
			diskon   = currencyToNumber($('#diskon').val());
			total_diskon = total - diskon;
			$('#total_diskon').html('<h2 class="totalan">Rp. '+money_format(total_diskon)+'</h2>');
		});

    }
	
	function hitung_kembali_diskon() {
		$('#kembalian_diskon').click(function() {
			total   = $('#sub_total-bayar2').html();
			diskon   = currencyToNumber($('#diskon').val());
			serah_diskon   = currencyToNumber($('#serah_diskon').val());
			kembali_diskon = serah_diskon - (total - diskon);
			$('#kembali_diskon').html('<h2 class="totalan">Rp. '+money_format(kembali_diskon)+'</h2>');
		});

    }

    function get_list_keranjang(p) {
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/app/keranjang") ?>/page/'+p,
            cache: false,
            data: 'pencarian='+$('#pencarian_group').val(),
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length == 0)) {
                    get_list_group_user(p-1);
                    return false;
                };
                 $('#pagination').html(pagination(data.jumlah, data.limit, data.page, 1));
                $('#group_summary').html(page_summary(data.jumlah, data.data.length, data.limit, data.page));
				
				$('#keranjang_data tbody').empty();
				
                var str = '';
                $.each(data.data,function(i, v){
                    var highlight = 'odd';
                    if ((i % 2) == 1) {
                        highlight = 'even';
                    };
					
					if ((v.harga === '0')) {
                        ket_harga = ''+money_format(v.harga_jual)+'';
						ket_diskon = ''+money_format(v.diskon)+'';
						ket_sub_total = ''+money_format(v.sub_total)+'';
					}else{
                        ket_harga = ''+money_format(v.harga)+'';
						ket_diskon = ''+money_format(v.diskon)+'';
						ket_sub_total = ''+money_format(v.sub_total_sembako)+'';
					}
					
					if ((v.satuan_manual === '0')) {
                        ket_jumlah = ''+v.jumlah+'';
					}else{
                        ket_jumlah = '-';
					}
					
					str = '<tr class="'+highlight+'">'+
                            '<td align="center">'+((i+1) + ((data.page - 1) * data.limit))+'</td>'+
                            '<td>'+v.nama_barang+'</td>'+
							'<td align="center">'+ket_jumlah+'</td>'+
							'<td align="right">'+ket_harga+'</td>'+
							'<td align="right">'+ket_diskon+'</td>'+
							'<td align="right">'+ket_sub_total+'</td>'+
                            '<td align="center" class="aksi">'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_produk(\''+v.barcode+'\', '+data.page+')"><i class="fa fa-trash-o"></i> Del</button>&nbsp;'+
								'<button type="button" class="btn btn-default btn-xs" onclick="diskon_produk(\''+v.barcode+'\', '+data.page+')"><i class="fa fa-tags"></i> Disc</button>'+
                            '</td>'+
                        '</tr>;'
					
                    $('#keranjang_data tbody').append(str);
					
                });
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }
	
	function ambil_barang(){
        var stop = false;
		if($('#barang').val() === ''){
            dc_validation('#barang', 'Barang harus dipilih!');
            stop = true; 
        }
		
		if($('#satuan_manual').val() === ''){
            dc_validation('#satuan_manual', 'Satuan manual harus diisi!');
            stop = true; 
        }
		
		if($('#harga').val() === ''){
            dc_validation('#harga', 'Harga barang harus diisi!');
            stop = true; 
        }

        if (stop) {
            return false;
        };
		var harga = $('#harga').val();
		var satuan_manual = $('#satuan_manual').val();
        var update = '';
			if($('#barang').val() !== ''){
			update = 'barcode_barang/'+ $('#barang').val();
		}

        
        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/app/ambil_barang") ?>/'+update+'/satuan_manual/'+satuan_manual+'/harga/'+harga,
            data: $('#formgroupbarang').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
					$('#modal-cari').modal('hide')
					
					get_list_keranjang(1);
					sub_total_harga();
				
            },
            error: function(e){
                if($('#barang').val() !== ''){
						message_edit_failed();
					}else{
						message_add_produk_failed();
						get_list_keranjang(1);
						sub_total_harga();
					}
            }
        });
    }
	
	function pilih_barang(){
        var stop = false;
		if($('#barang_eceran').val() === ''){
            dc_validation('#barang_eceran', 'Barang harus dipilih!');
            stop = true; 
        }
		
		if($('#jumlah_barang').val() === ''){
            dc_validation('#jumlah_barang', 'Jumlah barang harus diisi!');
            stop = true; 
        }

        if (stop) {
            return false;
        };
		var jumlah_barang = $('#jumlah_barang').val();
		var barcode_barang = $('#barang_eceran').val();
        var update = '';
			if($('#barang_eceran').val() !== ''){
			update = 'barcode_barang/'+ $('#barang_eceran').val();
		}

        
        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/app/pilih_barang") ?>/'+update+'/jumlah_barang/'+jumlah_barang,
            data: $('#formgroupbarangeceran').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
					$('#modal-cari-barang').modal('hide')
					cek_diskon(barcode_barang);
					get_list_keranjang(1);
					sub_total_harga();
				
            },
            error: function(e){
                if($('#barang_eceran').val() !== ''){
						message_edit_failed();
					}else{
						message_add_produk_failed();
						get_list_keranjang(1);
						sub_total_harga();
					}
            }
        });
    }
	
	function pilih_barang2(){
        var stop = false;
        if ($('#barang_eceran').val() === '') {
            $('#barcode').focus();
			message_custom('info', 'Info Keranjang', 'Barang belum dipilih', '');
            stop = true;
			
        };
		
		if (($('#jumlah').val() === '0' || $('#jumlah').val() === '')) {
			$('#jumlah').focus();
			message_custom('info', 'Info Keranjang', 'Jumlah tidak boleh Nol.', '');
			stop = true;
				
		};
		
        if (stop) {
            return false;
        };
		var jumlah = $('#jumlah').val();
		var barcode_barang = $('#barang_eceran').val();
        var update = '';
			if($('#barang_eceran').val() !== ''){
			update = 'barcode_barang/'+ $('#barang_eceran').val();
		}
		
		reset_data_ambil_barang();
        
        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/app/pilih_barang2") ?>/'+update+'/jumlah/'+jumlah,
            data: $('#formbarcode').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
					$('#barcode').focus();
					cek_diskon(barcode_barang);
					get_list_keranjang(1);
					sub_total_harga();
				
            },
            error: function(e){
                if($('#barang_eceran').val() !== ''){
						message_edit_failed();
					}else{
						message_add_produk_failed();
						get_list_keranjang(1);
						sub_total_harga();
					}
            }
        });
    }
	
	function refresh_keranjang(){
        window.location.reload('<?= base_url() ?>');
    }
	
	function batal_bayar(){
        window.location.reload('<?= base_url() ?>');
    }
	
	function save_penjualan(){
        var stop = false;
		if($('#serah').val() === ''){
            dc_validation('#serah', 'Uang yang diserahkan harus diisi!');
            stop = true; 
        }

        if (stop) {
            return false;
        };

        var update = '';
        if($('#id').val() !== ''){
            update = 'id/'+ $('#id').val();
        }

        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/app/simpan_penjualan") ?>/'+update,
            data: $('#formgroup').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#modal-id').modal('hide')
				
				total   = $('#sub_total-bayar2').html();
				serah   = currencyToNumber($('#serah').val());
				kembali = serah - total;
				$('#kembali').html('<h1 class="totalan">Kembalian : Rp '+money_format(kembali)+'</h1>');
				
				$('#modal-kembalian').modal('show')
                
                get_list_keranjang(1);
				sub_total_harga();
				var wWidth = $(window).width();
				var dWidth = wWidth * 0.3;
				var wHeight= $(window).height();
				var dHeight= wHeight * 1;
				var x = screen.width/2 - dWidth/2;
				var y = screen.height/2 - dHeight/2;
				window.open('<?php echo base_url();?>printing/cetak_struk', 'Penjualan Cetak', 'width='+dWidth+', height='+dHeight+', left='+x+',top='+y);
				
            },
            error: function(e){
                if($('#id').val() !== ''){
                    message_edit_failed();
                }else{
                    message_add_failed();
                }

                hide_ajax_indicator();
            }
        });
    }
	
	function save_penjualan_diskon(){
        var stop = false;
		if($('#diskon').val() === ''){
            dc_validation('#diskon', 'Potongan harus diisi!');
            stop = true; 
        }
		if($('#serah_diskon').val() === ''){
            dc_validation('#serah_diskon', 'Uang yang diserahkan harus diisi!');
            stop = true; 
        }

        if (stop) {
            return false;
        };

        var update = '';
        if($('#id').val() !== ''){
            update = 'id/'+ $('#id').val();
        }

        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/app/simpan_penjualan_diskon") ?>/'+update,
            data: $('#formgroup').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#modal-id').modal('hide')
				
				total   = $('#sub_total-bayar2').html();
				diskon   = currencyToNumber($('#diskon').val());
				serah_diskon   = currencyToNumber($('#serah_diskon').val());
				kembali_diskon = serah_diskon - (total - diskon);
				$('#kembali_diskon').html('<h2 class="totalan">Rp. '+money_format(kembali_diskon)+'</h2>');
				
				$('#modal-kembalian-diskon').modal('show')
                
                window.location.reload();
				sub_total_harga();
                var wWidth = $(window).width();
				var dWidth = wWidth * 0.3;
				var wHeight= $(window).height();
				var dHeight= wHeight * 1;
				var x = screen.width/2 - dWidth/2;
				var y = screen.height/2 - dHeight/2;
				window.open('<?php echo base_url();?>printing/cetak_struk_diskon', 'Penjualan Cetak', 'width='+dWidth+', height='+dHeight+', left='+x+',top='+y);
				
            },
            error: function(e){
                if($('#id').val() !== ''){
                    message_edit_failed();
                }else{
                    message_add_failed();
                }

                hide_ajax_indicator();
            }
        });
    }
	
	function save_tutup(){
        var stop = false;

        if (stop) {
            return false;
        };

        //show_ajax_indicator();
        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/app/tutup_kasir") ?>',
            data: $('#formtutup').serialize(),
            dataType : 'json',
            success: function(data) {
                
				if (data.status === true) {
                    $('#modal-tutup').modal('hide');
                    get_list_keranjang(1); 
                    message_tutup_kasir();
					//hide_ajax_indicator();
                }
				
            },
            error: function(e){
                if($('#id_komputer').val() !== ''){
                    $('#modal-tutup').modal('hide');
					message_tutup_kasir();
					get_list_keranjang(1); 
                }else{
                    var wWidth = $(window).width();
					var dWidth = wWidth * 0.3;
					var wHeight= $(window).height();
					var dHeight= wHeight * 1;
					var x = screen.width/2 - dWidth/2;
					var y = screen.height/2 - dHeight/2;
					window.open('<?php echo base_url();?>printing/tutup_kasir', 'Tutup Kasir', 'width='+dWidth+', height='+dHeight+', left='+x+',top='+y);
					$('#modal-tutup').modal('hide');
					//message_tutup_kasir();
					window.location.reload();
                }

                //hide_ajax_indicator();
            }
        });
    }
	
	function diskon_produk(id, p){
        dc_validation_remove('.form-control');
        $('#page_now').val(p);
        $('#modal_title').html('Diskon');
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/app/diskon") ?>/id/'+id,
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#barcode_diskon').val(data.data.barcode_barang);
                $('#diskon_modal').modal('show');
                
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }
	
	function save_diskon(){
        var stop = false;
        if ($('#diskon_barang').val() === '') {
            dc_validation('#diskon_barang', 'Diskon harus diisi!');
            stop = true;   
        };

        if (stop) {
            return false;
        };

        var update = '';
        if($('#barcode_diskon').val() !== ''){
            update = 'id/'+ $('#barcode_diskon').val();
        }

        
        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/app/diskon") ?>/'+update,
            data: $('#formadddiskon').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#diskon_modal').modal('hide')
                get_list_keranjang(1);
				sub_total_harga();
            },
            error: function(e){
                $('#diskon_modal').modal('hide')
				if($('#barcode_diskon').val() !== ''){
                    get_list_keranjang(1);
					sub_total_harga();
                }else{
                    get_list_keranjang(1);
					sub_total_harga();
                }

            }
        });

    }
	
	function save_sementara(){
        var stop = false;

        if (stop) {
            return false;
        };

        show_ajax_indicator();
        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/app/simpan_sementara") ?>',
            data: $('#formsementara').serialize(),
            dataType : 'json',
            success: function(data) {
                
				if (data.status === true) {
                    $('#modal-simpan').modal('hide');
                    get_list_keranjang(1); 
                    message_custom('info', 'Info Penyimpanan', 'Transaksi Tersimpan', '');
					hide_ajax_indicator();
                }

            },
            error: function(e){
                if($('#id_komputer').val() !== ''){
					$('#modal-simpan').modal('hide');
					message_custom('info', 'Info Penyimpanan', 'Transaksi Tersimpan', '');
					get_list_keranjang(1); 
                }else{
                    /*var wWidth = $(window).width();
					var dWidth = wWidth * 0.3;
					var wHeight= $(window).height();
					var dHeight= wHeight * 1;
					var x = screen.width/2 - dWidth/2;
					var y = screen.height/2 - dHeight/2;
					window.open('<?php echo base_url();?>printing/tutup_kasir', 'Tutup Kasir', 'width='+dWidth+', height='+dHeight+', left='+x+',top='+y);
					*/
					$('#modal-simpan').modal('hide');
					message_custom('info', 'Info Penyimpanan', 'Transaksi Tersimpan', '');
					window.location.reload();
                }

                hide_ajax_indicator();
            }
        });
    }
	
	function save_tampil(){
        var stop = false;

        if (stop) {
            return false;
        };

        show_ajax_indicator();
        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/app/tampil_pending") ?>',
            data: $('#formtampil').serialize(),
            dataType : 'json',
            success: function(data) {
                
				if (data.status === true) {
                    $('#modal-tampil').modal('hide');
                    get_list_keranjang(1); 
                    message_custom('info', 'Info Penyimpanan', 'Menampilkan Transaksi Pending', '');
					hide_ajax_indicator();
                }

            },
            error: function(e){
                if($('#id_komputer').val() !== ''){
					$('#modal-tampil').modal('hide');
					message_tampil_pending();
					get_list_keranjang(1); 
                }else{
                    /*var wWidth = $(window).width();
					var dWidth = wWidth * 0.3;
					var wHeight= $(window).height();
					var dHeight= wHeight * 1;
					var x = screen.width/2 - dWidth/2;
					var y = screen.height/2 - dHeight/2;
					window.open('<?php echo base_url();?>printing/tutup_kasir', 'Tutup Kasir', 'width='+dWidth+', height='+dHeight+', left='+x+',top='+y);
					*/
					$('#modal-tampil').modal('hide');
					message_custom('info', 'Info Penyimpanan', 'Menampilkan Transaksi Pending', '');
					window.location.reload();
                }

                hide_ajax_indicator();
            }
        });
    }
	
	function delete_produk(id, p){
        $.ajax({
               type : 'DELETE',
               url: '<?= base_url("api/app/produk_keranjang") ?>/id/'+id,
               cache: false,
               dataType : 'json',
               success: function(data) {
					$('#barcode').focus();
					get_list_keranjang(p);
					sub_total_harga();
               },
               error: function(e){
                    message_delete_failed();
               }
           });
    }
    
</script>

<div class="row mrg20B">

    <div class="col-md-4">

         <div class="content-box">
            <h3 class="content-box-header primary-bg">
                <div class="glyph-icon icon-separator">
                    <i class="glyph-icon icon-money"></i>
                </div>
                <span>Total Belanja</span>
            </h3>
			<div class="tile-footer mrg5A">
                <i><b>Total.</b></i>
				<div id="total-penjualan" class="tile-content">
                    
                </div>
            </div>
			<div class="tile-footer mrg5A">
                <i><b>Disc.</b></i>
                <div id="total_diskon-penjualan" class="tile-content">
                    
                </div>
            </div>
			<div class="tile-footer mrg5A primary-bg">
                <i><b>Sub Total.</b></i>
                <div id="sub_total-penjualan" class="tile-content">
                    
                </div>
            </div>
        </div>
		
		
		<div class="content-box box-toggle button-toggle">
            <h3 class="content-box-header primary-bg">
                <div class="glyph-icon icon-separator">
                    <i class="glyph-icon icon-laptop"></i>
                </div>
                <span>Shortcut</span>
            </h3>
            <div class="content-box-wrapper" align="center">
				<div class="row">
					<div class="col-lg-6">
						<div id="slider">
							<ul>
								<li><div style="width:200px;background:url(<?= base_url() ?>assets/slide/slide_1.jpg) no-repeat;background-size:cover;width:190px;"> &nbsp;</div></li>
								<li><div style="width:200px;background:url(<?= base_url() ?>assets/slide/slide_2.jpg) no-repeat;background-size:cover;width:190px;"> &nbsp;</div></li>
								<li><div style="width:200px;background:url(<?= base_url() ?>assets/slide/slide_3.jpg) no-repeat;background-size:cover;width:190px;"> &nbsp;</div></li>
							</ul>
						</div>
					</div>
					<div class="col-lg-6">
						<table class="table table-striped table-hover">
						<tbody>
							<tr>
								<td width="40%"><strong>Alt + Z</strong></td>
								<td>Bayar Transaksi</td>
							</tr>          
							<tr>
								<td><strong>Alt + X</strong></td>
								<td>Tutup/Batal</td>
							</tr>
							<tr>
								<td><strong>Alt + Enter</strong></td>
								<td>Simpan Transaksi</td>
							</tr>
							<tr>
								<td><strong>Alt + M</strong></td>
								<td>Barang Manual</td>
							</tr>
							<tr>
								<td><strong>Alt + C</strong></td>
								<td>Simpan Pending</td>
							</tr>          
							<tr>
								<td><strong>Alt + V</strong></td>
								<td>Tampilkan Pending</td>
							</tr>
							<tr>
								<td><strong>Alt + B</strong></td>
								<td>Focus Barcode</td>
							</tr>
							<tr>
								<td><strong>Alt + T</strong></td>
								<td>Tutup Kasir</td>
							</tr>
						</tbody>
						</table>
					</div>
				</div>
            </div>
        </div>

    </div>

<div class="col-md-8">

        <div class="content-box">
            <h3 class="content-box-header primary-bg">
                <div class="glyph-icon icon-separator">
                    <i class="glyph-icon icon-shopping-cart"></i>
                </div>
                <span>Keranjang Belanja</span>
            </h3>
            <div class="button-pane button-pane-top">
			<div class="form-row pad0B">
				
				<div class="form-input col-md-12">
                    <div class="row">
                        <?= form_open('','id=formbarcode role=form class=form-horizontal') ?>
						<div class="col-md-3">
                            <input type="text" placeholder="Scan Barcode Barang" autofocus="autofocus" class="form-control" name="barcode" id="barcode">
                        </div>
						<div class="col-md-1">
                            <input type="text" placeholder="Qty" name="jumlah" class="form-control1" id="jumlah" onkeyup="convertToCurrency(this)" style="width: 45px;" />
                        </div>
						<div class="col-md-3">
                            <input type="text" name="id_barang" class="select2-input" id="barang_eceran" placeholder="Nama Barang">
                        </div>
						<?= form_close() ?>
						<button type="button" class="btn btn-primary" id="pilih_barang2" onclick="pilih_barang2()"><i class="glyph-icon icon-shopping-cart"></i> Pilih Barang</button>
                    </div>
                </div>
				
            </div>
            </div>
            <div class="content-box-wrapper">
                <div class="scrollable-large">
					<table class="table table-condensed" id="keranjang_data">
						<thead>
							<tr>
								<th width="5%">No.</th>
								<th width="38%">Nama Barang</th>
								<th width="5%">Qty</th>
								<th width="10%">Harga</th>
								<th width="10%">Disc</th>
								<th width="10%">Sub Total</th>
								<th width="10%">#</th>
							</tr>
						</thead>
						<tbody>
		
						</tbody>
					</table>
                </div>
            </div>
        </div>

    </div>
	
</div>

<div id="modal-id" class="modal fade">
  <div class="modal-dialog colored-header info"  style="width: 45%; height: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modal_title">Bayar</h4>
      </div>
      <div class="modal-body">
	  <?= form_open('','id=formgroup role=form class=form-horizontal') ?>
        <input type="hidden" name="id" id="id" />
		<div class="form-group">
            <label class="col-lg-3 control-label">Cara Bayar</label>
                <div class="col-lg-6">
                    <?= form_dropdown('cara_bayar', $cara_bayar, array(), 'class="form-control" id=cara_bayar') ?>
                </div>
        </div>
		<div class="form-group">
            <label class="col-lg-3 control-label">Total Belanja</label>
                <div class="col-lg-6">
                    <div style="font-size: 30px;"><span id="sub_total-bayar" onblur="FormNum(this)" onkeyup="hitung_hja();"></span></div>
                    <input type="hidden" name="sub_total-bayar2" id="sub_total-bayar2">
                </div>
        </div>
		<div id="potongan_all" class="form-group">
            <label for="nama" class="col-lg-3 control-label">Potongan</label>
                 <div class="col-lg-6 input-group">
                    <input type="text" autofocus="autofocus" name="diskon" placeholder="[Alt + d]" onkeyup="convertToCurrency(this)" class="form-control" id="diskon" onblur="FormNum(this)">
                 </div>
        </div>
		<div id="tombol_hitung_disc" class="form-group">
            <label for="nama" class="col-lg-3 control-label"></label>
			<div class="col-lg-6 input-group"><button type="button" id="potongan" class="btn btn-success"><i class="glyph-icon icon-keyboard-o"></i> Hitung Disc</button></div>
        </div>
		
		<div id="harga_diskon_all" class="form-group">
            <label class="col-lg-3 control-label">Setelah Diskon</label>
                <div class="col-lg-6">
                    <div style="font-size: 30px;"><span id="total_diskon"></span></div>
                    <input type="hidden" name="potongan" id="total_diskon">
                </div>
        </div>
		<div id="serah_all" class="form-group">
            <label for="nama" class="col-lg-3 control-label">Uang Diserahkan</label>
                <div class="col-lg-6 input-group">
                    <input type="text" autofocus="autofocus" name="serah" placeholder="[Alt + N]" onkeyup="convertToCurrency(this)" class="form-control" id="serah" onblur="FormNum(this)">
                 </div>
        </div>
		<!-- /.<div id="kembali_all" class="form-group">
            <label for="nama" class="col-lg-3 control-label">Kembalian</label>
                <div class="col-lg-6">
                    <div style="font-size: 30px;"><span id="kembali"></span></div>
                    <input type="hidden" name="kembalian" id="kembali">
                </div>
        </div>-->
		<div id="serah_disc_all" class="form-group">
            <label for="nama" class="col-lg-3 control-label">Uang Diserahkan</label>
                <div class="col-lg-6 input-group">
                    <input type="text" autofocus="autofocus" name="serah_diskon" placeholder="[Alt + N]" onkeyup="convertToCurrency(this)" class="form-control validate_input" id="serah_diskon" onblur="FormNum(this)">
                 </div>
        </div>
		<!-- /.<div id="kembali_disc_all" class="form-group">
            <label for="nama" class="col-lg-3 control-label">Kembalian</label>
                <div class="col-lg-6">
                    <div style="font-size: 30px;"><span id="kembali_diskon"></span></div>
                    <input type="hidden" name="kembalian_diskon" id="kembali_diskon">
                </div>
        </div>-->
        
        <?= form_close() ?>
      </div>
      <div class="modal-footer">
		<button type="button" class="btn btn-danger" onclick="batal_bayar()"><i class="fa fa-refresh"></i> Tutup</button>
		<!-- /.<button type="button" id="kembalian_diskon" class="btn btn-danger"><i class="glyph-icon icon-reply"></i> Kembalian</button>-->
		<button type="button" id="simpan_diskon" class="btn btn-primary" onclick="save_penjualan_diskon()"><i class="glyph-icon icon-save"></i> Simpan</button>
		<!-- /.<button type="button" id="kembalian" class="btn btn-danger"><i class="glyph-icon icon-reply"></i> Kembalian</button>-->
		<button type="button" id="simpan2" class="btn btn-primary" onclick="save_penjualan()"><i class="glyph-icon icon-save"></i> Simpan</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="modal-cari" class="modal fade">
  <div class="modal-dialog colored-header info"  style="width: 45%; height: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modal_title">Input Manual</h4>
      </div>
      <div class="modal-body">
	  <?= form_open('','id=formgroupbarang role=form class=form-horizontal') ?>
        <input type="hidden" name="id_komputer" id="id_komputer" />
		<div class="form-group">
            <label for="nama" class="col-lg-3 control-label">Nama Barang</label>
                <div class="col-lg-6 input-group">
                    <input type="text" name="id_barang" class="select2-input" id="barang" placeholder="Nama Barang">
                 </div>
        </div>
		<div class="form-group">
            <label for="nama" class="col-lg-3 control-label">Satuan Manual</label>
                <div class="col-lg-2 input-group">
                  <input type="text" autofocus="autofocus" name="satuan_manual" class="form-control" id="satuan_manual">
                </div>
                <div class="col-lg-6 input-group">
                 contoh : 2 pcs, 250gr, 500gr
                </div>
        </div>
		<div class="form-group">
            <label for="nama" class="col-lg-3 control-label">Harga</label>
                <div class="col-lg-6 input-group">
                    <input type="text" autofocus="autofocus" name="harga" onkeyup="convertToCurrency(this)" class="form-control" id="harga">
                 </div>
        </div>
		
        <?= form_close() ?>
      </div>
      <div class="modal-footer">
		<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-refresh"></i> Tutup</button>
		<button type="button" class="btn btn-primary" id="ambil_barang" onclick="ambil_barang()"><i class="glyph-icon icon-save"></i> Ambil</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="modal-cari-barang" class="modal fade">
  <div class="modal-dialog colored-header info"  style="width: 45%; height: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modal_title">Pencarian Barang</h4>
      </div>
      <div class="modal-body">
	  <?= form_open('','id=formgroupbarangeceran role=form class=form-horizontal') ?>
        <input type="hidden" name="id_komputer" id="id_komputer" />
		<div class="form-group">
            <label for="nama" class="col-lg-3 control-label">Nama Barang</label>
                <div class="col-lg-6 input-group">
                    <input type="text" name="id_barang" class="select2-input" id="barang_eceran" placeholder="Nama Barang">
                 </div>
        </div>
		<div class="form-group">
            <label for="nama" class="col-lg-3 control-label">Qty</label>
                <div class="col-lg-2 input-group">
                    <input type="text" autofocus="autofocus" name="jumlah_barang1" class="form-control" id="jumlah_barang1">
                 </div>
        </div>
		
        <?= form_close() ?>
      </div>
      <div class="modal-footer">
		<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-refresh"></i> Tutup</button>
		<button type="button" class="btn btn-primary" id="pilih_barang" onclick="pilih_barang()"><i class="glyph-icon icon-save"></i> Ambil</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="modal-kembalian" class="modal fade">
  <div class="modal-dialog colored-header info"  style="width: 45%; height: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modal_title">Kembalian</h4>
      </div>
      <div class="modal-body">
                <div class="col-lg-10">
                    <span id="kembali"></span>
                </div>
      </div>
      <div class="modal-footer">
		<button type="button" class="btn btn-default" onclick="refresh_keranjang()"><i class="fa fa-refresh"></i> Tutup</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="modal-kembalian-diskon" class="modal fade">
  <div class="modal-dialog colored-header info"  style="width: 45%; height: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modal_title">Kembalian</h4>
      </div>
      <div class="modal-body">
                <div class="col-lg-10">
                    <span id="kembali_diskon"></span>
                </div>
      </div>
      <div class="modal-footer">
		<button type="button" class="btn btn-default" onclick="refresh_keranjang()"><i class="fa fa-refresh"></i> Tutup</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="diskon_modal" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="modal_title">Diskon Produk</h4>
      </div>
      <div class="modal-body">
        <?= form_open('','id=formadddiskon role=form class=form-horizontal') ?>
        <input name="barcode_diskon" type="hidden" id="barcode_diskon" />
        <div class="form-group">
            <label for="supplier" class="col-lg-3 control-label">Harga Diskon</label>
            <div class="col-lg-6">
              <input type="text" autofocus="autofocus" name="diskon_barang" class="form-control validate_input" id="diskon_barang" onkeyup="convertToCurrency(this)">
            </div>
        </div>
        <?= form_close() ?>
      </div>
      <div class="modal-footer">

        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-refresh"></i> Batal</button>
        <button type="button" class="btn btn-primary" onclick="save_diskon()"><i class="fa fa-save"></i> Simpan</button>

      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="modal-tutup" class="modal fade">
  <div class="modal-dialog colored-header info"  style="width: 45%; height: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="modal_title">Tutup Kasir</h4>
      </div>
      <div class="modal-body">
	  <?= form_open('','id=formtutup role=form class=form-horizontal') ?>
        <input type="hidden" name="id_komputer" id="id_komputer" />
		<div class="form-group">
            <label for="nama" class="col-lg-3 control-label">Uang Disetor</label>
                <div class="col-lg-6 input-group">
                    <input type="text" autofocus="autofocus" name="setor" class="form-control validate_input" id="setor" onkeyup="convertToCurrency(this)">
                 </div>
        </div>
		
        <?= form_close() ?>
      </div>
      <div class="modal-footer">
	  
		<button type="button" class="btn btn-primary" onclick="save_tutup()"><i class="glyph-icon icon-save"></i> Simpan</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="modal-simpan" class="modal fade">
  <div class="modal-dialog colored-header info"  style="width: 45%; height: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="modal_title">Simpan Penjualan</h4>
      </div>
      <div class="modal-body">
	  <?= form_open('','id=formsementara role=form class=form-horizontal') ?>
        <input type="hidden" name="id_komputer" id="id_komputer" />
		<div class="form-group">
            <label for="nama" class="col-lg-5 control-label">Penjualan Akan Disimpan ?</label>
        </div>
		
        <?= form_close() ?>
      </div>
      <div class="modal-footer">
		<button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-refresh"></i> Batal</button>
		<button type="button" class="btn btn-primary" id="save_sementara" onclick="save_sementara()"><i class="glyph-icon icon-save"></i> Simpan</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="modal-tampil" class="modal fade">
  <div class="modal-dialog colored-header info"  style="width: 45%; height: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="modal_title">Tampil Penjualan</h4>
      </div>
      <div class="modal-body">
	  <?= form_open('','id=formstampil role=form class=form-horizontal') ?>
        <input type="hidden" name="id_komputer" id="id_komputer" />
		<div class="form-group">
            <label for="nama" class="col-lg-5 control-label">Penjualan Akan Ditampilkan ?</label>
        </div>
		
        <?= form_close() ?>
      </div>
      <div class="modal-footer">
		<button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-refresh"></i> Batal</button>
		<button type="button" class="btn btn-primary" id="save_tampil" onclick="save_tampil()"><i class="glyph-icon icon-save"></i> Simpan</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script>

        var elem = document.getElementById("myBar");
        var width = 1;

        var id = setInterval(frame, 40);

        function frame() {
            if (width >= 100) {
                // clearInterval(id);
                width = 1;
            } else {
                width++;
                //elem.style.width = width + '%';
            }
        }

        $('.image_sekolah').html('<div class="col-md-3 gambar-banner" style="height:410px;background:url(resources/images/semua_jenjang.jpg) no-repeat;background-size:cover;width:292px"> &nbsp;</div>');

        jQuery(document).ready(function ($) {

            var autoPlayImage = null;
            autoPlayImage = setInterval(function () {
                        moveRight();
                    }, 4000);

            var slideCount = $('#slider ul li').length;
            var slideWidth = $('#slider ul li').width();
            var slideHeight = $('#slider ul li').height();
            var sliderUlWidth = slideCount * slideWidth;

            $('#slider').css({ width: slideWidth, height: slideHeight });

            $('#slider ul').css({ width: sliderUlWidth, marginLeft: - slideWidth });

            $('#slider ul li:last-child').prependTo('#slider ul');

            function moveLeft() {
                $('#slider ul').animate({
                    left: + slideWidth
                }, 200, function () {
                    $('#slider ul li:last-child').prependTo('#slider ul');
                    $('#slider ul').css('left', '');
                });
            };

            function moveRight() {
                $('#slider ul').animate({
                    left: - slideWidth
                }, 200, function () {
                    $('#slider ul li:first-child').appendTo('#slider ul');
                    $('#slider ul').css('left', '');
                });
            };

            $('a.control_prev').click(function () {
                moveLeft();
            });

            $('a.control_next').click(function () {
                moveRight();
            });

        });
    </script>
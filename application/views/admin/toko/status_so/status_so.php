<script src="<?= base_url('assets/js/wizard/bwizard.js') ?>"></script>
<script type="text/javascript">
    $(function(){
        $.cookie('secret_pass','1234');
		get_list_status_so(1); 
        

        $('#bt_reset').click(function(){
            reset_data();
            get_list_status_so(1);
        });
		
    });

  
    function reset_data(){
       $('#id_rombel_ekskul, .form-control, #pencarian').val('');
       dc_validation_remove('.form-control');
    }
	
	
	function aktivasi(id, value) {
            var messaging = 'Anda yakin akan membuka SO ini ?';
            if (value === 'off') {
                messaging = 'Anda yakin akan menutup SO ini ?';
            }
            bootbox.dialog({
              message: messaging,
              title: "Konfirmasi SO Barang",
              buttons: {
                batal: {
                  label: '<i class="fa fa-refresh"></i> Batal',
                  className: "btn-default",
                  callback: function() {

                  }
                },
                ya: {
                  label: '<i class="fa fa-check-circle"></i>  Ya',
                  className: "btn-primary",
                  callback: function() {
                    var pass = $.cookie('secret_pass');
                    bootbox.dialog({
                      message: "<b>Masukkan Password:</b> <input type='password' class='form-control' name='password' id='passworddelete' />",
                      title: "Validasi SO Barang",
                      buttons: {
                        batal: {
                          label: '<i class="fa fa-refresh"></i> Batal',
                          className: "btn-default",
                          callback: function() {

                          }
                        },
                        konfirmasi: {
                          label: '<i class="fa fa-unlock"></i>  Validasi',
                          className: "btn-primary",
                          callback: function() {
                                var input_pass = $('#passworddelete').val();
                                if (input_pass === '') {
                                    dc_validation('#passworddelete','Password tidak boleh kosong !'); return false;
                                }
                                if (pass !== input_pass) {
                                    dc_validation('#passworddelete','Password yang anda masukkan salah !'); return false;
                                }
                                $.ajax({
                                    type : 'GET',
                                    url: '<?= base_url("api/toko/aktivating") ?>/id/'+id+'/status/'+value,
                                    cache: false,
                                    dataType : 'json',
                                    success: function(data) {
                                        get_list_status_so(1);
                                        message_edit_success();
                                    },
                                    error: function(e){
                                         dinamic_alert('Perubahan status tidak dapat dilakukan, terjadi error komunikasi dengan komputer server');
                                    }
                                });
                            }
                        }
                        }
                    });
                  }
                }
               }
            });
        }

    function get_list_status_so(p) {
        show_ajax_indicator_update();
		$.ajax({
            type : 'GET',
            url: '<?= base_url("api/toko/status_so_list") ?>/page/'+p,
            data: 'pencarian='+$('#pencarian').val(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length === 0)) {
                    get_list_status_so(p-1);
                    return false;
                };
                
                $('#pagination').html(pagination(data.jumlah, data.limit, data.page, 1));
                $('#siswa_eskul_summary').html(page_summary(data.jumlah, data.data.length, data.limit, data.page));

                $('#table_so tbody').empty();          
                var str = '';
                $.each(data.data,function(i, v){
                    var highlight = 'odd';
                    if ((i % 2) === 1) {
                        highlight = 'even';
                    };
					
					if (v.status_so === 'Tutup') {
						tombol = '<button type="button" class="btn btn-default btn-xs" onclick="aktivasi('+v.id+',\'on\')"><i class="fa fa-check-square-o"></i> Buka</button>';
					} else {
						tombol = '<button type="button" class="btn btn-default btn-xs" onclick="aktivasi('+v.id+',\'off\')"><i class="fa fa-ban"></i> Tutup</button>';
					}

                    str = '<tr class="'+highlight+'">'+
                            '<td align="center">'+((i+1) + ((data.page - 1) * data.limit))+'</td>'+
                            '<td>SO Barang Sedang di '+v.status_so+'</td>'+
							'<td align="center" class="aksi">'+
                                ''+tombol+''+
							'</td>'+
                        '</tr>';
                    $('#table_so tbody').append(str);
                });
				hide_ajax_indicator_update();
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }
	
</script>

<input type="hidden" name="page_now" id="page_now"/>
<div class="xs tabls">
<div class="bs-example4" data-example-id="contextual-table">
<div class="form-toolbar">
    <div class="toolbar-left">
        <?= form_button('reset', '<i class="fa fa-refresh"></i> Reload Data' ,'id=bt_reset class="btn"')?></li>
    </div>

    <div class="toolbar-right">
       <div class="custom-search">
        <input type="text" class="search-query-white" onkeyup="get_list_status_so(1)" id="pencarian" placeholder="Pencarian ...">
        <button> <span class="fa fa-search" aria-hidden="true"></span></button>
      </div>
    </div>
</div>  
<table class="table table-bordered table-stripped table-hover" id="table_so">
    <thead>
        <tr>
            <th align="center" width="5%">No.</th>
            <th width="80%" class="left">Status SO</th>
			<th width="10%" class="center">#</th>
        </tr>
            
    </thead>

    <tbody ></tbody>
</table>

</div></div>
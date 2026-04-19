<script type="text/javascript">

    $(function(){
        get_list_diskon(1); 

        $('#bt_tambah').click(function(){
            $('#supplier_modal').modal('show');
            $('#modal_title').html('Tambah Diskon');
            reset_data();
        });      

        $('#bt_reset').click(function(){
            reset_data();
            get_list_diskon(1);
        });

        $('.form-control').keyup(function(){
            if($(this).val() !== ''){
                dc_validation_remove(this);
            }
            
        });
		
		$("#tanggal_diskon").datepicker({
            format: 'dd/mm/yyyy'
        }).on('changeDate', function(){
            $(this).datepicker('hide');
        });
		
		$('#barang_auto').select2({
            ajax: {
                url: "<?= base_url('api/masterdata_auto/barang_diskon_auto') ?>",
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
                var markup = '<b>'+data.nama+'</b> <i>( Rp.'+money_format(data.harga_jual)+' )</i>';
                return markup;
            }, 
            formatSelection: function(data){
                return data.nama;
            }
        });
		
    });

  
    function reset_data(){
       $('#id, .form-control, #pencarian').val('');
       dc_validation_remove('.form-control');
    }
	
	function convertToCurrency(obj){
    	if ($(obj).val() !== '') {
    		var conv = currencyToNumber($(obj).val());
    		$(obj).val(numberToCurrency(conv));
    	}else{
    		$(obj).val(0);
    	}
    }

    function save_data(){
        var stop = false;
        
        if ($('#diskon').val() === '') {
            dc_validation('#diskon', 'Diskon harus diisi!'); 
            stop = true;
        };
		
		if ($('#tanggal_diskon').val() === '') {
            dc_validation('#tanggal_diskon', 'Tanggal harus diisi!'); 
            stop = true;
        };


        if (stop) {
            return false;
        };

        var update = '';
        if($('#id').val() !== ''){
            update = 'id/'+ $('#id').val();
        }

        show_ajax_indicator();
        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/masterdata/diskon") ?>/'+update,
            data: $('#formadd').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#supplier_modal').modal('hide')
                
                if($('#id').val() !== ''){
                    message_edit_success();
                    get_list_diskon($('#page_now').val());
                }else{
                    message_add_success();
                    get_list_diskon(data.id);
                }

                hide_ajax_indicator();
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

    function get_list_diskon(p) {
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/diskon_list") ?>/page/'+p,
            data: 'pencarian='+$('#pencarian').val(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length === 0)) {
                    get_list_diskon(p-1);
                    return false;
                };
                
                $('#pagination').html(pagination(data.jumlah, data.limit, data.page, 1));
                $('.page_summary').html(page_summary(data.jumlah, data.data.length, data.limit, data.page));

                $('#table_data tbody').empty();          
                var str = '';
                $.each(data.data,function(i, v){
                    var highlight = 'odd';
                    if ((i % 2) === 1) {
                        highlight = 'even';
                    };

                    str = '<tr class="'+highlight+'">'+
                            '<td align="center">'+((i+1) + ((data.page - 1) * data.limit))+'</td>'+
                            '<td>'+v.nama+'</td>'+
                            '<td align="right">'+money_format(v.harga_jual)+'</td>'+
                            '<td align="right">'+money_format(v.harga_diskon)+'</td>'+
                            '<td align="right">'+money_format(v.harga_setelah_diskon)+'</td>'+
							'<td align="center">'+datetime2date(v.batas_diskon)+'</td>'+
							'<td>'+v.keterangan+'</td>'+
							'<td align="center" class="aksi">'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_diskon('+v.id+', '+data.page+')"><i class="fa fa-trash-o"></i> Hapus</button>'+
                            '</td>'+
                        '</tr>';
                    $('#table_data tbody').append(str);
                });                
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }

    function delete_diskon(id, p){
        bootbox.dialog({
          message: "Anda yakin akan menghapus diskon ini?",
          title: "Hapus Diskon",
          buttons: {
            batal: {
              label: '<i class="fa fa-refresh"></i> Batal',
              className: "btn-default",
              callback: function() {
                
              }
            },
            hapus: {
              label: '<i class="fa fa-trash-o"></i>  Hapus',
              className: "btn-primary",
              callback: function() {
                $.ajax({
                    type : 'DELETE',
                    url: '<?= base_url("api/masterdata/diskon") ?>/id/'+id,
                    cache: false,
                    dataType : 'json',
                    success: function(data) {
                        get_list_diskon(p);
                        message_delete_success();
                    },
                    error: function(e){
                         message_delete_failed();
                    }
                });
              }
            }
          }
        });
    }


    function paging(p){
        get_list_diskon(p);
    }
</script>

<input type="hidden" name="page_now" id="page_now"/>
<div class="form-toolbar">
    <div class="toolbar-left">
        <?= form_button('tambah', '<i class="fa fa-plus"></i> Tambah Diskon' ,'id=bt_tambah class="btn btn-primary"')?></li>
        <?= form_button('reset', '<i class="fa fa-refresh"></i> Reload Data' ,'id=bt_reset class="btn btn-success"')?></li>
    </div>

    <div class="toolbar-right">
       <div class="custom-search">
        <input type="text" class="search-query-white" onkeyup="get_list_diskon(1)" id="pencarian" placeholder="Pencarian ...">
        <button> <span class="fa fa-search" aria-hidden="true"></span></button>
      </div>
    </div>
</div>  
<table class="table table-bordered table-stripped table-hover" id="table_data">
    <thead>
        <tr>
            <th align="center" width="5%">No.</th>
            <th width="20%" class="left">Nama</th>
            <th width="15%" class="right">Harga Normal</th>
            <th width="15%" class="right">Diskon</th>
            <th width="15%" class="right">Setelah Diskon</th>
			<th width="10%" class="center">Batas Diskon</th>
			<th width="25%" class="left">Keterangan</th>
            <th align="center" width="5%"></th>
        </tr>
            
    </thead>

    <tbody ></tbody>
</table>

<div class="page_summary"></div>
       
<div id="pagination"></div>

<div id="supplier_modal" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="modal_title">Tambah Diskon</h4>
      </div>
      <div class="modal-body">
        <?= form_open('','id=formadd role=form class=form-horizontal') ?>
        <input name="id" type="hidden" id="id"/>
        <div class="form-group">
            <label for="barang" class="col-lg-2 control-label">Barang:</label>
            <div class="col-lg-6">
                <input type="text" name="barang" class="select2-input" id="barang_auto" placeholder="">
            </div>
        </div>
        <div class="form-group">
            <label for="email" class="col-lg-2 control-label">Diskon</label>
            <div class="col-lg-6">
				<input type="text" autofocus="autofocus" name="diskon" class="form-control validate_input" id="diskon" placeholder="Harga Diskon" onkeyup="convertToCurrency(this)">
            </div>
        </div>
		<div class="form-group">
            <label for="email" class="col-lg-2 control-label">Batas Diskon</label>
            <div class="col-lg-6">
				<input type="text" name="tanggal_diskon" class="form-control validate_input" id="tanggal_diskon" placeholder="Tanggal Diskon">
            </div>
        </div>
		<div class="form-group">
            <label for="email" class="col-lg-2 control-label">Keterangan</label>
            <div class="col-lg-6">
				<textarea  name="keterangan" class="form-control validate_input" id="keterangan" placeholder="Keterangan Promo/Diskon" style="width: 300px;"></textarea>
            </div>
        </div>
        
        <?= form_close() ?>
      </div>
      <div class="modal-footer">

        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-refresh"></i> Batal</button>
        <button type="button" class="btn btn-primary" onclick="save_data()"><i class="fa fa-save"></i> Simpan</button>

      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

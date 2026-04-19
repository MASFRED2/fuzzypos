<script type="text/javascript">
    $(function(){
        get_list_koreksi_stok(1);
        $('#bt_tambah').click(function(){
            $('#datamodal_no').modal('show');
            $('#pesanan-list tbody, .select2-chosen').html('');
            $('input[type=text]').val('');
            $('#tanggal, #tempo').val('<?= date("d/m/Y") ?>');
            $('#disc_rp, #disc_pr, #ppn, #materai').val('0');
        });

        $('#reset-pemesanan').click(function(){
            get_list_koreksi_stok(1);
        });

        $('#tanggal,#tempo').datepicker({
            format: 'dd/mm/yyyy'
        }).on('changeDate', function(){
            $(this).datepicker('hide');
        });
        
        $('.form-control').keyup(function(){
            if($(this).val() !== ''){
                dc_validation_remove(this);
            }
        });
        
        $('#pilih').click(function() {
            var id_brg      = $('#barang_auto').val();
            var nama_brg    = $('#s2id_barang_auto a .select2-chosen').html();
            var sisa        = $('#sisa').val();
            var kenyataan   = $('#kenyataan').val();
            var penyesuaian = $('#penyesuaian').val();
            var alasan      = $('#alasan').val();
            add_new_rows(id_brg, nama_brg, sisa, kenyataan, penyesuaian, alasan);
        });
        
        $('#jumlah').keydown(function(e) {
            if (e.keyCode === 13) {
                $('#pilih').click();
            }
        });
		
		$('#barang_auto').change(function() {
            var id_barang   = $('#barang_auto').val();
            $.ajax({
                type: 'GET',
                url: '<?= base_url('api/toko/sisa_barang') ?>',
                data: 'barang='+id_barang,
                dataType:'json',
                success: function(data) {
                    $('#sisa').val(data.sisa);
                }
            });
        });
        
        $('#barang_auto').select2({
            ajax: {
                url: "<?= base_url('api/toko_auto/barang_with_stok_auto') ?>",
                dataType: 'json',
                quietMillis: 100,
                data: function (term, page) { // page is the one-based page number tracked by Select2
                    return {
                        q: term, //search term
                        page: page // page number
                    };
                },
                results: function (data, page) {
                    var more = (page * 20) < data.total; // whether or not there are more results available
         
                    // notice we return the value of more so Select2 knows if more results can be loaded
                    return {results: data.data, more: more};
                }
            },
            formatResult: function(data){
                var markup = data.nama;
                return markup;
            },
			formatSelection: function(data){
                $('#sisa').val('');
                return data.nama;
            }
        });
    });
    
    function removeMe(el) {
        var parent = el.parentNode.parentNode;
        parent.parentNode.removeChild(parent);
        var jumlah = $('.tr_rows').length;
        var col = 0;
        for (i = 1; i <= jumlah; i++) {
            $('.tr_rows:eq('+col+')').children('td:eq(0)').html(i);
            $('.tr_rows:eq('+col+')').children('td:eq(1)').children('.id_barang').attr('id','id_barang'+i);
            $('.tr_rows:eq('+col+')').children('td:eq(3)').children('.jumlah').attr('id','jumlah'+i);
            $('.tr_rows:eq('+col+')').children('td:eq(4)').attr('id','subtotal'+i);
            hitungSubTotal(col);
            col++;
        }
    }
    
    function hitung_penyesuaian() {
        var sisa    = parseFloat($('#sisa').val());
        var real    = parseFloat($('#kenyataan').val());
        var penyesuaian = real-sisa;
        $('#penyesuaian').val(penyesuaian);
    }
    
    function add_new_rows(id_brg, nama_brg, sisa, kenyataan, penyesuaian, alasan) {
        
        if (id_brg === '') {
            dc_validation('#barang_auto','Nama barang tidak boleh kosong !'); return false;
        }
        dc_validation_remove('#barang_auto');
        if (kenyataan === '') {
            dc_validation('#kenyataan','Kenyataan tidak boleh kosong !'); return false;
        }
        dc_validation_remove('#kenyataan');
        if (alasan === '') {
            dc_validation('#alasan','Alasan tidak boleh kosong !'); return false;
        }
        dc_validation_remove('#alasan');
        var jml     = $('.tr_rows').length+1;
        var str = '<tr class="tr_rows">'+
                    '<td align=center>'+jml+'</td>'+
                    '<td>&nbsp;'+nama_brg+' <input type=hidden name=id_barang[] value="'+id_brg+'" class=id_barang id=id_barang'+jml+' /></td>'+
                    '<td align=center>'+sisa+'<input type=hidden name=sisa[] id=sisa'+jml+' value="'+sisa+'" /></td>'+
                    '<td align=center>'+kenyataan+' </td>'+
                    '<td align=center>'+penyesuaian+' <input type=hidden name="penyesuaian[]" id="penyesuaian'+jml+'" value="'+penyesuaian+'" /></td>'+
                    '<td>'+alasan+' <input type=hidden name="alasan[]" id="alasan'+jml+'" value="'+alasan+'" /></td>'+
                    '<td align=center><button type="button" class="btn btn-default btn-xs" onclick="removeMe(this);"><i class="fa fa-trash-o"></i></button></td>'+
                  '</tr>';
        $('#pesanan-list tbody').append(str);
        $('a .select2-chosen').html('');
        $('#barang_auto, #sisa, #kenyataan, #penyesuaian').val('');
    }

    function reset_form() {
        $('input[type=text], input[type=hidden], select, textarea').val('');
        $('input[type=radio]').removeAttr('checked');
    }
    
    function reset_data() {
       $('#id, #barang, #kode').val('');
       dc_validation_remove('.form-control');
    }
    
    function save_data_no() {
        var save = '';
        if($('#id').val() !== ''){
            save = 'id/'+ $('#id').val();
        }

        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/toko/koreksi_stok") ?>/'+save,
            data: $('#formadd_no').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                var page = $('.pagination .active a').html();
                $('#datamodal_no').modal('hide');
                if (data === true) {
                    message_add_success();
                    get_list_koreksi_stok(1);
                }
            },
            error: function(e){
                if ($('#id').val() !== '') {
                    message_edit_failed();
                }else{
                    message_add_failed();
                }
            }
        });

    }
    
    function get_list_koreksi_stok(p, id_koreksi_stok) {
        var id = '';
        if (id_koreksi_stok !== undefined) {
            id = id_koreksi_stok;
        }
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/toko/koreksi_stoks") ?>/page/'+p+'/id/'+id,
            data: 'pencarian='+$('#pencarian').val(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length === 0)) {
                    get_list_koreksi_stok(p-1);
                    return false;
                }
                
                $('#pagination_no').html(pagination(data.jumlah, data.limit, data.page, 1));
                $('#page_summary_no').html(page_summary(data.jumlah, data.data.length, data.limit, data.page));

                $('#table_data_no tbody').empty();          
                var str = '';
                var no  = '';
                $.each(data.data,function(i, v){
                    var highlight = 'odd';
                    if ((i % 2) === 1) {
                        highlight = 'even';
                    };
                    str = '<tr class="'+highlight+'">'+
                            '<td align="center">'+((i+1) + ((data.page - 1) * data.limit))+'</td>'+
                            '<td align="center">'+datefmysql(v.tanggal)+' '+v.jam+'</td>'+
                            '<td>'+v.nama_barang+'</td>'+
                            '<td align="center">'+((v.masuk === '0')?'-'+v.keluar:v.masuk)+'</td>'+
                            '<td>'+v.keterangan+'</td>'+
                            '<td align="center" class=aksi>'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_koreksi_stok(\''+v.id+'\','+data.page+');"><i class="fa fa-trash-o"></i></button>'+
                            '</td>'+
                        '</tr>';
                    $('#table_data_no tbody').append(str);
                    no = v.id;
                });                
            }
        });
    }
    function delete_koreksi_stok(id, p){        

        bootbox.dialog({
          message: "Anda yakin akan menghapus data ini?",
          title: "Hapus Data",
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
                    url: '<?= base_url("api/toko/koreksi_stok") ?>/id/'+id,
                    cache: false,
                    dataType : 'json',
                    success: function(data) {
                        get_list_koreksi_stok(p);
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
        get_list_koreksi_stok(p);
    }
    
</script>

<div class="form-toolbar">
    <div class="toolbar-left">
        <?= form_button('tambah', '<i class="fa fa-plus"></i> Tambah' ,'id=bt_tambah class="btn btn-primary" data-target=".bs-modal-lg"')?>
        <?= form_button('reset', '<i class="fa fa-refresh"></i> Reload Data' ,'id=reset-pemesanan class="btn"')?>
    </div>

    <div class="toolbar-right">
       <div class="custom-search">
        <input type="text" class="search-query-white" onkeyup="get_list_koreksi_stok(1)" id="pencarian" placeholder="Pencarian Faktur...">
        <button> <span class="fa fa-search" aria-hidden="true"></span></button>
      </div>
    </div>
</div>  
<table class="table table-bordered table-stripped table-hover" id="table_data_no">
    <thead>
        <tr>
            <th width="3%">No.</th>
            <th width="10%">Waktu</th>
            <th width="30%" class="left">Nama Barang</th>
            <th width="5%">Penyesuaian</th>
            <th width="18%" class="left">Keterangan</th>
            <th width="5%"></th>
        </tr>
            
    </thead>

    <tbody ></tbody>
</table>

<div class="page_summary" id="page_summary_no"></div>
       
<div id="pagination_no"></div>
<div id="datamodal_no" class="modal fade">
    <div class="modal-dialog" style="width: 1024px; height: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div class="widget-header">
            <div class="title">
                <h4>Koreksi Stok</h4>
            </div>
        </div>
      </div>
        
      <div class="modal-body">
        <?= form_open('','id=formadd_no role=form class=form-horizontal') ?>
          <div class="row">
            <div class="col-md-12">
                <div class="widget-body">
                  
                    <table width="100%" cellspacing="0"><tr valign="top">
                        <td width="50%"> <!-- Data Utama Form -->
                            <input name="id" type="hidden" id="id" />
                            <div class="form-group">
                                <label for="barang" class="col-lg-3 control-label">Barang:</label>
                                <div class="col-lg-9">
                                    <input type="text" name="nama" class="select2-input" id="barang_auto" placeholder="">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="kode" class="col-lg-3 control-label">Sisa di Sistem:</label>
                                <div class="col-lg-9">
                                    <input type="text" name="sisa" class="form-control" id="sisa" style="max-width: 300px;">
                                </div>
                            </div>
							<div class="form-group">
                                <label for="kode" class="col-lg-3 control-label">Kenyataan:</label>
                                <div class="col-lg-9">
                                    <input type="text" name="kenyataan" class="form-control" id="kenyataan" onkeyup="hitung_penyesuaian();" style="max-width: 300px;">
                                </div>
                            </div>
                        </td>
                        <td width="50%">
                            <div class="form-group">
                                <label for="kode" class="col-lg-2 control-label">Penyesuaian:</label>
                                <div class="col-lg-10">
                                    <input type="text" name="penyesuaian" class="form-control" id="penyesuaian" style="max-width: 300px;">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="kode" class="col-lg-2 control-label">Alasan:</label>
                                <div class="col-lg-10">
                                    <input type="text" name="alasan" class="form-control" id="alasan" placeholder="Alasan ..." style="max-width: 300px;">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="barang" class="col-lg-2 control-label"></label>
                                <button type="button" class="btn btn-primary" id="pilih" style="margin-left: 5px;"><i class="fa fa-arrow-circle-down"></i> Tambahkan</button>
                            </div>
                        </td>
                    </table>
                    <table width="100%" class="table table-bordered table-stripped table-hover table-list-input" id="pesanan-list" cellpadding="0" cellspacing="0">
                        <thead>
                        <tr>
                            <th width="3%">No.</th>
                            <th width="24%" class="left">Nama Barang</th>
                            <th width="10%">Sisa</th>
                            <th width="10%">Kenyataan</th>
                            <th width="8%">Penyesuaian</th>
                            <th width="36%" class="left">Alasan</th>
                            <th width="4%"></th>
                        </tr>
                        </thead>
                        <tbody>
                            
                        </tbody>
                    </table>
            </div>
            </div>
        <?= form_close() ?>
      </div>
      <div class="modal-footer">

        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-refresh"></i> Batal</button>
        <button type="button" class="btn btn-primary" onclick="save_data_no();"><i class="fa fa-save"></i> Simpan</button>

      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<script type="text/javascript">
    $(function(){
        get_list_label(1);
        $('#bt_tambah').click(function(){
            $('#datamodal_no').modal('show');
            $('#stok-opname-list tbody, .select2-chosen').html('');
            $('input[type=text]').val('');
            $('#alasan').val('Stok Awal Sistem');
        });
		
		$('#bt_cetak').click(function(){
            $('#datamodal_nomor_cetak').modal('show');
        });
		
		
        $('#ed').datepicker({
            format: 'dd/mm/yyyy'
        }).on('changeDate', function(){
            $(this).datepicker('hide');
        });
        
        $('#reset-pemesanan').click(function(){
            get_list_label(1);
        });

        $('#tanggal,#tempo').datepicker({
            format: 'dd/mm/yyyy'
        }).on('changeDate', function(){
            $(this).datepicker('hide');
        });
        
        $('.validate_input').keyup(function(){
            if($(this).val() !== ''){
                dc_validation_remove(this);
            }
        });
        
        $('#pilih').click(function() {
            var id_brg      = $('#barang_auto').val();
            var nama_brg    = $('#s2id_barang_auto a .select2-chosen').html();
            add_new_rows(id_brg, nama_brg);
            
        });
        
        $('#jumlah').keydown(function(e) {
            if (e.keyCode === 13) {
                $('#pilih').click();
            }
        });
        
        $('#barang_auto').select2({
            ajax: {
                url: "<?= base_url('api/masterdata_auto/barang_auto') ?>",
                dataType: 'json',
                quietMillis: 100,
                data: function (term, page) { // page is the one-based page number tracked by Select2
                    return {
                        q: term, //search term
                        page: page, // page number
                        jenissppb: $('#kategori').val()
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
                $.getJSON('<?= base_url('api/toko/get_kemasan_barang') ?>?id='+data.id, function(data){
                    $('#kemasan').html('');
                    if (data === null) {
                        alert('Kemasan tidak barang tidak tersedia !');
                    } else {
                        $.each(data, function (index, value) {
                            $('#kemasan').append("<option value='"+value.id_kemasan+"'>"+value.nama+"</option>");
                        });
                    }
                });
                $('#kemasan').focus();
                $('#jumlah').val('1');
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
            hitungSubTotal(col);
            col++;
        }
        
    }
    
    function add_new_rows(id_brg, nama_brg) {
        if (id_brg === '') {
            dc_validation('#barang_auto','Nama barang tidak boleh kosong !'); return false;
        }
        dc_validation_remove('#barang_auto');
        var jml     = $('.tr_rows').length+1;
        var str = '<tr class="tr_rows">'+
                    '<td align=center>'+jml+'</td>'+
                    '<td>&nbsp;'+nama_brg+' <input type=hidden name=id_barang[] value="'+id_brg+'" class=id_barang id=id_barang'+jml+' /></td>'+
                    '<td align=center><input type=hidden class=perundangan id=perundangan'+jml+' /><button type="button" class="btn btn-default btn-xs" onclick="removeMe(this);"><i class="fa fa-trash-o"></i></button></td>'+
                  '</tr>';
        $('#stok-opname-list tbody').append(str);
        $('#barang_auto').val('');
        $('#s2id_barang_auto a .select2-chosen').html('');
    }

    function reset_form() {
        $('input[type=text], input[type=hidden], select, textarea').val('');
        $('input[type=radio]').removeAttr('checked');
    }
    
    function reset_data() {
       $('#id, #barang, #kode').val('');
       dc_validation_remove('.form-control');
    }
    
    function save_data() {
        var jml_packing = $('.tr_rows').length;
        
        var save = '';
        if($('#id').val() !== ''){
            save = 'id/'+ $('#id').val();
        }

        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/toko/daftar_label") ?>/'+save,
            data: $('#formadd_no').serialize(),
            dataType : 'json',
            success: function(data) {
                var page = $('.pagination .active a').html();
                $('#datamodal_no').modal('hide');
                if (data.status === true) {
                    message_add_success(1);
                    get_list_label(1);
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

    function get_list_label(p, id_stok_opname) {
        show_ajax_indicator();
		var id = '';
        if (id_stok_opname !== undefined) {
            id = id_stok_opname;
        }
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/toko/label_harga") ?>/page/'+p+'/id/'+id,
            data: 'pencarian='+$('#pencarian').val(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length === 0)) {
                    get_list_label(p-1);
                    return false;
                }
                
                $('#pagination_no').html(pagination(data.jumlah, data.limit, data.page, 1));
                $('#page_summary_no').html(page_summary(data.jumlah, data.data.length, data.limit, data.page));

                $('#table_data_no tbody').empty();          
                var str = '';
				var id  = '';
                var no  = 1;
                $.each(data.data,function(i, v){
                    var highlight = 'odd';
                    if ((i % 2) === 1) {
                        highlight = 'even';
                    };
                    str = '<tr class="'+highlight+'">'+
                            '<td align="center">'+((id !== v.id)?no:'')+'</td>'+
                            '<td>'+v.nama_barang+'</td>'+
                            '<td align="center">'+datefmysql(v.tanggal)+' - '+v.jam+'</td>'+
                            '<td><small><i>'+v.username+'</i></small></td>'+
                            '<td align="center" class=aksi>'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_stok_opname(\''+v.id+'\','+data.page+');"><i class="fa fa-trash-o"></i></button>'+
                            '</td>'+
                        '</tr>';
                    $('#table_data_no tbody').append(str);
                    if (id !== v.id) {
                    	no++;
                    	id = v.id;
                    };
                });
				hide_ajax_indicator();
            },
			error: function(e){
                access_failed(e.status);
            }
        });
    }
    
    function hitungSubTotal(i) {
        var harga   = currencyToNumber($('#hna'+i).val());
        var jml     = $('#jml'+i).val();
        if ($('#disc_rp'+i).val() === '') {
            $('#disc_rp'+i).val('0');
        }
        if ($('#disc_pr'+i).val() === '') {
            $('#disc_pr'+i).val('0');
        }
        var disc = 0;
        if ($('#disc_rp'+i).val() !== '0') {
            disc = currencyToNumber($('#disc_rp'+i).val());
        } else {
            disc = (harga*jml)*($('#disc_pr'+i).val()/100);
        }
        var subtotal= (harga*jml)-disc;
        $('#subtotal'+i).val(numberToCurrency(subtotal));
        
        hitungTotal();
    }
    
    function hitungTotal() {
        var jml_baris = $('.tr_rows').length-1;
        if (jml_baris >= 0) {
            
            var total = 0;
            for (i = 0; i <= jml_baris; i++) {
                var subtotal = currencyToNumber($('#subtotal'+i).val());
                total = total + subtotal;
            }
            var ppn     = $('#ppn').val()/100;
            var materai = parseInt(currencyToNumber($('#materai').val()));
            
            var disc_percent= $('#disc_pr').val()/100; // persentase diskon per faktur
            var diskon_ttl = 0;
            if (disc_percent !== '0') {
                var dp_total    = total*disc_percent;
                $('#disc_rp').val(numberToCurrency(parseInt(Math.ceil(dp_total))));
                diskon_ttl  = parseInt(currencyToNumber($('#disc_rp').val()));
            }
            else {
                diskon_ttl  = parseInt(currencyToNumber($('#disc_rp').val()));
            }
            //alert(diskon_ttl+' - '+ppn+' - '+materai+' - '+disc_percent);
            var ppn_total   = (total-diskon_ttl)+((total-diskon_ttl)*ppn); // total PPN faktur setelah ditambah dengan total barang
            var disc_ppn_ttl= ppn_total;
            var general_ttl = disc_ppn_ttl+materai;

            $('#total').val(numberToCurrency(parseInt(general_ttl)));
        }
    }

    function delete_stok_opname(id, p){        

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
                    url: '<?= base_url("api/toko/stok_opname") ?>/id/'+id,
                    cache: false,
                    dataType : 'json',
                    success: function(data) {
                        if (data === true) {
                            get_list_label(1);
                            message_delete_success();
                        }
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
	
	function search_data_nomor() {
		var awal = $('#awal').val();
		var akhir = $('#akhir').val();
		cetak_data_nomor(awal, akhir);
	}
	
	function cetak_data_nomor(awal, akhir) {
		$('#datamodal_nomor_cetak').modal('hide');
		$('#datamodal_cetak_nomor_label').modal('show');
		show_ajax_indicator();
		$.ajax({
            success: function(data) {                                
                $("#MyModalBodyLabelPrice").html('<iframe id="printf_label_price" src="<?php echo base_url();?>printing/cetak_label/'+awal+'/'+akhir+'" frameborder="no" width="1130" height="470"></iframe>');
				hide_ajax_indicator();
			  },
            error: function(e){
                access_failed(e.status);
            }
        });
    }
	
	function PrintDivLabelPrice() {
            $("#printf_label_price").get(0).contentWindow.print();
            $('#datamodal_cetak_nomor_label').modal('hide');
    }
	
    function paging(p){
        get_list_label(p);
    }
    
</script>

<div class="form-toolbar">
    <div class="toolbar-left">
        <?= form_button('tambah', '<i class="fa fa-plus"></i> Input Produk' ,'id=bt_tambah class="btn btn-primary" data-target=".bs-modal-lg"')?>
		<?= form_button('cetak', '<i class="fa fa-print"></i> Cetak Label Price' ,'id=bt_cetak class="btn btn-danger" data-target=".bs-modal-lg"')?>
        <?= form_button('reset', '<i class="fa fa-refresh"></i> Reload Data' ,'id=reset-pemesanan class="btn btn-success"')?>
    </div>

    <div class="toolbar-right">
       <div class="custom-search">
        <input type="text" class="search-query-white" onkeyup="get_list_label(1)" id="pencarian" placeholder="Pencarian...">
        <button> <span class="fa fa-search" aria-hidden="true"></span></button>
      </div>
    </div>
</div>  
<table class="table table-bordered table-stripped table-hover" id="table_data_no">
    <thead>
        <tr>
            <th width="5%">No.</th>
            <th width="40%" class="left">Nama Barang</th>
            <th width="15%" class="center">Waktu</th>
            <th width="15%" class="left">User</th>
            <th width="5%"></th>
        </tr>
            
    </thead>

    <tbody ></tbody>
</table>

<div class="page_summary" id="page_summary_no"></div>
       
<div id="pagination_no"></div>
<div id="datamodal_no" class="modal fade">
    <div class="modal-dialog" style="width: 45%; height: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div class="widget-header">
            <div class="title">
                <h4>Data Produk Yang Dicetak</h4>
            </div>
        </div>
      </div>
        
		<div class="modal-body">
         <div class="row">
            <div class="widget-body">
               <?= form_open('','role=form class=form-horizontal') ?>
               <table width="100%" cellspacing="0">
                     
               <input name="id" type="hidden" id="id" />
               <div class="col-lg-10">
                   <div class="form-group">
                       <label for="" class="col-lg-4 control-label">Kategori Barang:</label>
                       <div class="col-lg-6">
                           <select name="kategori" id="kategori" style="width: 200px;" class="form-control"><option value="">Semua Kategori</option><?php foreach ($kategori as $data) { echo '<option value="'.$data->id.'">'.$data->nama.'</option>'; } ?></select>
                       </div>
                   </div>
                   <div class="form-group">
                       <label for="barang" class="col-lg-4 control-label">Barang:</label>
                       <div class="col-lg-6">
                           <input type="text" name="nama" class="select2-input" id="barang_auto" placeholder="">
                       </div>
                   </div>
				   <div class="form-group">
                        <label for="barang" class="col-lg-4 control-label"></label>
                        <button type="button" class="btn btn-primary" id="pilih" style="margin-left: 5px;"><i class="fa fa-arrow-circle-down"></i> Tambahkan</button>
                    </div>
               </div>
               </table>
               <?= form_close() ?>
               <?= form_open('','id=formadd_no role=form class=form-horizontal') ?>
               </br>
			   <table width="100%" class="table table-bordered table-stripped table-hover table-list-input" id="stok-opname-list" cellpadding="0" cellspacing="0">
                   <thead>
                   <tr>
                       <th width="3%">No.</th>
                       <th width="20%" class="left">Nama Barang</th>
                       <th width="5%"></th>
                   </tr>
                   </thead>
                   <tbody>
                       
                   </tbody>
               </table>
               <?= form_close() ?>
            </div>
      </div>
      <div class="modal-footer">

        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-refresh"></i> Batal</button>
        <button type="button" class="btn btn-primary" onclick="save_data()"><i class="fa fa-save"></i> Simpan</button>

      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="datamodal_nomor_cetak" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" >Nomor Urut</h4>
      </div>
      <div class="modal-body">
        <?= form_open('','id=nomorsearch role=form class=form-horizontal') ?>
        <div class="form-group">
            <label class="col-lg-3 control-label">Nomor Urut</label>
            <div class="col-lg-6">
              <input type="text" name="awal" class="form-control" id="awal" placeholder="Nomor Urut Awal" style="width:125px; float:left; margin-right:10px;">
              <input type="text" name="akhir" class="form-control" id="akhir" placeholder="Nomor Urut Akhir" style="width:125px;">
            </div>
        </div>
        <?= form_close() ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-refresh"></i> Batal</button>
        <button type="button" class="btn btn-primary" onclick="search_data_nomor()"><i class="fa fa-search"></i> Cetak</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="datamodal_cetak_nomor_label" class="modal fade">
  <div class="modal-dialog" style="width: 90%; height: 100%;">
    <div class="modal-content">
	<div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="modal_title">Cetak Label Price</h4>
      </div>
      <div class="modal-body" id="MyModalBodyLabelPrice">
        
      </div>
      <div class="modal-footer">

        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-refresh"></i> Batal</button>
        <button type="button" class="btn btn-primary" onclick="PrintDivLabelPrice()"><i class="fa fa-print"></i> Print</button>

      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script type="text/javascript">
    $(function(){
        get_list_stok_opname(1);
        $('#bt_tambah').click(function(){
            $('#datamodal_no').modal('show');
            $('#stok-opname-list tbody, .select2-chosen').html('');
            $('input[type=text]').val('');
            $('#alasan').val('Stok Awal Sistem');
        });
        $('#ed').datepicker({
            format: 'dd/mm/yyyy'
        }).on('changeDate', function(){
            $(this).datepicker('hide');
        });
        
        $('#reset-pemesanan').click(function(){
            get_list_stok_opname(1);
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
            var jumlah      = $('#jumlah').val();
            var id_kemasan  = $('#kemasan').val();
            var expired     = $('#ed').val();
            var alasan      = $('#alasan').val();
            add_new_rows(id_brg, nama_brg, jumlah, id_kemasan, expired, alasan);
            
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
        $('#supplier_auto').select2({
            ajax: {
                url: "<?= base_url('api/masterdata_auto/supplier_auto') ?>",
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
            $('.tr_rows:eq('+col+')').children('td:eq(2)').children('.kemasan').attr('id','kemasan'+i);
            $('.tr_rows:eq('+col+')').children('td:eq(3)').children('.jumlah').attr('id','jumlah'+i);
            $('.tr_rows:eq('+col+')').children('td:eq(4)').attr('id','subtotal'+i);
            $('.tr_rows:eq('+col+')').children('td:eq(5)').children('.perundangan').attr('id','perundangan'+i);
            hitungSubTotal(col);
            col++;
        }
        
    }
    
    function add_new_rows(id_brg, nama_brg, jumlah, id_kemasan, ed, alasan) {
        if (id_brg === '') {
            dc_validation('#barang_auto','Nama barang tidak boleh kosong !'); return false;
        }
        dc_validation_remove('#barang_auto');
        if (id_kemasan === '') {
            dc_validation('#kemasan','Expired Date tidak boleh kosong !'); return false;
        }
        if (jumlah === '' || parseFloat(jumlah) < 0) {
            dc_validation('#jumlah','Jumlah harus disikan dengan nilai >= 0 !'); return false;
        }
        dc_validation_remove('#jumlah');
        if (ed === '') {
            dc_validation('#ed','Expired Date tidak boleh kosong !'); return false;
        }
        dc_validation_remove('#ed');
        if (alasan === '') {
            dc_validation('#alasan','Alasan tidak boleh kosong !'); return false;
        }
        dc_validation_remove('#alasan');
        var jml     = $('.tr_rows').length+1;
        var kemasan = $('#kemasan option:selected').text();
        var str = '<tr class="tr_rows">'+
                    '<td align=center>'+jml+'</td>'+
                    '<td>&nbsp;'+nama_brg+' <input type=hidden name=id_barang[] value="'+id_brg+'" class=id_barang id=id_barang'+jml+' /></td>'+
                    '<td align=center>'+kemasan+'<input type=hidden name=kemasan[] id=kemasan'+jml+' value="'+id_kemasan+'" class=kemasan /></td>'+
                    '<td>'+ed+'<input type=hidden name=ed[] id=ed'+jml+' value="'+date2mysql(ed)+'" class=ed /></td>'+
                    '<td align=center>'+jumlah+'<input type=hidden name=jumlah[] id=jumlah'+jml+' value="'+jumlah+'" class="jumlah input-table" size=10 style="text-align: center;" /></td>'+
                    '<td>'+alasan+'<input type=hidden name=alasan[] id=alasan'+jml+' value="'+alasan+'" class=alasan /></td>'+
                    '<td align=center><input type=hidden class=perundangan id=perundangan'+jml+' /><button type="button" class="btn btn-default btn-xs" onclick="removeMe(this);"><i class="fa fa-trash-o"></i></button></td>'+
                  '</tr>';
        $('#stok-opname-list tbody').append(str);
        $('#barang_auto, #jumlah, #kemasan, #ed').val('');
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
        if (jml_packing === 0) {
            message_custom('error','Peringatan','Kemasan barang harus diisi minimal 1 data !','#step3');
            return false;
        }
        var save = '';
        if($('#id').val() !== ''){
            save = 'id/'+ $('#id').val();
        }

        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/toko/stok_opname") ?>/'+save,
            data: $('#formadd_no').serialize(),
            dataType : 'json',
            success: function(data) {
                var page = $('.pagination .active a').html();
                $('#datamodal_no').modal('hide');
                if (data.status === true) {
                    message_add_success(1);
                    get_list_stok_opname(1);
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

    function get_list_pemesanan(nomor_sp) {
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/toko/pemesanan") ?>?id='+nomor_sp,
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#table_data_no tbody').empty();          
                var str = '';
                $.each(data,function(i, v){
                    var highlight = 'odd';
                    if ((i % 2) === 1) {
                        highlight = 'even';
                    };
                    str = '<tr class="'+highlight+' tr_rows">'+
                            '<td align="center">'+(i+1)+'</td>'+
                            '<td>'+v.nama_barang+' <input type="hidden" name="id_barang[]" id="id_barang'+i+'" value="'+v.id_barang+'" class="id_barang" /></td>'+
                            '<td align="center">'+v.kemasan+' <input type="hidden" name="id_kemasan[]" id="id_kemasan'+i+'" value="'+v.id_kemasan+'" class="id_kemasan" /></td>'+
                            '<td><input type="text" name="batch[]" id="batch'+i+'" class="batch" /></td>'+
                            '<td><input type="text" name="ed[]" id="ed'+i+'" class="ed" /></td>'+
                            '<td><input type="text" name="jml[]" id="jml'+i+'" class="jml" value="'+v.jumlah+'" style="text-align: center;" size=5 /></td>'+
                            '<td><input type="text" name="hna[]" id="hna'+i+'" class="hna" style="text-align: right;" /></td>'+
                            '<td><input type="text" name="diskon_rp[]" id="disc_rp'+i+'" class="disc_rp" style="text-align: right;" /></td>'+
                            '<td><input type="text" name="diskon_pr[]" id="disc_pr'+i+'" class="disc_pr" style="text-align: center;" size=5 /></td>'+
                            '<td><input type="text" name="subtotal[]" id="subtotal'+i+'" class="subtotal" style="text-align: right;" /></td>'+
                            '<td align="center" class=aksi>'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_pemesanan('+v.id+', '+data.page+')"><i class="fa fa-trash-o"></i> Hapus</button>'+
                            '</td>'+
                        '</tr>';
                    $('#stok-opname-list tbody').append(str);
                    $('#ed'+i).datepicker({
                        format: 'dd/mm/yyyy',
                        changeYear: true,
                        changeMonth: true,
                        minDate: 0
                    }).on('changeDate', function(){
                        $(this).datepicker('hide');
                    });
                    $('#hna'+i).blur(function() {
                        FormNum(this);
                        hitungSubTotal(i);
                    });
                    $('#disc_rp'+i).blur(function() {
                        FormNum(this);
                        hitungSubTotal(i);
                    });
                    $('#disc_pr'+i).blur(function() {
                        hitungSubTotal(i);
                    });
                });                
            }
        });
    }
    
    function get_list_stok_opname(p, id_stok_opname) {
        show_ajax_indicator_update();
		var id = '';
        if (id_stok_opname !== undefined) {
            id = id_stok_opname;
        }
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/toko/stok_opnames") ?>/page/'+p+'/id/'+id,
            data: 'pencarian='+$('#pencarian').val(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length === 0)) {
                    get_list_stok_opname(p-1);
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
                            '<td align="center">'+datetimefmysql(v.waktu)+'</td>'+
                            '<td>'+v.nama_barang+'</td>'+
                            '<td align="center">'+v.masuk+'</td>'+
                            '<td>'+v.satuan+'</td>'+
                            '<td align="center">'+datefmysql(v.ed)+'</td>'+
                            '<td><small><i>'+v.pegawai+'</i></small></td>'+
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
				hide_ajax_indicator_update();
            },
			error: function(e){
                access_failed(e.status);
            }
        });
    }
    
    function print_stok_opname(id_stok_opname) {
        var wWidth = $(window).width();
        var dWidth = wWidth * 1;
        var wHeight= $(window).height();
        var dHeight= wHeight * 1;
        var x = screen.width/2 - dWidth/2;
        var y = screen.height/2 - dHeight/2;
        window.open('<?= base_url() ?>printing/stok_opname/'+id_stok_opname,'Cetak stok_opname','width='+dWidth+', height='+dHeight+', left='+x+',top='+y);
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
                            get_list_stok_opname(1);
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


    function paging(p){
        get_list_stok_opname(p);
    }
    
</script>

<div class="form-toolbar">
    <div class="toolbar-left">
        <?= form_button('tambah', '<i class="fa fa-plus"></i> Tambah' ,'id=bt_tambah class="btn btn-primary" data-target=".bs-modal-lg"')?>
        <?= form_button('reset', '<i class="fa fa-refresh"></i> Reload Data' ,'id=reset-pemesanan class="btn"')?>
    </div>

    <div class="toolbar-right">
       <div class="custom-search">
        <input type="text" class="search-query-white" onkeyup="get_list_stok_opname(1)" id="pencarian" placeholder="Pencarian...">
        <button> <span class="fa fa-search" aria-hidden="true"></span></button>
      </div>
    </div>
</div>  
<table class="table table-bordered table-stripped table-hover" id="table_data_no">
    <thead>
        <tr>
            <th width="5%">No.</th>
            <th width="10%">Waktu</th>
            <th width="35%" class="left">Nama Barang</th>
            <th width="7%" class="center">Jumlah</th>
            <th width="7%" class="left">Satuan</th>
            <th width="8%">Expired</th>
            <th width="15%" class="left">User</th>
            <th width="5%"></th>
        </tr>
            
    </thead>

    <tbody ></tbody>
</table>

<div class="page_summary" id="page_summary_no"></div>
       
<div id="pagination_no"></div>
<div id="datamodal_no" class="modal fade">
    <div class="modal-dialog" style="width: 85%; height: 100%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div class="widget-header">
            <div class="title">
                <h4>Stok Awal Sistem</h4>
            </div>
        </div>
      </div>
        
		<div class="modal-body">
         <div class="row">
            <div class="widget-body">
               <?= form_open('','role=form class=form-horizontal') ?>
               <table width="100%" cellspacing="0">
                     
               <input name="id" type="hidden" id="id" />
               <div class="col-lg-6">
                   <div class="form-group">
                       <label for="" class="col-lg-3 control-label">Kategori Barang:</label>
                       <div class="col-lg-6">
                           <select name="kategori" id="kategori" style="width: 300px;" class="form-control"><option value="">Semua Kategori</option><?php foreach ($kategori as $data) { echo '<option value="'.$data->id.'">'.$data->nama.'</option>'; } ?></select>
                       </div>
                   </div>
                   <div class="form-group">
                       <label for="barang" class="col-lg-3 control-label">Barang:</label>
                       <div class="col-lg-6">
                           <input type="text" name="nama" class="select2-input" id="barang_auto" placeholder="">
                       </div>
                   </div>
                   <div class="form-group">
                       <label for="kode" class="col-lg-3 control-label">Kemasan:</label>
                       <div class="col-lg-6">
                           <select name="kemasan" id="kemasan" class="form-control" style="width: 300px;"><option value="">Pilih ...</option><?php foreach ($satuan_kekuatan as $data) { echo '<option value="'.$data->id.'">'.$data->nama.'</option>'; } ?></select>
                       </div>
                   </div>
                   <div class="form-group">
                       <label for="kode" class="col-lg-3 control-label">Jumlah:</label>
                       <div class="col-lg-6">
                           <input type="text" name="jumlah" class="form-control" id="jumlah" placeholder="Jumlah ..." style="max-width: 300px;">
                       </div>
                   </div>
               </div>
               <div class="col-lg-6">
                   <div class="form-group">
                        <label for="kode" class="col-lg-2 control-label">Expired:</label>
                        <div class="col-lg-8">
                            <input type="text" name="ed" class="form-control" id="ed" placeholder="Expired date ..." style="max-width: 300px;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="kode" class="col-lg-2 control-label">Alasan:</label>
                        <div class="col-lg-8">
                            <input type="text" name="alasan" class="form-control" id="alasan" placeholder="Alasan ..." style="max-width: 300px;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="barang" class="col-lg-2 control-label"></label>
                        <button type="button" class="btn btn-primary" id="pilih" style="margin-left: 5px;"><i class="fa fa-arrow-circle-down"></i> Tambahkan</button>
                    </div>
               </div>
			   
               </table>
               <?= form_close() ?>
               <?= form_open('','id=formadd_no role=form class=form-horizontal') ?>
               <table width="100%" class="table table-bordered table-stripped table-hover table-list-input" id="stok-opname-list" cellpadding="0" cellspacing="0">
                   <thead>
                   <tr>
                       <th width="3%">No.</th>
                       <th width="27%" class="left">Nama Barang</th>
                       <th width="10%">Kemasan</th>
                       <th width="10%" class="left">Expired</th>
                       <th width="5%" class="left">Jumlah</th>
                       <th width="10%" class="left">Alasan</th>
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
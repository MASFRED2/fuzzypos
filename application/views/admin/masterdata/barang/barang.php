<script src="<?= base_url('assets/template_admin/js/wizard/bwizard.js') ?>"></script>
<script type="text/javascript">
    var dWidth = $(window).width();
	var dHeight= $(window).height();
	var x = screen.width/2 - dWidth/2;
	var y = screen.height/2 - dHeight/2;
	
	$(function() {
        get_list_barang(1);
		$("#wizard").bwizard();
		$('#bt_tambah_kemasan').click(function() {
                var jml = $('.mother').length;
                kemasan_add(jml);
                $('.mother:eq('+jml+')').attr('id', 'mother'+jml);
            });
		$('#bt_tambah_barang').click(function(){
            $('#modal_anggota').modal('show');
            $('#modal_title_menu').html('Tambah Anggota Baru');
            reset_data_menu();
			$('.deletebarang').removeAttr('disabled');
            $('.packing').html('');
        });
		
        $('#bt_reset_anggota').click(function(){
            reset_data_menu();
            get_list_barang(1);
        });

        $('.form-control').keyup(function(){
            if($(this).val() !== ''){
                dc_validation_remove(this);
            }            
        });
		$('#margin_persentase').hide();
		$('#jual_persentase').hide();
		$('#jenis_margin').change(function(){
			
            var tipe = $(this).val();
			if(tipe === 'Rupiah'){
                $('#margin_persentase').hide();
				$('#jual_persentase').hide();
				$('#jual_rupiah').show();
				$('#margin_rupiah').show();
            }else{
                $('#margin_rupiah').hide();
				$('#jual_rupiah').hide();
				$('#margin_persentase').show();
				$('#jual_persentase').show();
            }
        });

        $('.form-control').change(function(){
            if($(this).val() !== ''){
                dc_validation_remove(this);
            }            
        });
		
		$('#kendaraan').change(function(){
            if($(this).val() !== ''){
                dc_validation_remove(this);
            }            
        });
		
		$('#supplier').select2({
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
	
	function reset_form() {
       $('input[type=text], input[type=hidden], select, textarea').val('');
       $('input[type=radio]').removeAttr('checked');
       $('a .select2-chosen').html('')
    }

    function reset_data_menu(){
       $('#id, .form-control, .select2-input, #pencarian_barang').val('');
       $('.select2-chosen').html('');
       dc_validation_remove('.form-control');
       dc_validation_remove('.select2-input');
    }
	
    function get_barang(id){
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/barang") ?>/id/'+id,
            cache: false,
            dataType : 'json',
            success: function(data) {                                
                $('#pagination').html('&nbsp;<br/>&nbsp;<br/>');
                $('#menu_summary').html(page_summary(1, 1, data.limit, data.page));
                $('#table_menu tbody').empty();          
                var str = '<tr class="odd">'+
                            '<td align="center">1</td>'+
                            '<td>'+data.data.barcode+'</td>'+
							'<td>'+data.data.code+'</td>'+
                            '<td>'+data.data.nama_barang+'</td>'+
							'<td>'+data.data.supplier+'</td>'+
							'<td>'+data.data.kategori+'</td>'+
							'<td>'+data.data.hna+'</td>'+
							'<td>'+data.data.hpp+'</td>'+
                            '<td align="center">'+
                            '<button type="button" class="btn btn-default btn-xs mypopover" data-container="body" data-toggle="popover" data-placement="top" data-title="Detail"'+
                              ' data-content="'+detail+'">'+
                              'show</button>'+
                            '</td>'+  
                            '<td align="center" class="aksi">'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="edit_barang(\''+data.data.id+'\', '+data.page+')"><i class="fa fa-pencil"></i> Edit</button> '+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_barang(\''+data.data.id+'\', '+data.page+')"><i class="fa fa-trash-o"></i> Hapus</button>'+
                            '</td>'+
                        '</tr>';
                $('#table_menu tbody').append(str);
                $('.mypopover').popover({html: true, trigger: 'hover'}); 
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }

    function get_list_barang(p, id_barang) {
        show_ajax_indicator();
		 var id = '';
            if (id_barang !== undefined) {
                id = id_barang;
            }
		$.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/barang_list") ?>/page/'+p+'/id/'+id,
            data: 'pencarian='+$('#pencarian_barang').val(),
			cache: false,
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length === 0)) {
                    get_list_barang(p-1);
                    return false;
                };
                
                $('#pagination').html(pagination(data.jumlah, data.limit, data.page, 2));
                $('#menu_summary').html(page_summary(data.jumlah, data.data.length, data.limit, data.page));

                $('#table_menu tbody').empty();          
                var str = '';
                $.each(data.data,function(i, v){
                    var highlight = 'odd';
                    if ((i % 2) === 1) {
                        highlight = 'even';
                    };
					var color = 'style="background: red; color: white;"';
					if (v.aktif === 'Ya') {
                            color = '';
                        }

                    str = '<tr class="'+highlight+'" '+color+'>'+
                            '<td align="center">'+((i+1) + ((data.page - 1) * data.limit))+'</td>'+
                            '<td>'+v.barcode_barang+'</td>'+
                            '<td>'+v.nama_barang+'</td>'+
							'<td>'+v.satuan+'</td>'+
							'<td>'+v.supplier+'</td>'+
							'<td>'+v.kategori+'</td>'+
							'<td align="right">'+money_format(v.harga_supplier)+'</td>'+
							'<td align="right">'+money_format(v.harga_jual)+'</td>'+
                            '<td align="right" class="aksi">'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="edit_barang(\''+v.id+'\', '+data.page+')"><i class="fa fa-pencil"></i> Edit</button> '+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_barang(\''+v.id+'\', '+data.page+')"><i class="fa fa-trash-o"></i> Hapus</button>'+
                            '</td>'+
                        '</tr>';
                    $('#table_menu tbody').append(str);
                });  
				hide_ajax_indicator();
                 $('.mypopover').popover({html: true, trigger:'hover'});              
            }
        });
    }
	
	function save_data(){
        auto_adjustment();
		var jml_packing = $('.mother').length;
        if ($('#kategori').val() === '') {
            dc_validation('#kategori', 'Kategori harus dipilih!');
            stop = true;   
            $('#wizard').bwizard('show','0');
        };
		
		if ($('#nama').val() === '') {
            dc_validation('#nama', 'Nama barang harus diisi!');
            stop = true;
            $('#wizard').bwizard('show','0');
        };
		
        var update = '';
        if($('#id').val() !== ''){
            update = 'id/'+ $('#id').val();
        }

        show_ajax_indicator();
        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/masterdata/barang") ?>/'+update,
            data: $('#formadd').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                var page = $('.pagination .active a').html();
                $('#modal_anggota').modal('hide');
                
                if($('#id').val() !== ''){
                    message_edit_success();
                    get_list_barang(page);
                }else{
                    message_add_success();
                    get_list_barang(page, data.id);
                }

                hide_ajax_indicator();
            },
            error: function(e){
                if ($('#id').val() !== '') {
                    message_edit_failed();
                }else{
                    message_add_failed();
                }

                hide_ajax_indicator();
            }
        });

    }

    function edit_barang(id, p){
        reset_data_menu();
        $('#page_now').val(p);
        $('#modal_title_menu').html('Edit menu aplikasi');
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/barang") ?>/id/'+id,
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#id').val(data.data.id);
                    $('#nama').val(data.data.nama);
					$('#status').val(data.data.aktif);
					$('#barcode_barang').val(data.data.barcode_barang);
                    $('#s2id_supplier a .select2-chosen').html(data.data.supplier);
					$('#supplier').val(data.data.id_supplier);
                    $('#asal').val(data.data.asal);
					$('#s_sediaan').val(data.data.satuan);
                    $('#code').val(data.data.code);
					$('#merk').val(data.data.merk);
                    $('#stok_min').val(data.data.stok_minimal);
                    $('#rak').val(data.data.rak);
                    $('#harga_supplier').val(data.data.harga_supplier);
					$('#margin_persen').val(data.data.margin_persen);
					$('#margin_barang_rp').val(data.data.margin_barang_rp);
					$('#margin_barang_rp_r').val(data.data.margin_barang_rp);
					$('#harga_jual').val(data.data.harga_jual);
					$('#harga_jual_r').val(data.data.harga_jual);
                    $('#kategori').val(data.data.kategori);
                
					$('#modal_anggota').modal('show');
					
					$.getJSON('<?= base_url('masterdata/get_kemasan_barang') ?>/'+data.data.id, function(data){
                        $('.packing').html('');
                        $.each(data, function (i, value) {
                            kemasan_add(i);
                            $('#id_kemasan'+i).val(value.id);
                            $('#barcode'+i).val(value.barcode);
                            $('#kemasan'+i).val(value.id_kemasan);
                            $('#isi'+i).val(value.isi);
                            $('#satuan'+i).val(value.id_satuan);
                            $('#isi_kecil'+i).val(value.isi_satuan);
                            if (value.default_kemasan === '1') {
                                $('#default'+i).attr('checked','checked');
                            }
                            $('.deletebarang').attr('disabled','disabled');
                        });
                    });
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }
	
	
    function delete_barang(id, p){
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
                    url: '<?= base_url("api/masterdata/barang") ?>/id/'+id,
                    cache: false,
                    dataType : 'json',
                    success: function(data) {
                        get_list_barang(p);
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
	
	function create_new_packing(i) {
            var kemasan = $('#kemasan'+i).val();
            var satuan  = $('#satuan'+i).val();
            var jumlah  = $('.mother').length-1;

            if (kemasan !== satuan) {
                kemasan_add(jumlah+1);
                $('#kemasan'+(i+1)).val(satuan);
                $('#satuan'+(i+1)).val(satuan);
                $('.mother:eq('+(i+1)+')').attr('id', 'mother'+(i+1));
            }
        }

    function kemasan_add(i) {
        var str = '<tr class="mother" id="mother'+i+'" style="height: 37px;">'+
            '<td width=70%><input type=hidden name=id_kemasan'+i+' id=id_kemasan'+i+' class="id_kemasan deletebarang" />'+
            '<input type=text name=barcode'+i+' id=barcode'+i+' placeholder="Barcode ..." style="width: 100px; float: left;" class="barcode form-control deletebarang" size=10 />'+
            '&nbsp; <select name=kemasan'+i+' id="kemasan'+i+'" class="form-control deletebarang" onchange="isi_satuan_terkecil('+i+')" style="width: 150px; float: left; margin-left: 10px;"><option value="">Pilih Kemasan ...</option><?php foreach ($kemasan as $data) { echo '<option value="'.$data->id.'">'.$data->nama.'</option>'; } ?></select> '+
            '&nbsp; <input type=text name=isi'+i+' id=isi'+i+' style="width: 100px; float: left; margin-left: 10px;" class="form-control deletebarang" placeholder="Isi ..." onblur="isi_satuan_terkecil('+i+')" size=5 />&nbsp;'+
            '&nbsp; <select name=satuan'+i+' id="satuan'+i+'" class="form-control deletebarang" onchange="config_auto_suggest('+i+')" style="width: 150px; float: left; margin-left: 10px;"><option value="">Pilih Satuan ...</option><?php foreach ($satuan as $data) { echo '<option value="'.$data->id.'">'.$data->nama.'</option>'; } ?></select>'+
        '<input type=hidden name=isi_kecil'+i+' id=isi_kecil'+i+' value="1" size=5 />'+
        '<button type="button" class="btn btn-primary btn-xs deletebarang" onclick="delete_setting_harga('+i+');"><i class="fa fa-trash-o"></i> Hapus</button>'+
        '<input type=hidden name=jumlah value="'+i+'" /></td></tr>';
        $('.packing').append(str);
        $('#barcode'+i).val($('#barcode').val());
        config_auto_suggest(i);
        $('#checkbox'+i).mouseover(function() {
            if ($(this).is(':checked') === false) {
                $('#checkbox'+i).attr('title', 'Check, jika menggunakan harga bertingkat');
            } else {
                $('#checkbox'+i).attr('title', 'Uncheck jika TIDAK menggunakan harga bertingkat');
            }
        });
    }
	
	function auto_adjustment() {
            var jml = $('.mother').length;
            for (i = 0; i <= (jml-1); i++) {
                if (jml > 1) {
                    var isi      = $('#isi'+(i+1)).val();
                    $('#isi_kecil'+i).val(((isi !== undefined)?isi:1));
                }
            }
            penyesuaian_atribut();
        }

	
	function delete_setting_harga(i) {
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
                var id = $('#id_kemasan'+i).val();
                $.ajax({
                    type : 'DELETE',
                    url: '<?= base_url("api/masterdata/kemasan_barang") ?>/id/'+id,
                    cache: false,
                    dataType : 'json',
                    success: function(data) {
                        message_delete_success();
                    },
                    error: function(e){
                         message_delete_failed();
                    }
                });
                $('tr#mother'+i).remove();
                $('tr.child'+i).remove();
              }
            }
          }
        });
        
    }

	function penyesuaian_atribut() {
            var jml = $('.mother').length;
            for (i = 0; i <= (jml-1); i++) {
                $('.mother:eq('+i+')').attr('id','mother'+i);
                $('.mother:eq('+i+')').children('td:eq(0)').children('.id_kemasan').attr('name','id_kemasan'+i);
                $('.mother:eq('+i+')').children('td:eq(0)').children('.id_kemasan').attr('id','id_kemasan'+i);

                $('.mother:eq('+i+')').children('td:eq(0)').children('.barcode').attr('name','barcode'+i);
                $('.mother:eq('+i+')').children('td:eq(0)').children('.barcode').attr('id','barcode'+i);

                $('.mother:eq('+i+')').children('td:eq(0)').children('.kemasan').attr('name','kemasan'+i);
                $('.mother:eq('+i+')').children('td:eq(0)').children('.kemasan').attr('id','kemasan'+i);
                $('.mother:eq('+i+')').children('td:eq(0)').children('.kemasan').attr('onchange','isi_satuan_terkecil('+i+')');

                $('.mother:eq('+i+')').children('td:eq(0)').children('.isi').attr('name','isi'+i);
                $('.mother:eq('+i+')').children('td:eq(0)').children('.isi').attr('id','isi'+i);

                $('.mother:eq('+i+')').children('td:eq(0)').children('.satuan').attr('name','satuan'+i);
                $('.mother:eq('+i+')').children('td:eq(0)').children('.satuan').attr('id','satuan'+i);
                $('.mother:eq('+i+')').children('td:eq(0)').children('.satuan').attr('onchange','config_auto_suggest('+i+')');

                $('.mother:eq('+i+')').children('td:eq(0)').children('.isi_kecil').attr('name','isi_kecil'+i);
                $('.mother:eq('+i+')').children('td:eq(0)').children('.isi_kecil').attr('id','isi_kecil'+i);

                $('.mother:eq('+i+')').children('td:eq(0)').children('button').attr('onclick','delete_setting_harga('+i+')');
                $('.mother:eq('+i+')').children('td:eq(0)').children('.jumlah').attr('value',i);
            }
        }

        function hitung_hja() {
            var margin_barang_rp = $('#margin_barang_rp').val();
            hitung_hpp();
			hitung_hpr();
        }

        function hitung_hpp() {
            var harga_supplier = parseFloat(currencyToNumber($('#harga_supplier').val()));
			var margin_p   = $('#margin_persen').val();
            var margin_barang_rp = harga_supplier*margin_p/100;
			var harga_jual = pembulatan_seratus(harga_supplier + margin_barang_rp);
			$('#margin_barang_rp').val(money_format(Math.ceil(margin_barang_rp)));
			$('#harga_jual').val(money_format(Math.ceil(harga_jual)));
        }
		
		function hitung_hpr() {
            var harga_supplier = parseFloat(currencyToNumber($('#harga_supplier').val()));
			var margin_p   = parseFloat(currencyToNumber($('#margin_barang_rp_r').val()));
            var margin_barang_rp = harga_supplier + margin_p;
			$('#harga_jual_r').val(money_format(Math.ceil(margin_barang_rp)));
        }

        function isi_satuan_terkecil(i) {
            var jml_baris = $('.barcode').length-1;
            for (j = 0; j <= jml_baris; j++) {
                /*var kemasan = $('#kemasan'+i).val();
                var isi     = $('#isi'+i).val();
                var satuan  = $('#satuan'+i).val();*/
                if ($('#kemasan'+i).val() === $('#satuan'+j).val()) {
                    $('#isi_kecil'+j).val($('#isi'+i).val());
                }
            }
        }

        function config_auto_suggest(i) {
            var jml_baris = $('.barcode').length-1;
            if (i === jml_baris) {
                create_new_packing(i);
            } else {
                $('#kemasan'+(i+1)).val($('#satuan'+i).val());
                $('#satuan'+(i+1)).val($('#satuan'+i).val());
            }
        }
		
	function paging(p){
        get_list_barang(p);
    }

</script>

<input type="hidden" name="page_now" id="page_now"/>
<div class="form-toolbar">
    <div class="toolbar-left">
        <?= form_button('tambah', '<i class="fa fa-plus"></i> Tambah Barang' ,'id=bt_tambah_barang class="btn btn-primary"')?></li>
		<!--<?= form_button('setting', '<i class="fa fa-wrench"></i> Setting Margin Barang' ,'id=bt_setting class="btn" onclick="form_setting_tarif()"')?> -->
        <?= form_button('reset', '<i class="fa fa-refresh"></i> Reload Data' ,'id=bt_reset_anggota class="btn btn-success"')?></li>
    </div>

    <div class="toolbar-right">
       <div class="custom-search">
        <input type="text" class="search-query-white" onkeyup="get_list_barang(1)" id="pencarian_barang" placeholder="Nama Barang dan Barcode">
        <button type="button"><span class="fa fa-search" aria-hidden="true"></span></button>
      </div>
    </div>
</div>      
   
   
            
<table class="table table-bordered table-stripped table-hover" id="table_menu">
    <thead>
        <tr>
            <th align="center" width="5%">No.</th>
			<th width="10%" class="left">No. Barcode</th>
            <th width="25%" class="left">Nama Barang</th>
			<th width="7%" class="left">Satuan</th>
            <th width="16%" class="left">Supplier</th>
            <th width="8%" class="left">Kategori</th>
			<th width="12%" class="right">Harga Supplier</th>
			<th width="12%" class="right">Harga Jual</th>
			<th align="left" width="15%"></th>
        </tr>
            
    </thead>

    <tbody></tbody>
</table>

<div class="page_summary" id="menu_summary"></div>
       
<div id="pagination"></div>

 <script type="text/javascript">
$(function(){
  $('.mypopover').popover();
});
</script>

<div id="modal_anggota" class="modal fade">
          <div class="modal-dialog" style="width: 850px; height: 100%;">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <div class="widget-header">
                <div class="title">
                    <h4><span class="fs1" aria-hidden="true" data-icon="&#xe14a;"></span> Tambah Data Barang</h4>
                </div>
            </div>
          </div>

          <div class="modal-body">
            <?= form_open('','id=formadd role=form class=form-horizontal') ?>
              <div class="row">
                <div class="col-md-12">
                    <div class="widget-body">
                      <div id="wizard">
                        <ol>
                          <li>Data Barang</li>
                          <li>Data Harga Barang</li>
                          <li>Packing Barang</li>
                        </ol>
                        <div> <!-- Data Utama Form -->
                            <input name="id" type="hidden" id="id" />
                            <input name="id_supplier" type="hidden" id="id_supplier" />
                            <div class="form-group">
                                <label for="kategori" class="col-lg-2 control-label">Kategori Barang:</label>
                                <div class="col-lg-6">
                                  <select name="kategori" id="kategori" class="form-control"><option value="">Pilih ...</option><?php foreach ($kategori as $data) { echo '<option value="'.$data->id.'">'.$data->nama.'</option>'; } ?></select>
                                </div>
                            </div>
							<div class="form-group">
                                <label for="barcode_barang" class="col-lg-2 control-label">Barcode Barang *:</label>
                                <div class="col-lg-6">
                                    <input type="text" name="barcode_barang" class="form-control" id="barcode_barang" placeholder="Barcode barang ...">
                                </div>
                            </div>
							<div class="form-group">
                                <label for="barang" class="col-lg-2 control-label">Nama Barang *:</label>
                                <div class="col-lg-6">
                                    <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama barang ...">
                                </div>
                            </div>
							<div class="form-group">
                                <label for="kode" class="col-lg-2 control-label">Status Barang:</label>
                                <div class="col-lg-10">
                                  <?= form_dropdown('status', $status, array(), 'class=form-control id=status style="width: 300px;"') ?>
                                </div>
                            </div>
							<div class="form-group">
                                <label for="merk" class="col-lg-2 control-label">Merk *:</label>
                                <div class="col-lg-6">
                                    <input type="text" name="merk" class="form-control" id="merk" placeholder="Merk barang ...">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="supplier" class="col-lg-2 control-label">Nama Supplier *:</label>
                                <div class="col-lg-6">
                                    <?= form_input('supplier', NULL, 'id=supplier size=50 class="select2-input"') ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="kode" class="col-lg-2 control-label">Satuan *:</label>
                                <div class="col-lg-6">
                                  <select name="s_sediaan" id="s_sediaan" class="form-control"><option value="">Pilih ...</option><?php foreach ($satuan as $data) { echo '<option value="'.$data->id.'">'.$data->nama.'</option>'; } ?></select>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="form-group">
                                <label for="asal" class="col-lg-2 control-label">Asal Perolehan:</label>
                                <div class="col-lg-6">
                                    <?= form_dropdown('asal', array('Pembelian' => 'Pembelian', 'Hasil Produksi' => 'Hasil Produksi'), '', 'class=form-control id="asal"') ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="stok_min" class="col-lg-2 control-label">Stok Minimal:</label>
                                <div class="col-lg-6">
                                    <?= form_input('stok_min', NULL, 'id=stok_min style="width: 150px;" class="form-control"') ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="rak" class="col-lg-2 control-label">Lokasi Rak:</label>
                                <div class="col-lg-6">
                                    <?= form_input('rak', NULL, 'id=rak style="width: 150px;" class="form-control"') ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="harga_supplier" class="col-lg-2 control-label">Harga Supplier:</label>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                    <span class="input-group-addon">Rp</span>
                                        <?= form_input('harga_supplier', NULL, 'id=harga_supplier onblur="FormNum(this)" onkeyup="hitung_hja();" class="form-control"  style="width: 150px;"') ?> 
                                    </div>
                                </div>
                            </div>
							<div class="form-group">
								<label class="col-lg-2 control-label">Jenis Margin</label>
								<div class="col-lg-6">
									<?= form_dropdown('jenis_margin', $jenis_margin, array(), 'class="form-control validate_input" style="width: 150px;" id=jenis_margin') ?>
								</div>
							</div>
                            <div id="margin_persentase"  class="form-group">
                                <label for="kode" class="col-lg-2 control-label">Margin:</label>
                                <div class="col-lg-6">
                                    <div class="input-group" style="width: 190px; float: left;">
                                    <span class="input-group-addon">%</span>
                                        <?= form_input('margin_persen', NULL, 'id=margin_persen style="width: 150px;" class="form-control"') ?>
                                    </div>
                                    <div class="input-group">
                                    <span class="input-group-addon">Rp</span>
                                        <?= form_input('margin_barang_rp', NULL, 'id=margin_barang_rp onblur="FormNum(this)" onkeyup="hitung_hja();" readonly class="form-control"  style="width: 150px;"') ?>
                                    </div>
                                </div>
                            </div>
							<div id="jual_persentase" class="form-group">
                                <label for="harga_jual" class="col-lg-2 control-label">Harga Jual:</label>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                    <span class="input-group-addon">Rp</span>
                                        <?= form_input('harga_jual', NULL, 'id=harga_jual onblur="FormNum(this)" onkeyup="hitung_hja();" readonly class="form-control"  style="width: 150px;"') ?> 
                                    </div>
                                </div>
                            </div>
							<div id="margin_rupiah"  class="form-group">
                                <label for="kode" class="col-lg-2 control-label">Margin:</label>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                    <span class="input-group-addon">Rp</span>
										<?= form_input('margin_barang_rp_r', NULL, 'id=margin_barang_rp_r onblur="FormNum(this)" onkeyup="hitung_hja();" class="form-control"  style="width: 150px;"') ?>
                                    </div>
                                </div>
                            </div>
							<div id="jual_rupiah" class="form-group">
                                <label for="harga_jual" class="col-lg-2 control-label">Harga Jual:</label>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                    <span class="input-group-addon">Rp</span>
                                        <?= form_input('harga_jual_r', NULL, 'id=harga_jual_r onblur="FormNum(this)" onkeyup="hitung_hja();" readonly class="form-control"  style="width: 150px;"') ?> 
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <?= form_button('tambah', '<i class="fa fa-plus"></i> Tambah Kemasan' ,'id=bt_tambah_kemasan class="btn btn-primary deletebarang" data-target=".bs-modal-lg"')?><br/><br/>
                            <table width="100%" class="data-input packing" id="input-packing" cellpadding="0" cellspacing="0">

                            </table>
                            <span id="alert-kemasan"></span>
                        </div>
                      </div>
                    </div>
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

<script type="text/javascript">

    $(function(){
        $('#kategori_auto_setting_search').select2({
            ajax: {
                url: "<?= base_url('api/masterdata_auto/kategori_auto') ?>",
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

    function konfirmasi_simpan_penjamin(){
        klik = null;
        bootbox.dialog({
          message: "Pastikan data penjamin tarif yang anda entrikan benar, setelah itu klik tombol simpan",
          title: "Simpan Penjamin Tarif",
          buttons: {
            batal: {
              label: '<i class="fa fa-refresh"></i> Batal',
              className: "btn-default",
              callback: function() {
                
              }
            },
            masuk: {
              label: '<i class="fa fa-check"></i> Simpan',
              className: "btn-primary",
              callback: function() {
                save_tarif_penjamin_data();
              }
            }
          }
        });
    }

    function save_tarif_penjamin_data(){
        if (klik === null) {
            show_ajax_indicator();
            klik = $.ajax({
                type : 'POST',
                url: '<?= base_url("api/masterdata/save_penjamin_tarif") ?>/',
                data: $('#formtarifpenjamin').serialize(),
                cache: false,
                dataType : 'json',
                success: function(data) {
                    hide_ajax_indicator();
                    message_custom('success', 'Tambah Penjamin Tarif', 'Berhasil tambah penjamin tarif', '');
                    $('#tarif_pj_modal').modal('hide');
                },
                error: function(e){
                    hide_ajax_indicator();
                    message_custom('error', 'Tambah Penjamin Tarif', 'Gagal tambah penjamin tarif', '');
                }
            });
        }
    }

    function form_setting_tarif() {
        $('#s2kategori_auto_setting_search a .select2-chosen').html('Pilih Kategori');
		$('#kategori_auto_setting_search').val('');
        $('.field_persen_setting').val(0);
        $('#setting_modal').modal('show');
    }

    function komponen_persen_setting(obj){
        var sum = 0;
        
        $(".field_persen_setting").each(function(){
            sum += +$(this).val();
        });
        if (parseInt(sum) > 100) {
            $(obj).val(0);
            dinamic_alert('Persentase pembagian komponen tarif melebihi 100 %!');
        }

    }

    function konfirmasi_simpan_setting(){
        var sum = 0;
        
        $(".field_persen_setting").each(function(){
            sum += +$(this).val();
        });

        if ($('#kategori_auto_setting_search').val() === '') {
            dinamic_alert('Kategori barang harus dipilih !');
            return false;
        };

        bootbox.dialog({
          message: "Anda yakin akan mensetting margin barang ?",
          title: "Setting Pembagian Tarif",
          buttons: {
            batal: {
              label: '<i class="fa fa-refresh"></i> Batal',
              className: "btn-default",
              callback: function() {
                
              }
            },
            masuk: {
              label: '<i class="fa fa-check"></i> Ya',
              className: "btn-primary",
              callback: function() {
                set_margin_barang();
              }
            }
          }
        });
    }


    function set_margin_barang() {
        show_ajax_indicator();
        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/masterdata/setting_margin_barang") ?>/',
            data: $('#formsettingtarif').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                message_custom('success', 'Setting Margin Barang', 'Proses Berhasil', '');
                get_list_barang(1);
                $('#setting_modal').modal('hide');
                hide_ajax_indicator();
            },
            error: function(e){
                message_custom('error', 'Setting Margin Barang', 'Proses Gagal', '');
                hide_ajax_indicator();
            }
        });
    }
</script>

<div id="setting_modal" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Setting Tarif Barang</h4>
      </div>
      <div class="modal-body">
        <?= form_open('','id=formsettingtarif role=form class=form-horizontal') ?>
        
        <div class="form-group tight">
            <label class="col-lg-3 control-label">Kategori Barang</label>
            <div class="col-lg-7">
              <input type="text" name="id_kategori" id="kategori_auto_setting_search" class="select2-input">
            </div>
        </div>
        <br/>
        <h3>Margin dalam persentase</h3>
          <div class="form-group tight">
            <label class="col-lg-3 control-label">Margin Barang:</label>
            <div class="col-lg-3 input-group">
                <input type="text" name="margin_persen" class="form-control field_persen_setting" onkeyup="komponen_persen_setting(this)" id="margin_setting-persen" value="0">
                <span class="input-group-addon">%</span>
            </div>
        </div>
        <?= form_close() ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="konfirmasi_simpan_setting()"><i class="fa fa-refresh"></i> Set Ulang</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
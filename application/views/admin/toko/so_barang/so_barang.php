<script type="text/javascript">
    var dWidth = $(window).width();
	var dHeight= $(window).height();
	var x = screen.width/2 - dWidth/2;
	var y = screen.height/2 - dHeight/2;
	
	$(function() {
        get_list_so_barang(1);
        $('#bt_reset_anggota').click(function(){
            reset_data_menu();
            get_list_so_barang(1);
        });

        $('.form-control').keyup(function(){
            if($(this).val() !== ''){
                dc_validation_remove(this);
            }            
        });

        $('.form-control').change(function(){
            if($(this).val() !== ''){
                dc_validation_remove(this);
            }            
        });
		
		
    });
	
	
    function reset_data_menu(){
       $('#id, .form-control, .select2-input, #pencarian_barang').val('');
       $('.select2-chosen').html('');
       dc_validation_remove('.form-control');
       dc_validation_remove('.select2-input');
    }

    function get_list_so_barang(p, id_barang) {
        show_ajax_indicator_update();
		 var id = '';
            if (id_barang !== undefined) {
                id = id_barang;
            }
		$.ajax({
            type : 'GET',
            url: '<?= base_url("api/toko/so_barang_list") ?>/page/'+p+'/id/'+id,
            cache: false,
            data: 'pencarian='+$('#pencarian_barang').val(),
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length === 0)) {
                    get_list_so_barang(p-1);
                    return false;
                };
                
                $('#pagination_menu').html(pagination(data.jumlah, data.limit, data.page, 2));
                $('#menu_summary').html(page_summary(data.jumlah, data.data.length, data.limit, data.page));

                $('#table_menu tbody').empty();          
                var str = '';
                $.each(data.data,function(i, v){
                    var highlight = 'odd';
                    if ((i % 2) === 1) {
                        highlight = 'even';
                    };

                    str = '<tr class="'+highlight+'">'+
                            '<td align="center">'+((i+1) + ((data.page - 1) * data.limit))+'</td>'+
                            '<td>'+v.barcode_barang+'</td>'+
							'<td>'+v.nama_barang+'</td>'+
							'<td>'+v.nama_satuan+'</td>'+
							'<td align="center" >'+v.aktif+'</td>'+
							'<td align="center" >'+v.sisa+'</td>'+
							'<td align="center" >'+v.stok_opname+'</td>'+
							'<td align="center" >'+v.selisih+'</td>'+
                        '</tr>';
                    $('#table_menu tbody').append(str);
                });  
				hide_ajax_indicator_update();
                 $('.mypopover').popover({html: true, trigger:'hover'});              
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }
	
	function paging(p){
        get_list_so_barang(p);
    }

</script>

<input type="hidden" name="page_now" id="page_now"/>
<div class="form-toolbar">
    <div class="toolbar-left">
        <?= form_button('reset', '<i class="fa fa-refresh"></i> Reload Data' ,'id=bt_reset_anggota class="btn"')?></li>
    </div>

    <div class="toolbar-right">
       <div class="custom-search">
        <input type="text" class="search-query-white" onkeyup="get_list_so_barang(1)" id="pencarian_barang" placeholder="Pencarian">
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
			<th width="5%" class="left">Satuan</th>
			<th width="10%" align="center" >Status Barang</th>
			<th width="8%" class="center">Stok Sistem</th>
			<th width="8%" class="center">Stok SO</th>
			<th width="8%" class="center">Selisih</th>
        </tr>
            
    </thead>

    <tbody></tbody>
</table>

<div class="page_summary" id="menu_summary"></div>
       
<div id="pagination_menu"></div>

 <script type="text/javascript">
$(function(){
  $('.mypopover').popover();
});
</script>
<script type="text/javascript">
    var dWidth = $(window).width();
	var dHeight= $(window).height();
	var x = screen.width/2 - dWidth/2;
	var y = screen.height/2 - dHeight/2;
	
	$(function() {
        get_list_history_toko(1);
		$('#bt_tambah_anggota').click(function(){
            $('#modal_anggota').modal('show');
            $('#modal_title_menu').html('Tambah Anggota Baru');
            reset_data_menu();
        });
		
		$("#tanggal_lahir").datepicker({
            format: 'dd/mm/yyyy',
            endDate: "1d"
        }).on('changeDate', function(){
            $(this).datepicker('hide');
        });

        $('#bt_reset_anggota').click(function(){
            reset_data_menu();
            get_list_history_toko(1);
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
       $('#id, .form-control, .select2-input, #pencarian_anggota').val('');
       $('.select2-chosen').html('');
       dc_validation_remove('.form-control');
       dc_validation_remove('.select2-input');
    }
	
    function get_list_history_toko(p){
        show_ajax_indicator_update();
		$.ajax({
            type : 'GET',
            url: '<?= base_url("api/toko/history_toko_list") ?>/page/'+p,
            cache: false,
            data: 'pencarian='+$('#pencarian_anggota').val(),
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length === 0)) {
                    get_list_history_toko(p-1);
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
					
					selisih_kas = (parseFloat(v.kas_akhir))-parseFloat(v.kas_awal)-parseFloat(v.total_transaksi);
					
					str = '<tr class="'+highlight+'">'+
                            '<td align="center">'+((i+1) + ((data.page - 1) * data.limit))+'</td>'+
                            '<td align="center">'+v.nama_komputer+'</td>'+
							'<td align="center">'+v.shift+'</td>'+
							'<td>'+((v.tanggal !== null)?datefmysql(v.tanggal):'')+''+v.jam+'</td>'+
							'<td>'+v.create_buka+'</td>'+
                            '<td align=right>'+numberToCurrency(Math.round(v.kas_awal))+'</td>'+
							'<td align=right>'+numberToCurrency(Math.round(v.kas_akhir))+'</td>'+
							'<td align=right>'+format_rupiah(selisih_kas)+'</td>'+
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
        get_list_history_toko(p);
    }

</script>

<input type="hidden" name="page_now" id="page_now"/>
<div class="form-toolbar">
    <div class="toolbar-left">
        <?= form_button('tambah', '<i class="fa fa-search"></i> Cari' ,'id=bt_cari class="btn btn-primary" data-target=".bs-modal-lg"')?>
        <?= form_button('reset', '<i class="fa fa-refresh"></i> Reload Data' ,'id=bt_reset_anggota class="btn"')?></li>
    </div>
    <div class="sisa" style="float: right; font-size: 16px; font-weight: bold; margin-top: 15px;">Total Transaksi Rp. 0</div>
</div>   
<table class="table table-bordered table-stripped table-hover" id="table_menu">
    <thead>
        <tr>
            <th align="center" width="5%" rowspan="2">No.</th>
			<th width="10%" class="center" rowspan="2">ID Komputer</th>
			<th width="10%" class="center" rowspan="2">Shift</th>
            <th width="15%" class="left" rowspan="2">Tanggal Log</th>
			<th width="20%" class="left" rowspan="2">User</th>
			<th colspan="2">Kas Kasir</th>
			<th width="13%" rowspan="2">Selisih Kasir</th>
        </tr>
		<tr>
            <th width="13%">Kas Awal</th>
            <th width="13%">Kas Akhir</th>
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
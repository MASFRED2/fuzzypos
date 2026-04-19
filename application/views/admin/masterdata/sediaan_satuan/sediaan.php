<script type="text/javascript">

    $(function(){
        get_list_sediaan(1); 

        $('#bt_tambah').click(function(){
            $('#sediaan_modal').modal('show');
            $('#modal_title').html('Tambah Sediaan');
            reset_data();
        });      


        $('#bt_reset').click(function(){
            reset_data();
            get_list_sediaan(1);
        });

        $('.form-control').keyup(function(){
            if($(this).val() !== ''){
                dc_validation_remove(this);
            }
        });
    });

  
    function reset_data(){
       $('#id_sediaan, .form-control, #pencarian').val('');
       dc_validation_remove('.form-control');
    }

    function save_data(){
        var stop = false;
        if ($('#sediaan').val() === '') {
            dc_validation('#sediaan', 'Sediaan harus diisi!');
            stop = true;   
        };

        if (stop) {
            return false;
        };

        var update = '';
        if($('#id_sediaan').val() !== ''){
            update = 'id/'+ $('#id_sediaan').val();
        }

        show_ajax_indicator();
        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/masterdata/sediaan") ?>/'+update,
            data: $('#form_sediaan').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#sediaan_modal').modal('hide')
                
                if($('#id_sediaan').val() !== ''){
                    message_edit_success();
                    get_list_sediaan($('#page_now').val());
                }else{
                    message_add_success();
                    get_sediaan(data.id);
                }

                hide_ajax_indicator();
            },
            error: function(e){
                if($('#id_sediaan').val() !== ''){
                    message_edit_failed();
                }else{
                    message_add_failed();
                }

                hide_ajax_indicator();
            }
        });

    }

    function get_sediaan(id){
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/sediaan") ?>/id/'+id,
            cache: false,
            dataType : 'json',
            success: function(data) {                                
                $('#pagination').html('&nbsp;<br/>&nbsp;<br/>');
                $('#sediaan_summary').html(page_summary(1, 1, data.limit, data.page));

                $('#table_sediaan tbody').empty();          
                var str = '<tr class="odd">'+
                            '<td align="center">1</td>'+
                            '<td>'+data.data.nama+'</td>'+
                            '<td align="center" class="aksi">'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="edit_sediaan('+data.data.id+', '+data.page+')"><i class="fa fa-pencil"></i> Edit</button> '+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_sediaan('+data.data.id+', '+data.page+')"><i class="fa fa-trash-o"></i> Hapus</button>'+
                            '</td>'+
                        '</tr>';
                $('#table_sediaan tbody').append(str);
                            
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }

    function get_list_sediaan(p) {
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/sediaan_list") ?>/page/'+p,
            data: 'pencarian='+$('#pencarian').val(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length === 0)) {
                    get_list_sediaan(p-1);
                    return false;
                };
                
                $('#pagination').html(pagination(data.jumlah, data.limit, data.page, 1));
                $('#sediaan_summary').html(page_summary(data.jumlah, data.data.length, data.limit, data.page));

                $('#table_sediaan tbody').empty();          
                var str = '';
                $.each(data.data,function(i, v){
                    var highlight = 'odd';
                    if ((i % 2) === 1) {
                        highlight = 'even';
                    };

                    str = '<tr class="'+highlight+'">'+
                            '<td align="center">'+((i+1) + ((data.page - 1) * data.limit))+'</td>'+
                            '<td>'+v.nama+'</td>'+
                            '<td align="center" class="aksi">'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="edit_sediaan('+v.id+', '+data.page+')"><i class="fa fa-pencil"></i> Edit</button> '+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_sediaan('+v.id+', '+data.page+')"><i class="fa fa-trash-o"></i> Hapus</button>'+
                            '</td>'+
                        '</tr>';
                    $('#table_sediaan tbody').append(str);
                });                
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }

    function edit_sediaan(id, p){
        dc_validation_remove('.form-control');
        $('#page_now').val(p);
        $('#modal_title').html('Edit Sediaan');
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/sediaan") ?>/id/'+id,
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#id_sediaan').val(data.data.id);
                $('#sediaan').val(data.data.nama);
                $('#sediaan_modal').modal('show');
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }

    function delete_sediaan(id, p){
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
                    url: '<?= base_url("api/masterdata/sediaan") ?>/id/'+id,
                    cache: false,
                    dataType : 'json',
                    success: function(data) {
                        get_list_sediaan(p);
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

</script>

<input type="hidden" name="page_now" id="page_now"/>
<div class="form-toolbar">
    <div class="toolbar-left">
        <?= form_button('tambah', '<i class="fa fa-plus"></i> Tambah Sediaan' ,'id=bt_tambah class="btn btn-primary"')?></li>
        <?= form_button('reset', '<i class="fa fa-refresh"></i> Reload Data' ,'id=bt_reset class="btn"')?></li>
    </div>

    <div class="toolbar-right">
       <div class="custom-search">
        <input type="text" class="search-query-white" onkeyup="get_list_sediaan(1)" id="pencarian" placeholder="Pencarian ...">
        <button> <span class="fa fa-search" aria-hidden="true"></span></button>
      </div>
    </div>
</div>  
<table class="table table-bordered table-stripped table-hover" id="table_sediaan">
    <thead>
        <tr>
            <th align="center" width="5%">No.</th>
            <th width="85%" class="left">Nama</th>
            <th align="center" width="10%"></th>
        </tr>
            
    </thead>

    <tbody ></tbody>
</table>

<div class="page_summary" id="sediaan_summary"></div>
       
<div id="pagination"></div>

<div id="sediaan_modal" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="modal_title">Tambah Sediaan</h4>
      </div>
      <div class="modal-body">
        <?= form_open('','id=form_sediaan role=form class=form-horizontal') ?>
        <input name="id" type="hidden" id="id_sediaan"/>
        <div class="form-group">
            <label for="sediaan" class="col-lg-2 control-label">Nama</label>
            <div class="col-lg-10">
              <input type="text" name="sediaan" class="form-control" id="sediaan" placeholder="Nama Sediaan">
              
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

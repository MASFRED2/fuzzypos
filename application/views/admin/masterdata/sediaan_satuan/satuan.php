<script type="text/javascript">

    $(function(){
        get_list_satuan(1); 

        $('#bt_tambah_satuan').click(function(){
            $('#satuan_modal').modal('show');
            $('#modal_title_satuan').html('Tambah Satuan');
            reset_data_satuan();
        });      


        $('#bt_reset_satuan').click(function(){
            reset_data_satuan();
            get_list_satuan(1);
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

  
    function reset_data_satuan(){
       $('#id_satuan, .form-control, #pencarian_satuan').val('');
       dc_validation_remove('.form-control');
    }

    function save_data_satuan(){
        var stop = false;
        if ($('#satuan').val() === '') {
            dc_validation('#satuan', 'Satuan harus diisi!');
            stop = true;   
        };

        if ($('#jenis').val() === '') {
            dc_validation('#jenis', 'Jenis harus dipilih!');
            stop = true;   
        };

        if (stop) {
            return false;
        };

        var update = '';
        if($('#id_satuan').val() !== ''){
            update = 'id/'+ $('#id_satuan').val();
        }

        $.ajax({
            type : 'POST',
            url: '<?= base_url("api/masterdata/satuan") ?>/'+update,
            data: $('#form_satuan').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#satuan_modal').modal('hide')
                
                if($('#id_satuan').val() !== ''){
                    message_edit_success();
                    get_list_satuan($('#page_now_satuan').val());
                }else{
                    message_add_success();
                    get_satuan(data.id);
                }
            },
            error: function(e){
                 if($('#id_satuan').val() !== ''){
                    message_edit_failed();
                }else{
                    message_add_failed();
                }
            }
        });

    }

    function get_satuan(id){
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/satuan") ?>/id/'+id,
            cache: false,
            dataType : 'json',
            success: function(data) {                                
                $('#pagination2').html('&nbsp;<br/>&nbsp;<br/>');
                $('#satuan_summary').html(page_summary(1, 1, data.limit, data.page));

                $('#table_satuan tbody').empty();          
                var str = '<tr class="odd">'+
                            '<td align="center">1</td>'+
                            '<td>'+data.data.nama+'</td>'+
                            '<td>'+data.data.view_on+'</td>'+
                            '<td align="center" class="aksi">'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="edit_satuan('+data.data.id+', '+data.page+')"><i class="fa fa-pencil"></i> Edit</button> '+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_satuan('+data.data.id+', '+data.page+')"><i class="fa fa-trash-o"></i> Hapus</button>'+
                            '</td>'+
                        '</tr>';
                $('#table_satuan tbody').append(str);          
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }

    function get_list_satuan(p) {
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/satuan_list") ?>/page/'+p,
            data: 'pencarian='+$('#pencarian_satuan').val(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length === 0)) {
                    get_list_satuan(p-1);
                    return false;
                };
                
                $('#pagination2').html(pagination(data.jumlah, data.limit, data.page, 2));
                $('#satuan_summary').html(page_summary(data.jumlah, data.data.length, data.limit, data.page));

                $('#table_satuan tbody').empty();          
                var str = '';
                $.each(data.data,function(i, v){
                    var highlight = 'odd';
                    if ((i % 2) === 1) {
                        highlight = 'even';
                    };

                    str = '<tr class="'+highlight+'">'+
                            '<td align="center">'+((i+1) + ((data.page - 1) * data.limit))+'</td>'+
                            '<td>'+v.nama+'</td>'+
                            '<td>'+v.view_on+'</td>'+
                            '<td align="center" class="aksi">'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="edit_satuan('+v.id+', '+data.page+')"><i class="fa fa-pencil"></i> Edit</button> '+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_satuan('+v.id+', '+data.page+')"><i class="fa fa-trash-o"></i> Hapus</button>'+
                            '</td>'+
                        '</tr>';
                    $('#table_satuan tbody').append(str);
                });                
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }

    function edit_satuan(id, p){
        dc_validation_remove('.form-control');
        $('#page_now_satuan').val(p);
        $('#modal_title_satuan').html('Edit Satuan');
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/satuan") ?>/id/'+id,
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#id_satuan').val(data.data.id);
                $('#satuan').val(data.data.nama);
                $('#jenis').val(data.data.view_on);
                $('#satuan_modal').modal('show');
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }

    function delete_satuan(id, p){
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
                    url: '<?= base_url("api/masterdata/satuan") ?>/id/'+id,
                    cache: false,
                    dataType : 'json',
                    success: function(data) {
                        get_list_satuan(p);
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

<input type="hidden" name="page_now_satuan" id="page_now_satuan"/>
<div class="form-toolbar">
    <div class="toolbar-left">
        <?= form_button('tambah', '<i class="fa fa-plus"></i> Tambah Satuan' ,'id=bt_tambah_satuan class="btn btn-primary"')?></li>
        <?= form_button('reset', '<i class="fa fa-refresh"></i> Reload Data' ,'id=bt_reset_satuan class="btn"')?></li>
    </div>

    <div class="toolbar-right">
       <div class="custom-search">
        <input type="text" class="search-query-white" onkeyup="get_list_satuan(1)" id="pencarian_satuan" placeholder="Pencarian ...">
        <button> <span class="fa fa-search" aria-hidden="true"></span></button>
      </div>
    </div>
</div>  
<table class="table table-bordered table-stripped table-hover" id="table_satuan">
    <thead>
        <tr>
            <th align="center" width="5%">No.</th>
            <th width="70%" class="left">Nama</th>
            <th width="15%" class="left">Jenis</th>
            <th align="center" width="10%"></th>
        </tr>
            
    </thead>

    <tbody ></tbody>
</table>

<div class="page_summary" id="satuan_summary"></div>
       
<div id="pagination2"></div>

<div id="satuan_modal" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="modal_title_satuan">Tambah Satuan</h4>
      </div>
      <div class="modal-body">
        <?= form_open('','id=form_satuan role=form class=form-horizontal') ?>
        <input name="id" type="hidden" id="id_satuan"/>
        <div class="form-group">
            <label for="satuan" class="col-lg-2 control-label">Nama</label>
            <div class="col-lg-10">
              <input type="text" name="satuan" class="form-control" id="satuan" placeholder="Nama Satuan">
            </div>
        </div>
        <div class="form-group">
            <label class="col-lg-2 control-label"></label>
            <div class="col-lg-10">
              <?= form_dropdown('jenis', $jenis, array(), 'id=jenis class=form-control') ?>
            </div>
        </div>
        <?= form_close() ?>
      </div>
      <div class="modal-footer">

        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-refresh"></i> Batal</button>
        <button type="button" class="btn btn-primary" onclick="save_data_satuan()"><i class="fa fa-save"></i> Simpan</button>

      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

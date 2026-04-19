<script type="text/javascript">

    $(function(){
        get_list_pabrik(1); 

        $('#bt_tambah').click(function(){
            $('#pabrik_modal').modal('show');
            $('#modal_title').html('Tambah Pabrik');
            reset_data();
        });

        $('#bt_reset').click(function(){
            reset_data();
            get_list_pabrik(1);
        });

        $('.form-control').keyup(function(){
            if($(this).val() !== ''){
                dc_validation_remove(this);
            }
        });
    });

    function reset_data(){
       $('#id, .form-control, #pencarian').val('');
       dc_validation_remove('.form-control');
    }

    function save_data(){
        var stop = false;
        if ($('#pabrik').val() === '') {
            dc_validation('#pabrik', 'pabrik harus diisi!');
            stop = true;   
        };

        if ($('#alamat').val() === '') {
            dc_validation('#alamat', 'Alamat harus diisi!'); 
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
            url: '<?= base_url("api/masterdata/pabrik") ?>/'+update,
            data: $('#formadd').serialize(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#pabrik_modal').modal('hide')
                
                if($('#id').val() !== ''){
                    message_edit_success();
                    get_list_pabrik($('#page_now').val());
                }else{
                    message_add_success();
                    get_pabrik(data.id);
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

    function get_pabrik(id){
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/pabrik") ?>/id/'+id,
            cache: false,
            dataType : 'json',
            success: function(data) {                                
                $('#pagination').html('&nbsp;<br/>&nbsp;<br/>');
                $('.page_summary').html(page_summary(1, 1, data.limit, data.page));

                $('#table_data tbody').empty();          
                var str = '<tr class="odd">'+
                            '<td align="center">1</td>'+
                            '<td class="">'+data.data.nama+'</td>'+
                            '<td>'+data.data.alamat+'</td>'+
                            '<td>'+data.data.email+'</td>'+
                            '<td>'+data.data.telp+'</td>'+
                            '<td align="center" class="aksi">'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="edit_pabrik('+data.data.id+', '+data.page+')"><i class="fa fa-pencil"></i> Edit</button> '+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_pabrik('+data.data.id+', '+data.page+')"><i class="fa fa-trash-o"></i> Hapus</button>'+
                            '</td>'+
                        '</tr>';
                $('#table_data tbody').append(str);
                            
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }

    function get_list_pabrik(p) {
        show_ajax_indicator_update();
		$.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/pabrik_list") ?>/page/'+p,
            data: 'pencarian='+$('#pencarian').val(),
            cache: false,
            dataType : 'json',
            success: function(data) {
                if ((p > 1) & (data.data.length === 0)) {
                    get_list_pabrik(p-1);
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
                            '<td>'+v.alamat+'</td>'+
                            '<td>'+v.email+'</td>'+
                            '<td>'+v.telp+'</td>'+
                            '<td align="center" class="aksi">'+
                                '<button type="button" class="btn btn-default btn-xs" onclick="edit_pabrik('+v.id+', '+data.page+')"><i class="fa fa-pencil"></i> Edit</button> '+
                                '<button type="button" class="btn btn-default btn-xs" onclick="delete_pabrik('+v.id+', '+data.page+')"><i class="fa fa-trash-o"></i> Hapus</button>'+
                            '</td>'+
                        '</tr>';
                    $('#table_data tbody').append(str);
                }); 
				hide_ajax_indicator_update();
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }

    function edit_pabrik(id, p){
        dc_validation_remove('.form-control');
        $('#page_now').val(p);
        $('#modal_title').html('Edit Pabrik');
        $.ajax({
            type : 'GET',
            url: '<?= base_url("api/masterdata/pabrik") ?>/id/'+id,
            cache: false,
            dataType : 'json',
            success: function(data) {
                $('#id').val(data.data.id);
                $('#pabrik').val(data.data.nama);
                $('#alamat').val(data.data.alamat);
                $('#telp').val(data.data.telp);
                $('#email').val(data.data.email);
                $('#pabrik_modal').modal('show');
                
            },
            error: function(e){
                access_failed(e.status);
            }
        });
    }

    function delete_pabrik(id, p){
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
                    url: '<?= base_url("api/masterdata/pabrik") ?>/id/'+id,
                    cache: false,
                    dataType : 'json',
                    success: function(data) {
                        get_list_pabrik(p);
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
        get_list_pabrik(p);
    }
</script>

<input type="hidden" name="page_now" id="page_now"/>
<div class="xs tabls">
<div class="bs-example4" data-example-id="contextual-table">
<div class="form-toolbar">
    <div class="toolbar-left">
        <?= form_button('tambah', '<i class="fa fa-plus"></i> Tambah Pabrik' ,'id=bt_tambah class="btn btn-primary"')?></li>
        <?= form_button('reset', '<i class="fa fa-refresh"></i> Reload Data' ,'id=bt_reset class="btn"')?></li>
    </div>

    <div class="toolbar-right">
       <div class="custom-search">
        <input type="text" class="search-query-white" onkeyup="get_list_pabrik(1)" id="pencarian" placeholder="Pencarian ...">
        <button type="button"><span class="fa fa-search" aria-hidden="true"></span></button>
      </div>
    </div>
</div>  
<table class="table table-bordered table-stripped table-hover" id="table_data">
    <thead>
        <tr>
            <th align="center" width="5%">No.</th>
            <th width="25%" class="left">Nama</th>
            <th width="35%" class="left">Alamat</th>
            <th width="15%" class="left">Email</th>
            <th width="10%" class="left">Telepon</th>
            <th align="center" width="10%"></th>
        </tr>
            
    </thead>

    <tbody ></tbody>
</table>
</br>
<div class="page_summary"></div>
       
<div id="pagination"></div>
</div></div>
<div id="pabrik_modal" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="modal_title">Tambah Pabrik</h4>
      </div>
      <div class="modal-body">
        <?= form_open('','id=formadd role=form class=form-horizontal') ?>
        <input name="id" type="hidden" id="id"/>
        <div class="form-group">
            <label for="pabrik" class="col-lg-2 control-label">Nama</label>
            <div class="col-lg-10">
              <input type="text" name="pabrik" class="form-control" id="pabrik" placeholder="Nama Pabrik">
              
            </div>
        </div>
        <div class="form-group">
            <label for="alamat" class="col-lg-2 control-label">Alamat</label>
            <div class="col-lg-10">
              <textarea name="alamat" class="form-control" id="alamat" placeholder="Alamat"></textarea>

            </div>
        </div>
        <div class="form-group">
            <label for="email" class="col-lg-2 control-label">Email</label>
            <div class="col-lg-10">
              <input type="text" name="email" class="form-control" id="email" placeholder="email">
            </div>
        </div>
        <div class="form-group">
            <label for="telp" class="col-lg-2 control-label">No. Telp</label>
            <div class="col-lg-10">
              <input type="text" name="telp" class="form-control" id="telp" placeholder="no. telepon">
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

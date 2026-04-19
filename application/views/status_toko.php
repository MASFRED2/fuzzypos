<script type="text/javascript">
function validasi(form){
	if (form.kas_awal.value == ""){
	alert("Kas Tidak Boleh Kosong");
	return (false);
	}
return (true);
}
function convertToCurrency(obj){
    	if ($(obj).val() !== '') {
    		var conv = currencyToNumber($(obj).val());
    		$(obj).val(numberToCurrency(conv));
    	}else{
    		$(obj).val(0);
    	}
    }
	
function cek_shift(){
      var shift_now = $('#shift').val();
      $.ajax({
            url: '<?= base_url("app/cek_shift") ?>/'+shift_now,
            dataType: 'json',
            success: function(data) {
                var message = data.message;

                if (data.status === false) {
                  bootbox.dialog({
                    message: message,
                    title: "Informasi",
                    buttons: {
                      batal: {
                        label: '<i class="fa fa-refresh"></i> Sesuaikan dengan shift sekarang',
                        className: "btn-default",
                        callback: function() {
                          $('#shift').val(data.shift);
                        }
                      },
                      hapus: {
                        label: '<i class="fa fa-trash-o"></i>  Lanjutkan',
                        className: "btn-primary",
                        callback: function() {
                          logmein();
                        }
                      }
                    }
                  });

                }else{
                  logmein();
                }
            }
        });
    }
</script>
<div class="pad20A mrg25T">
            <div class="row mrg25T">

                <form action="<?= base_url("api/app/masuk_kas") ?>" class="col-md-4 center-margin form-vertical mrg25T" id="formgroup" method="POST" onSubmit="return validasi(this)">
					<input type="hidden" name="id" id="id" />
                    <div class="ui-dialog modal-dialog mrg25T" id="login-form" style="position: relative !important;">
                        <div class="ui-dialog-titlebar ui-widget-header ui-corner-all ui-helper-clearfix">
                            <span class="ui-dialog-title">Status Kasir</span>
                        </div>
                        <div class="pad20A pad0B ui-dialog-content ui-widget-content">
                            <div class="infobox clearfix infobox-close-wrapper error-bg mrg20B">
                                <p><center><h2><b>Status Kasir Off</b></h2></center></p>
                            </div>
                        
                            <div class="infobox clearfix infobox-close-wrapper success-bg mrg20B">
                                <p><center><i><b>Silahkan buka kasir terlebih dahulu, tekan tombol dibawah ini.</b></i></center></p>
                            </div>
                        </div>
                        <div class="ui-dialog-buttonpane text-center">
                            <button type="submit" class="switch-button btn large primary-bg text-transform-upr font-bold font-size-11 radius-all-4"  switch-target="#login-forgot" switch-parent="#login-form" id="demo-form-valid" title="Buka Kasir">
                                <span class="button-content">
                                    Buka Kasir
                                </span>
                            </button>
                        </div>
                    </div>

                    <div class="ui-dialog mrg15T hide" id="login-forgot" style="position: relative !important;">
                        <div class="ui-dialog-titlebar ui-widget-header ui-corner-all ui-helper-clearfix">
                            <span class="ui-dialog-title">Buka Kasir</span>
                        </div>
                        <div class="pad20A ui-dialog-content ui-widget-content">
                            <div class="form-row">
                                <div class="form-label col-md-2">
                                    <label for="">
                                        Kas Awal :
                                    </label>
                                </div>
                                <div class="form-input col-md-10">
                                    <div class="form-input-icon">
                                        <i class="glyph-icon ui-state-default">Rp</i>
										<input type="text" autofocus="autofocus" name="kas_awal" class="form-control validate_input" autocomplete="off" required="required" id="kas_awal" onkeyup="convertToCurrency(this)">
                                    </div>
                                </div>
								</br>
								<div class="form-label col-md-2">
                                    <label for="">
                                        Shift :
                                    </label>
                                </div>
                                <div class="form-input col-md-10">
                                    <div class="form-input-icon">
                                        <?= form_dropdown('shift', $shift, $shift_now , 'id=shift class="input col-md-12 col-sm-12"') ?>
                                    </div>
                                </div>
								
                            </div>


                        </div>
                        <div class="ui-dialog-buttonpane text-center">
                            <button type="submit" class="btn large primary-bg text-transform-upr font-bold font-size-11 radius-all-4" id="demo-form-valid" title="Simpan">
                                <span class="button-content">
                                    Simpan
                                </span>
                            </button>
                        </div>
                    </div>

                </form>
					
                </form>

            </div>

        </div>
<!DOCTYPE html>
<!--

 .d8888b.  888                       888    
d88P  Y88b 888                       888    Ntar bintitan loh...!
Y88b.      888                       888
 "Y888b.   888888  .d88b.  88888b.   888
    "Y88b. 888    d88""88b 888 "88b  888
      "888 888    888  888 888  888  Y8P
Y88b  d88P Y88b.  Y88..88P 888 d88P     
 "Y8888P"   "Y888  "Y88P"  88888P"   888
                           888              
                           888              
                           888              
-->
<html lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport"/>
        <title>
            Aplikasi SIKAS
        </title>

        <!-- Vendor -->
        <link href="<?= base_url() ?>assets/login2/css/bootstrap.min.css" rel="stylesheet"/>
        <link href="<?= base_url() ?>assets/login2/css/all.min.css" rel="stylesheet"/>
		<link href="<?= base_url() ?>assets/login2/css/icons.css" rel="stylesheet">
        <!--Assets-->
        <link href="<?= base_url() ?>assets/login2/css/login.min.css" rel="stylesheet"/>
        <link href="img/logo.png" rel="shortcut icon"/>
		
		<script src="<?= base_url('assets/js/html5-trunk.js') ?>"></script>
		<script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
		<script src="<?= base_url() ?>assets/js/bootstrap.js"></script>
		<script src="<?= base_url() ?>assets/js/bootbox.js"></script>
		<script type="text/javascript">
			$(function() {
				$('#username').focus();
				localStorage.setItem("dc_menu", '');
				localStorage.setItem("dc_nama_menu", '');
				localStorage.setItem("dc_modul", '');
		
				$('#logmein ').submit(function(){
				logmein();
				});
				$('#password').keydown(function(e) {
					if (e.keyCode === 13) {
						logmein();
					}
				});
			});
		
			
			function logmein() {
				$.ajax({
					url: '<?= base_url("users/logmein") ?>',
					data: $('#logmein').serialize(),
					type: 'POST',
					dataType: 'json',
					success: function(data) {
						if (data.status === true) {
							/*if (data.id_unit === null) {
								open_pilih_unit(); 
								return false;
							}*/
							location.href = '<?= base_url() ?>';
						} else {
							location.reload();
						}
					}
				});
			}
		</script>
    </head>
    <body>
        <div class="main">
            <div class="wrapper">
                <div class="content">
                    <div class="box-container">
                        <div class="box-wrapper">
                            <div class="box-wrapper-again">
                                <div class="box-main">
                                    <div class="box-left">
                                        <div class="box-left-content">

                                        </div>
                                    </div>
                                    <div class="box-right">
                                        <div class="box-right-wrapper">
                                            <div class="box-right-content">
                                                <div class="login-header">
                                                    <div class="login-header-logo"><img src="<?= base_url() ?>assets/img/logo.png" width="180"></div>
                                                    <div class="login-header-text">
                                                        Aplikasi Keuangan<BR>
                                                        <?= strtoupper($sekolah->nama) ?>
                                                    </div>
                                                </div>
                                                <form class="auth-form" id="logmein" method="POST">
                                                    <div class="form-group">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><span class="icon-users"></span></span>
                                                            </div>
                                                            <input type="text" class="form-control" id="username" name="username" autocomplete="off" placeholder="Username">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><span class="icon-lock"></span></span>
                                                            </div>
                                                            <input type="password" class="form-control" id="password" name="password" autocomplete="off" placeholder="Password">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div style="text-align: right">
                                                            <input type="button" class="btn btn-md btn-primary" onclick="logmein();" value="Login" />
                                                        </div>
                                                    </div>
                                                    <br>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            var baseURL = '/';
            var uniqueID = 'f238316e788fe02d44892d9d4c615509';
        </script>
        <!-- Vendor -->
        <script src="<?= base_url() ?>assets/login2/js/jquery-3.2.1.min.js"></script>
        <script src="<?= base_url() ?>assets/login2/js/jquery.form.min.js"></script>
        <script src="<?= base_url() ?>assets/login2/js/bootstrap.min.js"></script>
        <script src="<?= base_url() ?>assets/login2/js/popper.min.js"></script>
        <!-- Assets -->
        <script src="<?= base_url() ?>assets/login2/js/login.min.js"></script>
    </body>
</html>

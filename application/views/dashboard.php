<!DOCTYPE html>
<!--

 .d8888b.  888                       888    
d88P  Y88b 888                       888    Ini adalah fitur browser yang ditujukan 
Y88b.      888                       888    untuk pengembang. Jika anda ingin mengintip 
 "Y888b.   888888  .d88b.  88888b.   888    script yang ada, lebih baik anda menghubungi 
    "Y88b. 888    d88""88b 888 "88b  888    pengembang...!  
      "888 888    888  888 888  888  Y8P
Y88b  d88P Y88b.  Y88..88P 888 d88P     
 "Y8888P"   "Y888  "Y88P"  88888P"   888
                           888              
                           888              
                           888              
-->
    <html>
    <head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title>POS Kasir</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
		<!-- Favicons -->
		<link rel="apple-touch-icon-precomposed" sizes="144x144" href="<?= base_url() ?>assets/template/images/icons/apple-touch-icon-144-precomposed.png">
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="<?= base_url() ?>assets/template/images/icons/apple-touch-icon-114-precomposed.png">
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="<?= base_url() ?>assets/template/images/icons/apple-touch-icon-72-precomposed.png">
        <link rel="apple-touch-icon-precomposed" href="<?= base_url() ?>assets/template/images/icons/apple-touch-icon-57-precomposed.png">
        <link rel="shortcut icon" href="<?= base_url() ?>assets/template/images/icons/">

        <!--[if lt IE 9]>
          <script src="assets/js/minified/core/html5shiv.min.js"></script>
          <script src="assets/js/minified/core/respond.min.js"></script>
        <![endif]-->

        <!-- AgileUI CSS Core -->
		
		<!-- Bootstrap CSS -->
		<link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/template/css/minified/aui-production.min.css">

        <link id="layout-theme" rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/template/themes/minified/agileui/color-schemes/layouts/default.min.css">
        <link id="elements-theme" rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/template/themes/minified/agileui/color-schemes/elements/default.min.css">

        <!-- AgileUI Responsive -->

        <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/template/themes/minified/agileui/responsive.min.css">
		<link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/template/themes/minified/agileui/animations.min.css">

		<link href="<?= base_url() ?>assets/css/all.css" rel="stylesheet">
		<script src="<?= base_url() ?>assets/js/jquery.min.js"></script>
		<script src="<?= base_url() ?>assets/js/bootstrap.min.js"></script>
		<script src="<?= base_url() ?>assets/js/bootstrap-datepicker.js"></script>
		<script src="<?= base_url() ?>assets/js/bootstrap-modal.js"></script>
		<script src="<?= base_url() ?>assets/js/bootstrap-modalmanager.js"></script>
		<script src="<?= base_url() ?>assets/js/jquery.multilevelpushmenu.js"></script>
		<script src="<?= base_url() ?>assets/js/bootbox.js"></script>
		<script src="<?= base_url() ?>assets/js/library.js"></script>
		<script src="<?= base_url() ?>assets/js/select2.js"></script>
		<script src="<?= base_url() ?>assets/js/jquery.nicescroll.js"></script>
		<script src="<?= base_url() ?>assets/js/jquery.blockUI.js"></script>
		<script src="<?= base_url() ?>assets/js/jquery.treetable.js"></script>
		<script src="<?= base_url() ?>assets/pnotify/jquery.pnotify.min.js"></script>
		<script src="<?= base_url() ?>assets/js/tools.min.js"></script>
		<script src="<?= base_url() ?>assets/js/app.min.js"></script>
		<script src="<?= base_url() ?>assets/highchart/highcharts.js"></script>
		<script src="<?= base_url() ?>assets/js/shortcut.js"></script>
	<script type="text/javascript">
        var dWidth = $(window).width();
        var dHeight= $(window).height();
        var x = screen.width/2 - dWidth/2;
        var y = screen.height/2 - dHeight/2;
		
		$(function() {
			$(".navbar-expand-toggle").click(function() {
				$(".app-container").toggleClass("expanded");
				return $(".navbar-expand-toggle").toggleClass("fa-rotate-90");
			});
			return $(".navbar-right-expand-toggle").click(function() {
				$(".navbar-right").toggleClass("expanded");
				return $(".navbar-right-expand-toggle").toggleClass("fa-rotate-90");
			});
		});
        
        function show_ajax_indicator(){
          $('body').block({ 
                message: '<span><img src="<?= base_url() ?>assets/img/rolling.gif" /> Loading ...</span>', 
                css: { 
                    border: '1px solid #ccc',
                    padding: '10px 5px 5px 5px',
                    backgroundColor: '#f4f4f4', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: 1, 
                    width: '70px',
                    color: '#666'
                }
            }); 
        }
		
		function show_ajax_indicator_update(){
          $('body').block({ 
                message: '<span><img src="<?= base_url() ?>assets/img/rolling.gif" /> Loading ...</span>', 
                css: { 
                    border: '1px solid #ccc',
                    padding: '10px 5px 5px 5px',
                    backgroundColor: '#f4f4f4', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: 1, 
                    width: '70px',
                    color: '#666'
                }
            });
        }
		
		function blinker() {
		$('.blink_me').fadeOut(500);
		$('.blink_me').fadeIn(500);
		}
		setInterval(blinker, 1000);
		
        function show_ajax_indicator_with_message(msg){
          $('body').block({ 
                message: '<span><img src="<?= base_url() ?>assets/img/rolling.gif" /> '+msg+'</span>', 
                css: { 
                    border: '1px solid #ccc',
                    padding: '10px 5px 5px 5px',
                    backgroundColor: '#f4f4f4', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: 1, 
                    width: '70px',
                    color: '#666'
                }
            }); 
        }

        function hide_ajax_indicator(){
            $('body').unblock(); 
        }

		function hide_ajax_indicator_update(){
            $('body').unblock(); 
        }
		
        $(function(){
            $(window).bind("load", function(){
               //$("#load-notification").niceScroll({touchbehavior:true,cursorcolor:"#fff",cursoropacitymax:1,cursorwidth:2,cursorborder:"2px solid #fff",cursorborderradius:"0px",background:"#fff",autohidemode:"scroll"}).cursor.css({"background-image":"url(<?= base_url('assets/img/brillant.png') ?>)"}); 
            });
            $('body').ajaxError(function(e, jqxhr, settings, exception) {
                var url = settings.url;
                var res = jqxhr.responseText;
                var status = jqxhr.statusText;
                var status_code = jqxhr.status;
                var menu = localStorage.getItem("dc_nama_menu");
                //console.log($(res).find('body'));

                $.each( $.parseHTML(res), function( i, el ) {
                  if (el.nodeName == 'DIV') {
                    res = $(el).html();
                  };
                  
                });

                
                   
            });

            $('#menu').multilevelpushmenu({ 
              containersToPush: [$( '#pushobj' )],
              backText: 'Kembali'
            });

             

            if (localStorage.getItem("dc_modul") !== '') {
              $('#menu').multilevelpushmenu('expand', localStorage.getItem("dc_modul"));
            };
            

            if ('<?= $active ?>' == '') {
              localStorage.setItem("dc_menu",'');
              localStorage.setItem("dc_nama_menu", '');
              localStorage.setItem("dc_modul", '');
            };
            

            var height = $(window).height();
            $('.dashboard-wrapper').css('min-height',height-55+ 'px');
            var dc_menu = localStorage.getItem("dc_menu");
            var dc_nama_menu = localStorage.getItem("dc_nama_menu");
            if(dc_nama_menu !== ''){
              set_title_page(dc_nama_menu);
            }else{
              //set_title_page('');
            }
            if (dc_menu !== '') {
                $.ajax({
                    url:dc_menu,
                    data: '',
                    cache: false,
                    success: function(data) {
                        $('#main_content').empty();
                        $('#main_content').html(data);                        
                    }
                });
            }
        });

        function load_modul(url){
            localStorage.setItem("dc_menu",'');
            localStorage.setItem("dc_nama_menu", '');
            location.href = url;            
        }

        function gotohome(){
          localStorage.setItem("dc_modul", '');
          location.href = '<?= base_url() ?>';
        }

        function load_menu(url,nama_modul, modul, menu) {
            localStorage.setItem("dc_menu", '<?= base_url("'+url+'") ?>');
            localStorage.setItem("dc_nama_menu", menu);
            localStorage.setItem("dc_modul", nama_modul);
            set_title_page(menu);
            if (modul != '') {
                // Pindah modul
                modul = modul.replace(' ','');
                modul = modul.replace(' ','');
                location.href = '<?= base_url("'+modul+'") ?>';
            }else{
                $.ajax({
                    url:'<?= base_url("'+url+'") ?>',
                    data: '',
                    cache: false,
                    success: function(data) {
                        //$('form').remove();
                        $('#main_content').empty();
                        $('#main_content').html(data);                        
                    }
                });
            }

        }

        function set_title_page(menu){
          $('#title_menu').html(strip(menu));
          $('#breadcumb_menu').html("/ "+strip(menu)+"");
        }

        function tutup_kasir(){
           $.ajax({
              url:'<?= base_url("app/tutup_kasir") ?>',
              cache: false,
              success: function(data) {
                  //$('form').remove();
                  $('#breadcumb_menu').html('')
                  $('#title_menu, #modul_aktif').html('Ganti Password');
                  $('#main_content').empty();
                  $('#main_content').html(data);                        
              }
          });
        }
        
        function first_load() {
            $('#load-notification').html('');
            load_notification(1);
        }
        
        function load_notification(even) {
            var offset = $('.listing').length;
            $.ajax({
                type: 'GET',
                url: '<?= base_url('app/get_notification') ?>',
                data: 'offset='+offset+'&event='+even,
                dataType: 'json',
                cache: true,
                success: function(data) {
                    if (data.length > 0) {
                        $('.extend').remove();
                        $.each(data, function(i, v) {
                            var color = '#fff';
                            if (v.dibaca === '1') {
                                color = '#999';
                            }
                            var str = '<li class="listing">'+
                                '<div class="summary">'+
                                    '<span class="fa fa-building-o"></span> <span class="fs1" aria-hidden="true" data-icon="&#xe042;" style="color: '+color+'">'+v.keterangan+'<div><small><i>'+datetimefmysql(v.waktu)+'</i></small></div></span>'+
                                '</div>'+
                            '</li>';
                            $('#load-notification').append(str);
                        });

                        var last = '<li class="extend" id="loadmore" onclick="load_notification(2);">Load more ...</li>';
                        $('#load-notification').append(last);
                    } else {
                        var str = '<li class="listing">'+
                                '<div class="summary">'+
                                    '<span class="fs1" aria-hidden="true" data-icon="&#xe042;"><i>Notification empty ...</i></div></span>'+
                                '</div>'+
                            '</li>';
                            $('#load-notification').html(str);
                    }
                }
            });
        }
		
    </script>
</head>
    <body class="fixed-sidebar fixed-header">
        
        <div id="page-wrapper" class="demo-example">
			<div id="page-sidebar">
                <div id="header-logo">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="glyph-icon icon-shopping-cart"></i> &nbsp;<b>TOKO FUZZA MART</b>
				</div>
			</div>
			<div id="page-main">

                <div id="page-main-wrapper">
				
                    <div id="page-header" class="clearfix">
                        <div id="page-header-wrapper" class="clearfix">
								<?php 
									$jumlah_pending = $this->m_app->get_data_jumlah_pending()->result();
									foreach ($jumlah_pending as $val) { 
									$jumlah_pending = $val->jumlah_produk_pending;
									}
									
									if ($jumlah_pending > 0) {
								?>
								<div class="button-group dropdown">
									<a class="btn white-modal-80 tooltip-button" data-placement="bottom" href="#" title="Copyright &copy; 2020, All Rights Reserved powered by Digti">
										<span class="button-content text-center float-none font-size-10 text-transform-upr">
											<font color="yellow"><i class="blink_me"><?php echo "$jumlah_pending"; ?> Item Pending Penjualan</i></font>
										</span>
									</a>
								</div>
								<?php
									} else {
								?>
								<div class="button-group dropdown">
									<a class="btn white-modal-80 tooltip-button" data-placement="bottom" href="#" title="Copyright &copy; 2020, All Rights Reserved powered by Digti">
										<span class="button-content text-center float-none font-size-11">
											APLIKASI TWOKO V.2.0
										</span>
									</a>
								</div>
								<?php
									}
								?>
                            <div class="top-icon-bar dropdown">
                                
								<a href="javascript:;" title="" class="user-ico clearfix" data-toggle="dropdown">
                                    <img width="36" src="assets/avatar/p.png" alt="">
                                    <span>Kasir Toko</span>
                                    <i class="glyph-icon icon-chevron-down"></i>
                                </a>
                                <ul class="dropdown-menu float-right">
                                    <li>
                                        <a class="font-orange" href="<?= base_url('admin') ?>" title="">
                                            <i class="glyph-icon icon-flag mrg5R"></i>
                                            Admin
                                        </a>
                                    </li>
                                    <li class="divider"></li>
                                    
                                </ul>
                            </div>
                            
                        </div>
                    </div><!-- #page-header -->
					</br></br>
                    <div id="page-content">
					<div id="main_content">
                       <?php $this->load->view('home_page') ?>
                    </div>
                	</div><!-- #page-content -->
	            </div><!-- #page-main -->
            </div><!-- #page-main-wrapper -->
        </div><!-- #page-wrapper -->

    </body>
</html>

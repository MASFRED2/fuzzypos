<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, maximum-scale=1">
<title>APLIKASI TWOKO</title>
<link href="<?= base_url() ?>assets/template_admin/css/all.css" rel="stylesheet">
<link href="<?= base_url() ?>assets/template_admin/css/clockpicker.css" rel="stylesheet">
<link href="<?= base_url() ?>assets/template_admin/css/bootstrap-clockpicker.min.css" rel="stylesheet">
<link href="<?= base_url('assets/template_admin/template/css/londinium-theme.css') ?>" rel="stylesheet" type="text/css">
<link href="<?= base_url('assets/template_admin/template/css/styles.css') ?>" rel="stylesheet" type="text/css">
<link href="<?= base_url('assets/template_admin/template/css/icons.css') ?>" rel="stylesheet" type="text/css">

	<script src="<?= base_url() ?>assets/template_admin/js/jquery.min.js"></script>
	<script src="<?= base_url() ?>assets/template_admin/js/jquery-ui.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/charts/sparkline.min.js"></script>

	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/uniform.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/inputmask.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/autosize.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/inputlimit.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/listbox.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/multiselect.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/validate.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/tags.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/switch.min.js"></script>
	
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/uploader/plupload.full.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/uploader/plupload.queue.min.js"></script>
	
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/wysihtml5/wysihtml5.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/forms/wysihtml5/toolbar.js"></script>
	
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/interface/daterangepicker.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/interface/fancybox.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/interface/moment.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/interface/jgrowl.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/interface/datatables.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/interface/colorpicker.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/interface/fullcalendar.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/plugins/interface/timepicker.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/bootstrap.min.js"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/template/js/application.js"></script>
	<script src="<?= base_url() ?>assets/template_admin/js/bootstrap-datepicker.js"></script>
    <script src="<?= base_url() ?>assets/template_admin/js/bootstrap-modal.js"></script>
    <script src="<?= base_url() ?>assets/template_admin/js/bootstrap-modalmanager.js"></script>
	<script src="<?= base_url() ?>assets/template_admin/js/jquery.multilevelpushmenu.js"></script>
    <script src="<?= base_url() ?>assets/template_admin/js/bootbox.js"></script>
    <script src="<?= base_url() ?>assets/template_admin/js/library.js"></script>
    <script src="<?= base_url() ?>assets/template_admin/js/select2.js"></script>
    <script src="<?= base_url() ?>assets/template_admin/js/jquery.nicescroll.js"></script>
    <script src="<?= base_url() ?>assets/template_admin/js/jquery.blockUI.js"></script>
    <script src="<?= base_url() ?>assets/template_admin/js/jquery.treetable.js"></script>
    <script src="<?= base_url() ?>assets/template_admin/js/currency.js"></script>
    <script src="<?= base_url('assets/template_admin/pnotify/jquery.pnotify.min.js') ?>"></script>
    <script src="<?= base_url('assets/template_admin/js/tools.min.js') ?>"></script>
    <script src="<?= base_url('assets/template_admin/js/app.min.js') ?>"></script>
    <script src="<?= base_url('assets/template_admin/highchart/highcharts.js') ?>"></script>
	<script type="text/javascript" src="<?= base_url() ?>assets/template_admin/js/clockpicker.js"></script>
	<script src="<?= base_url('assets/template_admin/sweetalert/sweetalert.min.js') ?>"></script>
	
	<script type="text/javascript">
        
		
		var dWidth = $(window).width();
        var dHeight= $(window).height();
        var x = screen.width/2 - dWidth/2;
        var y = screen.height/2 - dHeight/2;
        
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
                    width: 'auto',
                    color: '#000' 
                } 
            }); 
        }

        function hide_ajax_indicator(){
            $('body').unblock(); 
        }


        $(function(){
            $(window).bind("load", function(){
               $("#load-notification").niceScroll({touchbehavior:true,cursorcolor:"#fff",cursoropacitymax:1,cursorwidth:2,cursorborder:"2px solid #fff",cursorborderradius:"0px",background:"#fff",autohidemode:"scroll"}).cursor.css({"background-image":"url(<?= base_url('assets/img/brillant.png') ?>)"}); 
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

                if(status_code === 401){
                  // un authoized
                  bootbox.dialog({
                    message: "Status Toko Belum Buka, silahkan buka toko.",
                    title: "Status Toko",
                    buttons: {
                      ok: {
                        label: '<i class="fa fa-check"></i> OK',
                        className: "btn-primary",
                        callback: function() {
                          location.href = '<?= base_url() ?>';
                        }
                      }
                    }
                  });
                  return false;
                }

                if (status_code !== 404) {

                    $.ajax({
                      type : 'POST',
                      url: '<?= base_url("api/sistem/log") ?>',               
                      data: "url="+url+"&response="+res+"&status="+status+"&menu="+menu,
                      cache: false,
                      success: function(data) {
                         // location.reload();
                      }
                  }); 
                }else{
                 // message_custom('info', 'Informase', 'Data tidak ditemukan','');
                }
                   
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
          $('#breadcumb_menu').html(" / <font style='color: red;'>"+strip(menu)+"</font>");
        }

        function ganti_sandi_prh(){
           $.ajax({
              url:'<?= base_url("app/ganti_sandi_prh") ?>',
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
<body>

	<!-- Navbar -->
	<div class="navbar navbar-inverse navbar-fixed-top" role="navigation">
		<div class="navbar-header">
			<a class="navbar-brand" align="center" href="<?= base_url('admin') ?>">TOKO FUZZA MART</a>
			<a class="sidebar-toggle"><i class="icon-paragraph-justify2"></i></a>
			<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-icons">
				<span class="sr-only">Toggle navbar</span>
				<i class="icon-grid3"></i>
			</button>
			<button type="button" class="navbar-toggle offcanvas">
				<span class="sr-only">Toggle navigation</span>
				<i class="icon-paragraph-justify2"></i>
			</button>
		</div>
		
		<ul class="nav navbar-nav navbar-right collapse" id="navbar-icons">
			<li>
				<a data-toggle="dropdown" onclick="gotohome();" class="dropdown-toggle">
					<i class="icon-basket2"> </i>
				</a>
			</li>
			
			<li class="user dropdown">
				<a class="dropdown-toggle" data-toggle="dropdown">
						<img src="<?= base_url() ?>assets/img/ava_default/male.jpg" alt="Male"/>
						<span>Kasir</span>
				</a>
			</li>
		</ul>
	</div>
	<!-- /navbar -->


	<!-- Page container -->
 	<div class="page-container">


		<!-- Sidebar -->
		<div class="sidebar">
			<div class="sidebar-content">

				<!-- User dropdown -->
				<div class="user-menu dropdown">
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">
						<img src="<?= base_url() ?>assets/img/ava_default/male.jpg" alt="Male"/>
						<div class="user-info">
							Fuzza Mart <span>Kasir</span>
						</div>
					</a>
					<div class="popup dropdown-menu dropdown-menu-right">
					    <div class="thumbnail">
					    	<div class="thumb">
								<img src="<?= base_url() ?>assets/img/ava_default/male.jpg" alt="Male"/>
						    </div>
					    
					    	<div class="caption text-center">
					    		<h6>Fuzza Mart <small>Kasir</small></h6>
					    	</div>
				    	</div>
					</div>
				</div>
				<!-- /user dropdown -->


				<!-- Main navigation -->
				<ul class="navigation">
					<li><a href="<?= base_url('admin') ?>"><span>Dashboard</span> <i class="icon-home2"></i></a></li>
					<?php foreach ($module as $key => $mod) {
                            $activ = "";
                            $modul = "";
                            $current = "";

                            if($active == $mod->nama){
                                $activ = '';


                                    }else{
                                        $modul = $mod->controller;
                                    }
                                    $privileges = $this->m_app->get_data_privileges($mod->id);
                                    $module_url = str_replace(' ', '', strtolower($mod->nama));
                                ?>
                                <li <?php if ($active === $mod->nama){?> class="active" <?php } ?>>
									<a href="<?= $module_url ?>"><span><?= $mod->nama ?></span> <i class="<?= $mod->icon ?>"></i></a>
                                    <ul>
                                        <?php 
                                        if(sizeof($privileges) > 0) { 
                                            foreach ($privileges as $key2 => $value2) { ?>
                                                <li><a onclick="load_menu('<?= $value2->url ?>', '<?= $mod->nama ?>','<?= $modul ?>', '<?= $value2->menu ?>'); return false;"><?= $value2->menu ?></a></li>
                                            <?php } 
                                        } ?>
                                    </ul>
                                </li>
                                <?php } ?>
				</ul>
				<!-- /main navigation -->
				
			</div>
		</div>
		<!-- /sidebar -->


		<!-- Page content -->
	 	<div class="page-content">


			<!-- Page header -->
			<div class="page-header">
				<div class="page-title">
					<h3><span id="title_menu"><?= $title ?></span>
						<small>Home / <?= $active ?> <span id="breadcumb_menu"></span></small>
					</h3>
				</div>

				
			</div>
			<!-- /page header -->

            <!-- Questions and contact -->
            <div id="main_content">
				<?php $this->load->view('admin/home_admin') ?>
			</div>
            <!-- /questions and contact -->

	        <!-- Footer -->
	        <div class="footer clearfix">
				<div class="pull-left">TWOKO &copy; 2020. Application by <a href="http://digti.id/">Digti</a></div>
				<div class="pull-right">Application Version 2.0</div>
			</div>
	        <!-- /footer -->


		</div>
		<!-- /page content -->


	</div>
	<!-- /page container -->

</body>
</html>
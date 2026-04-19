<script type="text/javascript">
    var number = 1;
    var key = 1;
    var tipe = ['success', 'info', 'notice', 'error'];
    var interval = '';
    var set_screen = '';
    $(function(){
        $('body').keyup(function(){
            key = 1;
            number = 1;
            clearInterval(set_screen);
        });
        //play();
    });

    function play(){
        setInterval( function(){
            key++;
            if (key == 15) {
                screen_saver();
                clearInterval(this);
            };
        }, 1000);
    }

    function screen_saver(){
        set_screen = setInterval( function(){
            message_custom(tipe[getRandomInt(0, 3)], number++, '' , '');
        }, 200);
    }

    function getRandomInt(min, max) {
        return Math.floor(Math.random() * (max - min + 1)) + min;
    }
</script>

<div class="col-xs-12">
	<div align="center">
		<div id="penjualan_chart"></div>
	</div>
</div>
<br/>

<br/><br/><br/>
<script type="text/javascript">
	$(function(){
		reload_all_graph();
	});
    
    function reload_all_graph() {
        get_data_series('app/get_data_penjualan','konsumen');
    }

    function get_data_series(url, chart){
        show_ajax_indicator();
        $.ajax({
            url: '<?= base_url("'+url+'") ?>',
            dataType: 'json',
            success: function(data) {
                if (chart === 'konsumen') {
                     draw_spline_chart('#penjualan_chart',data);
                }
                hide_ajax_indicator();
            }
        });
    }
    
    function draw_bar_chart(div, data){
        $(div).highcharts({
            chart: {
                type: 'bar'
            },
            exporting: {
                enabled: false
            },
            title: {
                text: data.title
            },
            xAxis: {
                categories: data.nama
            },
            yAxis: {
                title: {
                    text: 'Jumlah'
                }
            },
            series: [{
                name : 'Jumlah Konsumen',
                data: data.jumlah
            }]
        });
    }
    


    function draw_spline_chart(div,data){
       $(div).highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            exporting: {
                enabled: false
            },
            xAxis: {
                categories: data.tanggal
            },
            yAxis:{
                title: {
                    text: 'Jumlah'
                }
            },
            title: {
                text: data.title
            },
            tooltip: {
                pointFormat: '{point.y} Konsumen'
            },
            series: data.data
        });

    }
</script>
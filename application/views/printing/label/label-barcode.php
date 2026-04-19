<script src="<?= base_url() ?>assets/js/jquery.min.js"></script>
<script src="<?= base_url() ?>assets/js/jquery-barcode-2.0.2.min.js"></script>
<link rel="stylesheet" href="<?= base_url('assets/css/printing/printing-barcode.css') ?>" />


<title><?= $title ?></title>

<body onload="cetak()">
	<div class='page'>

<?php foreach ($produk as $key => $value): ?>
<script type="text/javascript">
    $(function(){
        $("#barcode<?= $value->id_barcode ?>").barcode("<?= $value->barcode_produk ?>", "code128",{barWidth:1, barHeight:30});
    });
</script>
<div style="width: 110%; background-color: ; padding-top: ;">
	<div style="width: 160px; height: 57px; float: left; margin-bottom: 0px 0px   ; background-color: ; border-bottom: 0px;">
		<table border="0" style="width: 50px; height: ; border: 0px dashed black; float: center;" cellpadding="0">
			<tr>
				<td style="text-align: center; color: #000; font-size: 12px;">
					<div id="barcode<?= $value->id_barcode ?>" style="margin-right: 8px;"></div>
				</td>
			</tr>
			
		</table>
	</div>
</div>
<?php endforeach;?>
	
	</div>
<!-- ------------------------------------------------------------------------Batas Halaman 1------------------------------------------------------------------------------------ -->		

<!-- ------------------------------------------------------------------------Batas Halaman 2------------------------------------------------------------------------------------ -->		
		<style>
			.kartu td {
				font-size:11px;
			}
			.kartu tr td:first-child {
				padding-left:10px;
			}
		</style>
	
	<script>
		$('.rekap-grid').find('td').each(function(){
			if($(this).html() == '0'){
				$(this).html('');
			}
		});
	</script>
</body>

<link rel="stylesheet" href="<?= base_url('assets/css/printing/printing-A4-kertas-label.css') ?>" />

<title><?= $title ?></title>

<body onload="cetak()">
	<div class='page'>

<?php foreach ($produk as $key => $value): ?>
<div style="width: 800px; background-color: ; padding-top: ;">
	<div style="width: 320px; height: 150px; float: left; margin-bottom: 0px 0px   ; background-color: ; border-bottom: 1px;">
		<table border="0" style="width: 310px; height: ; border: 1px dashed black; float: left;" cellpadding="0">
			<tr>
				<td style="background-color: #FFF; border: 1px dashed black; font-weight: bold; color: #000; font-size: 14px; text-align: center; padding: -10px; text-transform:uppercase;">
					<?= $value->nama_barang ?>				
				</td>
			</tr>
			<tr>
				<td style="text-align: center; color: #000; font-weight: bold; font-size: 32px;">
					<?php
						if ($value->harga_diskon > '0') {
					?>
					<span style='text-decoration:line-through;color:red; font-size: 18px;'>Rp <?= rupiah($value->harga_jual) ?></span>&nbsp;&nbsp; Rp <?= rupiah($value->harga_jual_diskon) ?>
					<?php
						} else {
					?>
						Rp <?= rupiah($value->harga_jual) ?>
					<?php
						}
					?>
				</td>
			</tr>
			<tr>
				<td style="font-weight: bold; font-size: 16px; color: white; border-top: 2px dashed black;">
					<div style="float: left; width: 60%; text-align: center;">
						<table border="0" cellpadding="0" cellspacing="0" style="font-size: 10px;">
							<tr>	
								<td style="width: 35%;">Barcode</td>
								<td>:</td>
								<td style="width: 65%;"><i><b><?= $value->barcode_barang ?></b></i></td>
							</tr>
							<tr>	
								<td>Tgl</td>
								<td>:</td>
								<td><i><b><?= indo_tgl(date('Y-m-d')) ?></b></i></td>
							</tr>
							<?php
								if ($value->harga_diskon > '0') {
							?>
							<tr style='color:red;'>	
								<td>Batas Promo</td>
								<td>:</td>
								<td><i><b><?= indo_tgl($value->batas_diskon) ?></b></i></td>
							</tr>
							<?php
								} else {
							?>
							<tr>	
								<td>-</td>
								<td></td>
								<td></td>
							</tr>
							<?php
								}
							?>
						</table>
					</div> 
					<div style="background-colorr: #FFF; float: right; width: 40%; height: 100%; text-align: center; padding: 8px 0px 2px 0px; color: #000; font-size: 11px;">
						FUZZA MART<br>
					<font style="color: #000; font-size: 8px; margin-left: 0px; text-align: left;">- Harga Makin Bersahabat -</font><br>
					</div>
					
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
<!DOCTYPE html>
<link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/print-struk.css') ?>" />
<script type="text/javascript">
function cetak() {  		
    window.print();
	window.close();
}
</script>
<div class="space">
<body onload="cetak();">
<div class="brandstruk">
	<div class="atas">
    <table style="border-bottom: 1px solid #000;" width="100%">
        <tr>
            <td align="center" rowspan="4"><table style="height: 50px;" width="100%;"><tr><td align="center"><img src="<?= base_url('assets/img/logo.png') ?>" width="60px" height="50px" /></td></tr></table></td>
        </tr>
		<tr><td align="left" style="text-transform: uppercase; font-size: 20px;"><?= $title_kop ?></td> </tr>
        <tr><td align="left" style="font-size: 13px;"><?= $title_alamat ?>, <?= $title_prov ?></td> </tr>
    </table>
    <table width="100%" style="border-bottom: 1px solid #000;">
        <tr><td width="30%">No.Struk</td><td width="70%">: <?= $transaksi->no_transaksi ?></td></tr>
        <tr><td>Tanggal</td><td>: <?= datetimefmysql($transaksi->tanggal) ?></td></tr>
    </table>
	<?php 
            $SUBTOTAL = 0;
			$POTONGAN = 0;
			$BAYAR = 0;
			$KEMBALIAN = 0;
			$GRAND_SUBTOTAL = 0;
			$GRAND_POTONGAN = 0;
            $TOTAL = 0;
        ?>
    <?php foreach ($struk as $key => $lay):?>
            <?php
                if ($lay->item_struk < 1) {
                    continue;
                }
            ?>
    <table width="100%" style="border-bottom: 1px solid #000;">
	<?php $subtotal = 0; ?>
	<?php $potongan = 0; ?>
	<?php $bayar = 0; ?>
	<?php $kembali = 0; ?>
	<?php foreach ($lay->billing_struk as $key0 => $billing_struk):?>
      <?php foreach ($billing_struk->detail as $key => $value):?>
        <tr>
            <td colspan="4"><?= $value->nama_barang ?></td>
        </tr>
		<tr>
            <?php
				if ($value->satuan_manual == '0') {
			?>
			<td align="center"><?= $value->jumlah ?> <?= $value->nama_satuan ?></td>
            <td align="right"><?= rupiah($value->harga_jual) ?></td>
            <td align="right"><?= rupiah($value->harga_diskon) ?></td>
			<td align="right"><?= rupiah($value->sub_total) ?></td>
			<?php
				} else {
			?>
			<td align="center"><?= $value->satuan_manual ?></td>
            <td align="right"><?= rupiah($value->total_harga_manual) ?></td>
            <td align="right"><?= rupiah($value->harga_diskon) ?></td>
			<td align="right"><?= rupiah($value->sum_total_harga_manual) ?></td>
			<?php
				}
			?>
        </tr>
		<?php
		if ($value->harga_potongan == 0) {
		?>
		
		<?php
				} else {
		?>
		<tr>
            <td align="right"><i>Disc</i></td>
			<td align="center"></td>
			<td align="right"></td>
            <td align="right"><i><?= rupiah($value->harga_potongan) ?>-</i></td>
        </tr>
		<?php
				}
		?>
		
		<?php endforeach; ?>
		<?php endforeach; ?>
    </table>
    <?php 
       foreach ($billing_struk->detail as $key => $value) $subtotal += $value->sub_total; 
    ?>
	<?php 
       foreach ($billing_struk->detail as $key => $value) $potongan += $value->harga_potongan; 
    ?>
	<?php 
       $bayar = $transaksi->serah_uang; 
	   $kembali = $transaksi->kembalian; 
    ?>
    <table width="100%">
    <?php $SUBTOTAL = $subtotal; $subtotal = 0; $POTONGAN = $potongan; $potongan = 0; $GRAND_SUBTOTAL = $SUBTOTAL - $POTONGAN; $BAYAR = $bayar; $bayar = 0; $KEMBALI = $kembali; $kembali = 0; endforeach; ?>
		<tr style="font-weight:bold;"><td>Subtotal </td>
		<td></td>
		<td align="right">Rp. <?= rupiah($SUBTOTAL) ?></td></tr>
		<tr style="font-weight:bold;"><td>Hemat </td>
		<td></td>
		<td align="right">Rp. <?= rupiah($POTONGAN) ?></td></tr>
		<tr style="font-weight:bold;"><td>Grand Total </td>
		<td></td>
		<td align="right">Rp. <?= rupiah($GRAND_SUBTOTAL) ?></td></tr>
    </table>
	<center style="border-bottom: 1px solid #000;">
    </center>
	<table width="100%">
    <tr style="font-weight:bold;"><td>Pembayaran </td>
		<td></td>
		<td align="right">Rp. <?= rupiah($BAYAR) ?></td></tr>
		<tr style="font-weight:bold;"><td>Kembalian </td>
		<td></td>
		<td align="right">Rp. <?= rupiah($KEMBALI) ?></td></tr>
    </table>
	<center style="border-bottom: 1px solid #000;">
    </center>
    <center style="border-top: 1px solid #ccc; border-bottom: 1px solid #ccc;">
        TERIMA KASIH SUDAH BERBELANJA DITOKO KAMI<br/>SILAHKAN DATANG KEMBALI<br/><?= datetimefmysql(date('Y-m-d')) ?> - <?= date('H:i:s') ?>
    </center>
	</div>
</div>
</div>
</body>
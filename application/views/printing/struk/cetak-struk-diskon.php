<link rel="stylesheet" href="<?= base_url('assets/css/print-struk.css') ?>" />

<body onload="cetak();">
<div class="layout-print-struk">
    <table style="border-bottom: 1px solid #000;" width="100%">
        <tr>
            <td align="center" rowspan="4"><table style="height: 50px;" width="100%;"><tr><td align="center"><img src="<?= base_url('assets/img/logo.png') ?>" width="55px" height="58px" /</td></tr></table></td>
        </tr>
		<tr><td align="left" style="text-transform: uppercase; font-size: 14px;"><?= $title_kop ?></td> </tr>
        <tr><td align="left" style="font-size: 8px;"><?= $title_alamat ?></td> </tr>
        <tr><td align="left" style="font-size: 8px;"><?= $title_prov ?></td> </tr>
    </table>
    <table width="100%" style="border-bottom: 1px solid #000;">
        <tr><td width="30%">Kode Struk:</td><td width="70%"><?= $identitas_struk->no_transaksi ?></td></tr>
        <tr><td>Tanggal :</td><td><?= datetimefmysql($identitas_struk->tanggal) ?></td></tr>
    </table>
    <table width="100%" style="border-bottom: 1px solid #000;">
        <tr>
            <th style="text-align: left;">Nama Barang</th>
            <th style="text-align: center;">Qty</th>
            <th style="text-align: right;">Harga</th>
            <th style="text-align: right;">Subtotal</th>
        </tr>
        <?php foreach ($produk_struk as $key => $value): ?>
        <tr>
            <td><?= $value->nama_barang ?></td>
            <?php
				if ($value->total_harga == '0') {
			?>
			<td align="center"><?= $value->jumlah ?></td>
            <td align="right"><?= rupiah($value->harga_jual) ?></td>
            <td align="right"><?= rupiah($value->sub_total) ?></td>
			<?php
				} else {
			?>
			<td align="center">-</td>
			<td align="right"><?= rupiah($value->total_harga) ?></td>
            <td align="right"><?= rupiah($value->total_harga) ?></td>
			<?php
				}
			?>
        </tr>
        <?php endforeach;?>
    </table>
    
    <table width="100%">
        <tr><td>Subtotal :</td><td align="right">Rp. <?= rupiah($identitas_struk->total_transaksi) ?></td></tr>
		<tr><td>Diskon :</td><td align="right">Rp. <?= rupiah($identitas_struk->diskon) ?></td></tr>
		<tr><td>Pembayaran :</td><td align="right">Rp. <?= rupiah($identitas_struk->serah_uang) ?></td></tr>
        <tr><td>Kembalian :</td><td align="right">Rp. <?= rupiah($identitas_struk->kembalian) ?></td></tr>
    </table>
    <br/>
    <center style="border-top: 1px solid #ccc; border-bottom: 1px solid #ccc;">
        <?= $title_bawah ?><br/><?= $title_bawah2 ?><br/><?= datetimefmysql(date('Y-m-d')) ?> - <?= date('H:i:s') ?>
    </center>
</div>
</body>
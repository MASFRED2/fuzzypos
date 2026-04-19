<link rel="stylesheet" href="<?= base_url('assets/css/print-struk.css') ?>" />
<script type="text/javascript">
function cetak() {  		
    window.print();
	window.close();
}
</script>
<body onload="cetak();">
<div class="layout-print-struk">
    <table style="border-bottom: 1px solid #000;" width="120%">
        <tr>
            <td align="center" rowspan="4"><table style="height: 50px;" width="100%;"><tr><td align="center"><img src="<?= base_url('assets/img/logo.png') ?>" width="60px" height="50px" /></td></tr></table></td>
        </tr>
		<tr><td align="center" style="text-transform: uppercase; font-size: 14px;"><?= $title_kop ?></td> </tr>
        <tr><td align="center" style="font-size: 12px;"><?= $title_alamat ?></td> </tr>
        <tr><td align="center" style="font-size: 12px;"><?= $title_prov ?></td> </tr>
    </table>
    <table style="border-bottom: 1px solid #000;" width="120%">
        <tr><td align="center" colspan="3" width="30%">Bukti Setor Kasir </td></tr>
		<tr><td width="30%">Tanggal </td><td width="5%">:</td><td width="65%"><?= datetimefmysql(date('Y-m-d')) ?></td></tr>
		<tr><td>Shift Kasir</td><td>:</td><td><?= $tutup_kasir->shift ?></td></tr>
    </table>
	<table style="border-bottom: 1px solid #000;" width="120%">
        <tr><td width="30%">Uang Tunai</td><td width="5%">:</td><td width="65%" align="right"><?= rupiah($tutup_kasir->kas_awal) ?></td></tr>
		<tr><td>Penj. Tunai</td><td>:</td><td align="right"><?= rupiah($tutup_kasir->penjualan) ?></td></tr>
		<tr><td>Setoran</td><td>:</td><td align="right"><?= rupiah($tutup_kasir->kas_akhir) ?></td></tr>
    </table>
	<table width="120%">
        <tr><td width="30%">Selisih</td><td width="5%">:</td><td width="65%" align="right"><?= rupiah($tutup_kasir->selisih) ?></td></tr>
    </table>
    
    <br/>
	<table style="border-top: 1px solid #000;" width="120%">
        <tr><td align="center" style="font-size: 10px;">cetak tgl <?= datetimefmysql(date('Y-m-d')) ?> - <?= date('H:i:s') ?></td> </tr>
    </table>
</div>
</body>

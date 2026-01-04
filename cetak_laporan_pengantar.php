<?php
include('../../config/koneksi.php');

/* ambil id arsip laporan keuangan */
$id = (int)$_GET['id'];

/* ambil info laporan keuangan */
$q = mysqli_query($conn, "
    SELECT nama_file, tanggal_arsip
    FROM arsip_dokumen
    WHERE id_arsip = $id
");

$d = mysqli_fetch_assoc($q);

if (!$d) {
    die('Data laporan tidak ditemukan');
}

/* ambil ringkasan keuangan (opsional) */
$q2 = mysqli_query($conn, "
    SELECT 
        b.nama_barang,
        p.nominal_dana
    FROM pengajuan_uang p
    JOIN survei_aset s ON p.id_survei = s.id_survei
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE p.status_dana = 'disetujui'
");

$total = 0;
$list = '';
$no = 1;

while ($r = mysqli_fetch_assoc($q2)) {
    $list .= $no++ . '. ' . $r['nama_barang'] .
             ' (Rp ' . number_format($r['nominal_dana'],0,',','.') . ')<br>';
    $total += $r['nominal_dana'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Cetak Surat Pengantar</title>

<style>
body {
    font-family: "Times New Roman", serif;
    font-size: 12pt;
    margin: 40px;
}
h3 {
    text-align: center;
    margin: 0;
}
hr {
    border: 1px solid #000;
    margin: 10px 0 20px;
}
p {
    line-height: 1.6;
}
.no-print {
    margin-top: 30px;
}
@media print {
    .no-print {
        display: none;
    }
}
</style>
</head>

<body>

<h3>PEMERINTAH KABUPATEN BLITAR</h3>
<h3>SMP NEGERI 1 KESAMBEN</h3>
<p style="text-align:center;">Jl. Ki Hajar Dewantara No.01, Siraman, Kecamatan Kesamben,Kabupaten Blitar</p>

<hr>

<p>
Nomor : 420/____/SMP-BLT/<?= date('Y') ?><br>
Lampiran : 1 berkas<br>
Perihal : <b>Pengantar Laporan Keuangan</b>
</p>

<br>

<p>
Kepada Yth.<br>
<b>Dinas Pendidikan Kabupaten Blitar</b><br>
di Tempat
</p>

<br>

<p>Dengan hormat,</p>

<p>
Bersama ini kami sampaikan <b>Laporan Keuangan Sekolah</b>
yang telah kami terima dan periksa, dengan rincian sebagai berikut:
</p>

<p>
<?= $list ?>
<br>
<b>Total Dana: Rp <?= number_format($total,0,',','.') ?></b>
</p>

<p>
Demikian surat pengantar ini kami sampaikan. Atas perhatian Bapak/Ibu
kami ucapkan terima kasih.
</p>

<br><br>

<table width="100%">
<tr>
<td width="60%"></td>
<td align="center">
Blitar, <?= date('d-m-Y') ?><br>
Kepala Sekolah<br><br><br><br>
<u>________________________</u><br>
NIP. 19XXXXXXXX
</td>
</tr>
</table>

<div class="no-print">
    <button onclick="window.print()">🖨 Cetak / Simpan PDF</button>
    <br><br>
    <a href="laporan_masuk.php">⬅ Kembali</a>
</div>

</body>
</html>

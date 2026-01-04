<?php
include('../../config/koneksi.php');

$q = mysqli_query($conn,"
    SELECT 
        b.nama_barang,
        p.nominal_dana,
        p.tanggal_proses
    FROM pengajuan_uang p
    JOIN survei_aset s ON p.id_survei = s.id_survei
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE p.status_dana = 'disetujui'
    ORDER BY p.tanggal_proses DESC
");

if (mysqli_num_rows($q) == 0) {
    die('❌ Tidak ada data keuangan yang bisa dicetak');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Laporan Keuangan</title>

<style>
    body {
        font-family: "Times New Roman", serif;
        font-size: 12pt;
        margin: 40px;
    }

    h2, h3 {
        text-align: center;
        margin: 0;
    }

    p.center {
        text-align: center;
        margin: 5px 0;
    }

    hr {
        border: 1px solid #000;
        margin: 15px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        border: 1px solid #000;
        padding: 6px;
    }

    th {
        background-color: #eee;
        text-align: center;
    }

    td {
        vertical-align: top;
    }

    .ttd {
        margin-top: 50px;
        width: 100%;
    }

    .ttd td {
        border: none;
        text-align: center;
    }

    /* === PRINT ONLY === */
    @media print {
        .no-print {
            display: none;
        }
    }
</style>
</head>

<body>

<h3>PEMERINTAH KABUPATEN BLITAR</h3>
<h3>SMPN 1 KESAMBEN</h3>
<p class="center">Jl. Ki Hajar Dewantara No.01, Siraman, Kecamatan Kesamben</p>

<hr>

<h2>LAPORAN KEUANGAN</h2>
<p class="center">Tanggal Cetak: <?= date('d-m-Y') ?></p>

<table>
<tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Nominal</th>
    <th>Tanggal</th>
</tr>

<?php
$no = 1;
$total = 0;
while ($d = mysqli_fetch_assoc($q)):
    $total += (int)$d['nominal_dana'];
?>
<tr>
    <td align="center"><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama_barang']) ?></td>
    <td align="right">Rp <?= number_format($d['nominal_dana'],0,',','.') ?></td>
    <td align="center"><?= date('d-m-Y', strtotime($d['tanggal_proses'])) ?></td>
</tr>
<?php endwhile; ?>

<tr>
    <th colspan="2">TOTAL</th>
    <th colspan="2" align="right">
        Rp <?= number_format($total,0,',','.') ?>
    </th>
</tr>
</table>

<table class="ttd">
<tr>
    <td width="60%"></td>
    <td>
        Blitar, <?= date('d-m-Y') ?><br>
        Kepala Sekolah<br><br><br><br>
        <u>____________________</u>
    </td>
</tr>
</table>

<div class="no-print" style="margin-top:30px;">
    <button onclick="window.print()">🖨 Cetak / Simpan PDF</button>
    <br><br>
    <a href="laporan_keuangan.php">⬅ Kembali</a>
</div>

</body>
</html>

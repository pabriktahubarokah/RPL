<style>
/* =====================
   GLOBAL
===================== */
body {
    font-family: Arial, Helvetica, sans-serif;
    background: #f1f5f9;
    padding: 40px 20px;
    color: #0f172a;
}

/* =====================
   JUDUL
===================== */
h2 {
    text-align: center;
    color: #1e3a8a; /* BIRU SEKOLAH */
    margin-bottom: 25px;
}

/* =====================
   TABEL
===================== */
table {
    width: 100%;
    max-width: 900px;
    margin: 0 auto;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 12px 25px rgba(30,58,138,0.15);
}

/* HEADER */
th {
    background: #1e3a8a;
    color: white;
    padding: 12px 10px;
    font-size: 14px;
    text-align: center;
}

/* ISI */
td {
    padding: 12px 10px;
    font-size: 14px;
    border-bottom: 1px solid #e5e7eb;
    text-align: center;
}

/* Kolom nama file rata kiri */
td:nth-child(2) {
    text-align: left;
}

/* Hover baris */
tr:hover td {
    background: #eef2ff;
}

/* =====================
   STATUS KEPSEK
===================== */
td:nth-child(4) {
    font-weight: bold;
    color: #1e40af;
}

/* =====================
   LINK KEMBALI
===================== */
a[href*="index.php"] {
    display: inline-block;
    margin-top: 22px;
    color: #1e40af;
    font-weight: 500;
    text-decoration: none;
}

a[href*="index.php"]:hover {
    text-decoration: underline;
}
</style>

<?php
include('../../config/koneksi.php');

$q = mysqli_query($conn,"
    SELECT nama_file, tanggal_arsip, status_kepsek
    FROM arsip_dokumen
    WHERE asal_role='bendahara'
");
?>

<h2> Status dari Kepala Sekolah</h2>

<table border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>File</th>
    <th>Tanggal</th>
    <th>Status Kepsek</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama_file'] ?></td>
    <td><?= $d['tanggal_arsip'] ?></td>
    <td><?= $d['status_kepsek'] ?></td>
</tr>
<?php endwhile; ?>
</table>

<a href="index.php">⬅ Kembali</a>

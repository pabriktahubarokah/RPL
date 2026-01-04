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
    color: #1e3a8a;
    margin-bottom: 25px;
}

/* =====================
   TABEL
===================== */
table {
    width: 100%;
    max-width: 1000px;
    margin: 0 auto;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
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

/* Kolom nama barang rata kiri */
td:nth-child(2) {
    text-align: left;
}

/* Hover baris */
tr:hover td {
    background: #f1f5ff;
}

/* =====================
   STATUS
===================== */
td:nth-child(4) {
    font-weight: bold;
    color: #475569;
}

/* =====================
   PESAN KOSONG
===================== */
td[colspan] {
    color: #64748b;
    font-style: italic;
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

$q = mysqli_query($conn, "
    SELECT sa.*, b.nama_barang
    FROM survei_aset sa
    JOIN barang b ON sa.id_barang = b.id_barang
    ORDER BY sa.tanggal_survei DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Status Pengajuan Inventaris</title>
</head>
<body>

<h2>📌 Status Pengajuan Inventaris</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr style="background:#f0f0f0;">
    <th width="50">No</th>
    <th>Nama Barang</th>
    <th>Kondisi</th>
    <th>Status</th>
</tr>

<?php if(mysqli_num_rows($q) == 0): ?>
<tr>
    <td colspan="4" align="center">Tidak ada data survei</td>
</tr>
<?php else: 
$no = 1;
while($d = mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama_barang']) ?></td>
    <td><?= $d['kondisi_barang'] ?: '-' ?></td>
    <td><?= ucfirst($d['status_validasi'] ?? 'menunggu') ?></td>
</tr>
<?php endwhile; endif; ?>
</table>

<br>
<a href="index.php">⬅ Kembali ke Dashboard</a>

</body>
</html>

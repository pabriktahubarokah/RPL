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
    margin-bottom: 20px;
}

/* =====================
   TOMBOL TAMBAH
===================== */
p a {
    display: inline-block;
    background: #2563eb;
    color: white;
    padding: 10px 16px;
    border-radius: 8px;
    font-weight: bold;
    text-decoration: none;
    margin-bottom: 20px;
    transition: background 0.25s ease, transform 0.2s ease;
}

p a:hover {
    background: #1e3a8a;
    transform: translateY(-2px);
}

/* =====================
   TABEL CONTAINER
===================== */
table {
    width: 100%;
    max-width: 1000px;
    margin: 0 auto;
    border-collapse: collapse;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}

/* =====================
   HEADER TABEL
===================== */
th {
    background: #1e3a8a;
    color: white;
    padding: 12px 10px;
    font-size: 14px;
    text-align: center;
}

/* =====================
   ISI TABEL
===================== */
td {
    padding: 12px 10px;
    font-size: 14px;
    border-bottom: 1px solid #e5e7eb;
    text-align: center;
}

/* Rata kiri kolom teks */
td:nth-child(2),
td:nth-child(5) {
    text-align: left;
}

/* =====================
   HOVER BARIS
===================== */
tr:hover td {
    background: #f1f5ff;
}

/* =====================
   STATUS WARNA
===================== */
td:last-child {
    font-weight: bold;
}

td:last-child:contains("Menunggu") {
    color: #d97706;
}

td:last-child:contains("Disetujui") {
    color: #16a34a;
}

td:last-child:contains("Ditolak") {
    color: #dc2626;
}

/* =====================
   LINK KEMBALI
===================== */
a[href*="index.php"] {
    display: inline-block;
    margin-top: 20px;
    color: #1e40af;
    text-decoration: none;
    font-weight: 500;
}

a[href*="index.php"]:hover {
    text-decoration: underline;
}
</style>
<?php

session_start();
include('../../config/koneksi.php');

$_SESSION['id_user'] = 1;
$_SESSION['role'] = 'operator';

$id_user = $_SESSION['id_user'] ?? 1; 
?>

<h2>📋 Histori Survei Aset</h2>

<p>
    <a href="survei_baru.php">➕ Buat Survei Baru</a>
</p>

<table border="1" cellpadding="6">
<tr>
    <th>No</th>
    <th>Barang</th>
    <th>Tanggal</th>
    <th>Kondisi</th>
    <th>Keterangan</th>
    <th>Status</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($conn, "
    SELECT 
        s.tanggal_survei,
        b.nama_barang,
        s.kondisi_barang,
        s.keterangan,
        s.status_validasi
    FROM survei_aset s
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE s.id_user = '$id_user'
    ORDER BY s.tanggal_survei DESC
");

while ($row = mysqli_fetch_assoc($data)):
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama_barang'] ?></td>
    <td><?= $row['tanggal_survei'] ?></td>
    <td><?= $row['kondisi_barang'] ?></td>
    <td><?= $row['keterangan'] ?></td>
    <td>
        <?php
        if ($row['status_validasi'] == 'menunggu') echo '⏳ Menunggu';
        elseif ($row['status_validasi'] == 'disetujui') echo '✅ Disetujui';
        else echo '❌ Ditolak';
        ?>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="index.php">⬅ Kembali ke Dashboard</a>

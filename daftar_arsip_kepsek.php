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
    color: #1e3a8a; /* biru pimpinan */
    margin-bottom: 25px;
}

/* =====================
   TABEL
===================== */
table {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 14px 28px rgba(0,0,0,0.08);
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
    background: #f1f5ff;
}

/* =====================
   TOMBOL UNDUH
===================== */
a[href*="uploads"] {
    display: inline-block;
    padding: 6px 14px;
    background: #2563eb;
    color: white !important;
    border-radius: 6px;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
    transition: background 0.25s ease, transform 0.2s ease;
}

a[href*="uploads"]:hover {
    background: #1e40af;
    transform: translateY(-2px);
}

/* =====================
   LINK KEMBALI
===================== */
a[href*="arsip_kepsek.php"] {
    display: inline-block;
    margin-top: 25px;
    color: #1e40af;
    font-weight: 500;
    text-decoration: none;
}

a[href*="arsip_kepsek.php"]:hover {
    text-decoration: underline;
}
</style>
<?php
session_start();
include('../../config/koneksi.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'kepsek') {
    header("Location: ../../login.php");
    exit;
}

$q = mysqli_query($conn,"
    SELECT id_arsip, nama_file, jenis_dokumen, sumber, tanggal_arsip
    FROM arsip_dokumen
    WHERE asal_role = 'kepsek'
    ORDER BY tanggal_arsip DESC
");
?>

<h2>📑 Arsip Dokumen Kepala Sekolah</h2>

<table border="1" cellpadding="8" width="100%">
<tr>
    <th>No</th>
    <th>Nama File</th>
    <th>Jenis Dokumen</th>
    <th>Sumber</th>
    <th>Tanggal Arsip</th>
    <th>Aksi</th>
</tr>

<?php if (mysqli_num_rows($q) == 0): ?>
<tr>
    <td colspan="6" align="center">Belum ada arsip</td>
</tr>
<?php endif; ?>

<?php $no=1; while($d=mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama_file']) ?></td>
    <td><?= htmlspecialchars($d['jenis_dokumen']) ?></td>
    <td><?= ucfirst($d['sumber']) ?></td>
    <td><?= $d['tanggal_arsip'] ?></td>
    <td>
        <a href="download.php?id=<?= $d['id_arsip'] ?>">
            ⬇ Download
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="arsip_kepsek.php">⬅ Kembali</a>


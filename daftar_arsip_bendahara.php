<?php 
session_start();
include('../../config/koneksi.php');

$q = mysqli_query($conn,"
    SELECT id_arsip, nama_file, tanggal_arsip
    FROM arsip_dokumen
    WHERE asal_role='bendahara'
    ORDER BY tanggal_arsip DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Arsip Bendahara</title>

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
    max-width: 900px;
    margin: 0 auto;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 14px 28px rgba(30,58,138,0.18);
}

/* HEADER */
th {
    background: #1e3a8a;
    color: white;
    padding: 14px 12px;
    font-size: 14px;
    text-align: center;
}

/* ISI */
td {
    padding: 12px;
    font-size: 14px;
    text-align: center;
    border-bottom: 1px solid #e5e7eb;
}

/* Kolom nama file rata kiri */
td:nth-child(2) {
    text-align: left;
    font-weight: 600;
    color: #1e40af;
}

/* Hover */
tr:hover td {
    background: #eef2ff;
}

/* =====================
   TOMBOL UNDUH
===================== */
a[href*="download.php"] {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    background: #2563eb;
    color: #ffffff;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
    box-shadow: 0 6px 14px rgba(37,99,235,0.35);
    transition: background 0.25s ease, transform 0.2s ease;
}

a[href*="download.php"]:hover {
    background: #1e40af;
    transform: translateY(-2px);
}

/* =====================
   LINK KEMBALI
===================== */
.back-link {
    display: inline-block;
    margin-top: 25px;
    margin-left: calc((100% - 900px) / 2);
    color: #1e40af;
    font-weight: 600;
    text-decoration: none;
}

.back-link:hover {
    text-decoration: underline;
}

/* =====================
   RESPONSIVE
===================== */
@media (max-width: 768px) {
    table {
        font-size: 13px;
    }
}
</style>
</head>

<body>

<h2>📑 Daftar Arsip Bendahara</h2>

<table>
<tr>
    <th>No</th>
    <th>Nama File</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama_file']) ?></td>
    <td><?= date('d-m-Y H:i', strtotime($d['tanggal_arsip'])) ?></td>
    <td>
        <a href="download.php?id=<?= $d['id_arsip'] ?>">⬇ Unduh</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<a href="arsip_bendahara.php" class="back-link">← Kembali</a>

</body>
</html>

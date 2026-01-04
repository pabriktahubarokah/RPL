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
   INFO DOKUMEN
===================== */
p {
    max-width: 600px;
    margin: 0 auto 10px auto;
    font-size: 14px;
    color: #334155;
}

/* =====================
   TOMBOL BUKA PDF
===================== */
a[href*="inventaris"] {
    display: block;
    max-width: 600px;
    margin: 20px auto;
    padding: 14px;
    background: #2563eb;
    color: white !important;
    text-align: center;
    border-radius: 12px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.25s ease, transform 0.2s ease;
}

a[href*="inventaris"]:hover {
    background: #1e40af;
    transform: translateY(-2px);
}

/* =====================
   PEMISAH
===================== */
hr {
    max-width: 600px;
    margin: 30px auto;
    border: none;
    height: 1px;
    background: #cbd5e1;
}

/* =====================
   AKSI KEPSEK
===================== */
a[href*="aksi_kepsek.php"] {
    display: inline-block;
    padding: 12px 20px;
    margin: 0 6px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
    transition: transform 0.2s ease, background 0.25s ease;
}

/* Setujui */
a[href*="aksi_kepsek.php"][href*="setujui"] {
    background: #16a34a;
    color: white;
}

a[href*="aksi_kepsek.php"][href*="setujui"]:hover {
    background: #15803d;
    transform: translateY(-2px);
}

/* Tolak */
a[href*="aksi_kepsek.php"][href*="tolak"] {
    background: #dc2626;
    color: white;
}

a[href*="aksi_kepsek.php"][href*="tolak"]:hover {
    background: #b91c1c;
    transform: translateY(-2px);
}

/* =====================
   LINK KEMBALI
===================== */
a[href*="laporan_masuk.php"] {
    display: inline-block;
    margin-top: 25px;
    color: #1e40af;
    font-weight: 500;
    text-decoration: none;
}

a[href*="laporan_masuk.php"]:hover {
    text-decoration: underline;
}
</style>
<?php
include('../../config/koneksi.php');

$id = (int)$_GET['id'];

/* update status baca */
mysqli_query($conn,"
    UPDATE arsip_dokumen
    SET status_baca='dibaca'
    WHERE id_arsip=$id
");

$q = mysqli_query($conn,"
    SELECT * FROM arsip_dokumen WHERE id_arsip=$id
");
$d = mysqli_fetch_assoc($q);

if (!$d) {
    die('Data tidak ditemukan');
}

$fullPath = $_SERVER['DOCUMENT_ROOT'].'/inventaris/'.$d['path_file'];

if (!file_exists($fullPath)) {
    die('File PDF tidak ditemukan di server');
}
?>

<h2>📄 Detail Laporan Keuangan</h2>

<p>Nama File: <?= htmlspecialchars($d['nama_file']) ?></p>
<p>Tanggal: <?= $d['tanggal_arsip'] ?></p>

<a href="/inventaris/<?= $d['path_file'] ?>" target="_blank">
    📥 Buka PDF
</a>

<hr>

<a href="aksi_kepsek.php?id=<?= $id ?>&aksi=setujui">✅ Setujui</a> |
<a href="aksi_kepsek.php?id=<?= $id ?>&aksi=tolak">❌ Tolak</a>

<br><br>
<a href="laporan_masuk.php">⬅️ Kembali</a>

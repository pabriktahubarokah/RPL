<title>Daftar Arsip</title><style>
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
    max-width: 1100px;
    margin: 0 auto;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 14px;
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

/* Kolom teks rata kiri */
td:nth-child(2),
td:nth-child(3) {
    text-align: left;
}

/* Hover baris */
tr:hover td {
    background: #f1f5ff;
}

/* =====================
   TOMBOL UNDUH
===================== */
a[target="_blank"] {
    display: inline-block;
    padding: 6px 14px;
    background: #2563eb;
    color: white;
    border-radius: 6px;
    font-size: 13px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.25s ease, transform 0.2s ease;
}

a[target="_blank"]:hover {
    background: #1e3a8a;
    transform: translateY(-2px);
}

/* =====================
   LINK KEMBALI
===================== */
a[href*="arsip_waka.php"] {
    display: inline-block;
    margin-top: 22px;
    color: #1e40af;
    font-weight: 500;
    text-decoration: none;
}

a[href*="arsip_waka.php"]:hover {
    text-decoration: underline;
}
</style>
<?php
include('../../config/koneksi.php');

$q = mysqli_query($conn,"
    SELECT id_arsip, nama_file, jenis_dokumen, sumber, tanggal_arsip
    FROM arsip_dokumen
    WHERE path_file LIKE 'uploads/arsip_waka/%'
    ORDER BY tanggal_arsip DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Arsip Sarana dan Prasarana</title>
</head>
<body>

<h2>📑 Arsip Dokumen Sarana dan Prasarana</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>No</th>
    <th>Nama File</th>
    <th>Jenis Dokumen</th>
    <th>Sumber</th>
    <th>Tanggal Arsip</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama_file']) ?></td>
    <td><?= htmlspecialchars($d['jenis_dokumen']) ?></td>
    <td><?= ucfirst($d['sumber']) ?></td>
    <td><?= $d['tanggal_arsip'] ?></td>
    <td>
        <!-- PAKAI download.php -->
        <a href="download.php?id=<?= $d['id_arsip'] ?>">
            ⬇ Unduh
        </a>
    </td>
</tr>
<?php endwhile; ?>

<?php if (mysqli_num_rows($q) == 0): ?>
<tr>
    <td colspan="6" align="center">Belum ada arsip</td>
</tr>
<?php endif; ?>

</table>

<br>
<a href="arsip_waka.php">⬅ Kembali</a>

</body>
</html>

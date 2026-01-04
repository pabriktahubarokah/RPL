<?php
include('../../config/koneksi.php');

$q = mysqli_query($conn,"
    SELECT id_arsip, nama_file, jenis_dokumen, sumber, tanggal_arsip
    FROM arsip_dokumen
    ORDER BY tanggal_arsip DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Arsip Dokumen</title>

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

/* Header */
th {
    background: #1e3a8a;
    color: white;
    padding: 12px 10px;
    font-size: 14px;
    text-align: center;
}

/* Isi */
td {
    padding: 12px 10px;
    font-size: 14px;
    border-bottom: 1px solid #e5e7eb;
    text-align: center;
}

/* Rata kiri nama file */
td:nth-child(2) {
    text-align: left;
}

/* Hover baris */
tr:hover td {
    background: #f1f5ff;
}

/* =====================
   TOMBOL UNDUH (FINAL)
===================== */
table td a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: #2563eb;
    color: #ffffff !important;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
    box-shadow: 0 6px 14px rgba(37,99,235,0.35);
    transition: background 0.25s ease, transform 0.2s ease;
}

table td a:hover {
    background: #1e3a8a;
    transform: translateY(-2px);
}
/* =====================
   TOMBOL KEMBALI (FINAL)
===================== */
.back-link {
    display: block;
    max-width: 1000px;
    margin: 25px auto 0;
    padding: 12px 20px;
    text-align: center;

    background: #475569; /* abu formal */
    color: #ffffff !important;
    font-weight: bold;
    font-size: 14px;
    text-decoration: none;

    border-radius: 10px;
    box-shadow: 0 8px 18px rgba(0,0,0,0.18);
    transition: background 0.25s ease, transform 0.2s ease;
}

.back-link:hover {
    background: #334155;
    transform: translateY(-2px);
    text-decoration: none;
}

}
</style>
</head>

<body>

<h2>📑 Daftar Arsip Dokumen</h2>

<table>
<tr>
    <th>No</th>
    <th>Nama File</th>
    <th>Jenis Dokumen</th>
    <th>Sumber</th>
    <th>Tanggal Arsip</th>
    <th>Aksi</th>
</tr>

<?php if(mysqli_num_rows($q) == 0): ?>
<tr>
    <td colspan="6">Belum ada arsip</td>
</tr>
<?php else: ?>

<?php $no=1; while($d=mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama_file']) ?></td>
    <td><?= htmlspecialchars($d['jenis_dokumen']) ?></td>
    <td><?= ucfirst($d['sumber'] ?? 'upload') ?></td>
    <td><?= $d['tanggal_arsip'] ?></td>
    <td>
        <a href="/inventaris/dashboard/tu/download.php?id=<?= $d['id_arsip'] ?>">
            ⬇ Unduh
        </a>
    </td>
</tr>
<?php endwhile; ?>

<?php endif; ?>
</table>

<a class="back-link" href="arsip_dokumen.php">⬅ Kembali</a>

</body>
</html>

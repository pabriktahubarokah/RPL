<title>Laporan Layak</title><style>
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

/* Header tabel */
th {
    background: #1e3a8a;
    color: white;
    padding: 12px 10px;
    font-size: 14px;
    text-align: center;
}

/* Isi tabel */
td {
    padding: 12px 10px;
    font-size: 14px;
    border-bottom: 1px solid #e5e7eb;
    text-align: center;
}

/* Rata kiri kolom teks */
td:nth-child(2),
td:nth-child(3) {
    text-align: left;
}

/* Hover baris */
tr:hover td {
    background: #f1f5ff;
}

/* =====================
   KONDISI BAIK
===================== */
td:last-child {
    font-weight: bold;
    color: #16a34a;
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
require_once "../../config/koneksi.php";

$query = mysqli_query($conn, "
    SELECT b.kode_barang, b.nama_barang, b.lokasi, b.kondisi
    FROM barang b
    WHERE b.kondisi = 'Baik'
");
?>

<h2>Laporan Barang Layak</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Lokasi</th>
        <th>Kondisi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
    <tr>
        <td><?= $row['kode_barang']; ?></td>
        <td><?= $row['nama_barang']; ?></td>
        <td><?= $row['lokasi']; ?></td>
        <td><?= $row['kondisi']; ?></td>
    </tr>
    <?php } ?>
</table>

<br>
<a href="index.php">⬅ Kembali ke Dashboard</a>

<title>Laporan Barang Rusak</title><style>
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
h1 {
    text-align: center;
    color: #b91c1c;
    margin-bottom: 10px;
}

p {
    text-align: center;
    margin-bottom: 25px;
    color: #475569;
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

/* Rata kiri nama barang */
td:nth-child(2) {
    text-align: left;
}

/* Hover baris */
tr:hover td {
    background: #f1f5ff;
}

/* =====================
   KONDISI RUSAK
===================== */
td:nth-child(4) {
    font-weight: bold;
    color: #dc2626;
}

/* =====================
   TOMBOL AKSI
===================== */
a[href*="laporkan.php"] {
    display: inline-block;
    padding: 6px 12px;
    background: #dc2626;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    transition: background 0.25s ease, transform 0.2s ease;
}

a[href*="laporkan.php"]:hover {
    background: #b91c1c;
    transform: translateY(-2px);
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

// ambil barang rusak
$rusak = mysqli_query($conn, "
    SELECT * FROM barang 
    WHERE kondisi LIKE '%Rusak%'
");
?>

<h1>🚨 Laporan Barang Rusak</h1>

<p>Daftar barang dengan kondisi rusak:</p>

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Kondisi</th>
        <th>Tindakan</th>
    </tr>

    <?php
    $no = 1;
    while ($b = mysqli_fetch_assoc($rusak)) {
        echo "<tr>";
        echo "<td>$no</td>";
        echo "<td>{$b['nama_barang']}</td>";
        echo "<td>{$b['kategori']}</td>";
        echo "<td>{$b['kondisi']}</td>";
        echo "<td>
                <a href='laporkan.php?id={$b['id_barang']}'>
                    Buat Laporan
                </a>
              </td>";
        echo "</tr>";
        $no++;
    }
    ?>
</table>

<br>
<a href="index.php">⬅ Kembali ke Dashboard</a>

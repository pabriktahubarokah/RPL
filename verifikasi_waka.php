<title>Verifikasi</title><style>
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
   PESAN KOSONG
===================== */
p {
    text-align: center;
    max-width: 600px;
    margin: 0 auto 25px auto;
    padding: 14px 18px;
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 8px 18px rgba(0,0,0,0.06);
    color: #475569;
}

/* =====================
   TABEL
===================== */
table {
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
   AKSI
===================== */
td a {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
    margin: 2px;
    transition: transform 0.2s ease, opacity 0.2s ease;
}

/* Setujui */
a[href*="aksi=setujui"] {
    background: #16a34a;
    color: white;
}

a[href*="aksi=setujui"]:hover {
    opacity: 0.9;
    transform: translateY(-2px);
}

/* Tolak */
a[href*="aksi=tolak"] {
    background: #dc2626;
    color: white;
}

a[href*="aksi=tolak"]:hover {
    opacity: 0.9;
    transform: translateY(-2px);
}

/* =====================
   LINK BAWAH
===================== */
a[href*="histori_waka.php"],
a[href*="index.php"] {
    display: inline-block;
    margin: 18px 10px 0 10px;
    color: #1e40af;
    font-weight: 500;
    text-decoration: none;
}

a[href*="histori_waka.php"]:hover,
a[href*="index.php"]:hover {
    text-decoration: underline;
}
</style>
<?php
include('../../config/koneksi.php');

$q = mysqli_query($conn, "
    SELECT 
        s.id_survei,
        b.nama_barang,
        s.kondisi_barang,
        s.tanggal_survei
    FROM survei_aset s
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE s.status_laporan = 'dikirim'
    ORDER BY s.tanggal_survei DESC
");
?>

<h2>📥 Verifikasi Laporan Sarpras (Waka)</h2>

<?php if (mysqli_num_rows($q) == 0): ?>
    <p>Tidak ada laporan masuk</p>
<?php else: ?>
<table border="1" cellpadding="8" width="100%">
<tr>
    <th>No</th>
    <th>Barang</th>
    <th>Kondisi</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama_barang']) ?></td>
    <td><?= htmlspecialchars($d['kondisi_barang']) ?></td>
    <td><?= $d['tanggal_survei'] ?></td>
    <td>
        <a href="aksi_waka.php?id=<?= $d['id_survei'] ?>&aksi=setujui"
           onclick="return confirm('Setujui laporan ini?')">
           ✔ Setujui
        </a> |
        <a href="aksi_waka.php?id=<?= $d['id_survei'] ?>&aksi=tolak"
           onclick="return confirm('Tolak laporan ini?')">
           ✖ Tolak
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>
<?php endif; ?>

<br>
<a href="histori_waka.php">📜 Lihat Histori Verifikasi</a><br>
<a href="index.php">⬅ Kembali</a>

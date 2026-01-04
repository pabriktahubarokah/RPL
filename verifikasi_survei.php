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
   LINK KEMBALI
===================== */
a[href*="index.php"] {
    display: inline-block;
    margin-top: 20px;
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

$q = mysqli_query($conn,"
    SELECT s.id_survei, b.nama_barang, s.kondisi_barang, 
           s.status_validasi, s.tanggal_survei
    FROM survei_aset s
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE s.status_validasi = 'menunggu'
    ORDER BY s.tanggal_survei DESC
");
?>

<h2>✅ Verifikasi Survei Aset</h2>

<table border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>Barang</th>
    <th>Kondisi</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php $no = 1; ?>
<?php while ($d = mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama_barang']) ?></td>
    <td><?= htmlspecialchars($d['kondisi_barang']) ?></td>
    <td><?= $d['tanggal_survei'] ?></td>
    <td>
        <a href="verifikasi_aksi.php?id_survei=<?= $d['id_survei']; ?>&aksi=setujui">
            ✔ Setujui
        </a>
        |
        <a href="verifikasi_aksi.php?id_survei=<?= $d['id_survei']; ?>&aksi=tolak"
           onclick="return confirm('Yakin menolak survei ini?')">
            ✖ Tolak
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="index.php">⬅ Kembali</a>

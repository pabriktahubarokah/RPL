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
    color: #1e3a8a; /* BIRU SEKOLAH */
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
    background: #fee2e2;
    color: #991b1b;
    border-radius: 10px;
    font-weight: 500;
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
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 12px 25px rgba(30,58,138,0.15);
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

/* Kolom barang rata kiri */
td:nth-child(2) {
    text-align: left;
}

/* Nominal */
td:nth-child(3) {
    font-weight: bold;
    color: #1e40af;
}

/* Hover baris */
tr:hover td {
    background: #eef2ff;
}

/* =====================
   TOTAL ROW
===================== */
tr:last-child th {
    background: #1e40af;
    font-size: 15px;
}

/* =====================
   TOMBOL AKSI
===================== */
/* =====================
   AREA TOMBOL AKSI
===================== */
.action-left {
    max-width: 1000px;      /* sejajar dengan tabel */
    margin: 28px auto 0;    /* agak ke bawah dari tabel */
    text-align: left;       /* rata kiri */
}

/* tombol PDF */
.btn-pdf {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 18px;
    background: #2563eb;
    color: #ffffff;
    border-radius: 10px;
    font-weight: bold;
    text-decoration: none;
    box-shadow: 0 8px 18px rgba(37,99,235,0.35);
    transition: background 0.25s ease, transform 0.2s ease;
}

.btn-pdf:hover {
    background: #1e40af;
    transform: translateY(-2px);
}


/* =====================
   LINK KEMBALI
===================== */
.back-link {
    display: inline-block;
    margin-top: 25px;
    color: #1e40af;
    font-weight: 500;
    text-decoration: none;
}

.back-link:hover {
    text-decoration: underline;
}
</style>

<?php
include('../../config/koneksi.php');

/* ambil data keuangan */
$q = mysqli_query($conn,"
    SELECT 
        b.nama_barang,
        p.nominal_dana,
        p.tanggal_proses
    FROM pengajuan_uang p
    JOIN survei_aset s ON p.id_survei = s.id_survei
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE p.status_dana = 'disetujui'
    ORDER BY p.tanggal_proses DESC
");

/* ambil PDF terakhir */
$cek = mysqli_query($conn,"
    SELECT id_arsip, nama_file, path_file
    FROM arsip_dokumen
    WHERE jenis_dokumen='Laporan Keuangan'
      AND asal_role='bendahara'
    ORDER BY tanggal_arsip DESC
    LIMIT 1
");
$arsip = mysqli_fetch_assoc($cek);
?>

<h2>📑 Laporan Keuangan</h2>

<?php if (mysqli_num_rows($q) == 0): ?>
    <p>❌ Belum ada data keuangan yang disetujui</p>

<?php else: ?>

<table border="1" cellpadding="8" width="100%">
<tr>
    <th>No</th>
    <th>Barang</th>
    <th>Nominal</th>
    <th>Tanggal</th>
</tr>

<?php
$no = 1;
$total = 0;
while ($d = mysqli_fetch_assoc($q)):
    $total += (int)$d['nominal_dana'];
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama_barang']) ?></td>
    <td>Rp <?= number_format($d['nominal_dana'],0,',','.') ?></td>
    <td><?= date('d-m-Y', strtotime($d['tanggal_proses'])) ?></td>
</tr>
<?php endwhile; ?>

<tr>
    <th colspan="2">TOTAL</th>
    <th colspan="2">Rp <?= number_format($total,0,',','.') ?></th>
</tr>
</table>

<br>

<!-- TOMBOL SELALU ADA -->
<div class="action-left">
    <a href="cetak_laporan_keuangan.php" class="btn-pdf">
        🖨 Generate PDF Terbaru
    </a>
    <br><br>

    <a href="upload_laporan_ke_kepsek.php"
       style="padding:12px 18px; background:#16a34a; color:#fff; border-radius:10px; text-decoration:none; font-weight:bold;">
        📤 Upload Laporan ke Kepsek
    </a>
</div>

</div>

<a href="index.php" class="back-link">← Kembali</a>



<?php if ($arsip): ?>


&nbsp;
<?php endif; ?>

<?php endif; ?>


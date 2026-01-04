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
    color: #d97706; /* kuning-oranye = revisi */
    margin-bottom: 25px;
}

/* =====================
   TABEL
===================== */
table {
    width: 100%;
    max-width: 1200px;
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
    vertical-align: top;
}

/* Kolom teks rata kiri */
td:nth-child(2),
td:nth-child(4) {
    text-align: left;
}

/* Hover baris */
tr:hover td {
    background: #f1f5ff;
}

/* =====================
   FORM REVISI DI TABEL
===================== */
form {
    background: #f8fafc;
    padding: 14px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
}

/* Textarea */
textarea {
    width: 100% !important;
    min-height: 70px;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    font-size: 13px;
    resize: vertical;
    transition: border 0.2s ease, box-shadow 0.2s ease;
}

textarea:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
}

/* File input */
input[type="file"] {
    width: 100%;
    font-size: 13px;
}

/* =====================
   BUTTON KIRIM ULANG
===================== */
button {
    width: 100%;
    padding: 10px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.25s ease, transform 0.2s ease;
}

button:hover {
    background: #1e3a8a;
    transform: translateY(-2px);
}

/* =====================
   PESAN KOSONG
===================== */
td[colspan] {
    text-align: center;
    color: #64748b;
    font-style: italic;
}
</style>
<?php
include('../../config/koneksi.php');

$q = mysqli_query($conn, "
    SELECT s.*, b.nama_barang
    FROM survei_aset s
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE s.status_laporan = 'revisi'
");
?>

<h2>🔄 Laporan Perlu Revisi (TU)</h2>

<table border="1" cellpadding="8" width="100%">
<tr>
    <th>No</th>
    <th>Barang</th>
    <th>Kondisi</th>
    <th>Catatan Waka</th>
    <th>Aksi</th>
</tr>

<?php if (mysqli_num_rows($q) == 0): ?>
<tr>
    <td colspan="5" align="center">Tidak ada revisi</td>
</tr>
<?php else: ?>
<?php $no=1; while($d=mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama_barang']) ?></td>
    <td><?= htmlspecialchars($d['kondisi_barang']) ?></td>
    <td><?= nl2br(htmlspecialchars($d['catatan_waka'])) ?></td>
    <td>
    <form action="kirim_ulang.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $d['id_survei'] ?>">

        <textarea name="catatan_tu"
                placeholder="Tulis perbaikan/revisi dari TU"
                required
                style="width:100%; height:60px;"></textarea><br><br>

        <input type="file" name="file_revisi"
            accept=".jpg,.jpeg,.png,.pdf"><br><br>

        <button type="submit"
                onclick="return confirm('Kirim ulang ke Waka?')">
            🔁 Kirim Ulang ke Waka
        </button>
    </form>
    </td>

</tr>
<?php endwhile; ?>
<?php endif; ?>
</table>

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
    color: #1e3a8a;
    margin-bottom: 8px;
    text-align: center;
}

/* =====================
   PEMISAH
===================== */
hr {
    border: none;
    height: 1px;
    background: #cbd5e1;
    margin: 20px auto 30px auto;
    max-width: 1100px;
}

/* =====================
   TOMBOL KIRIM
===================== */
form {
    text-align: center;
    margin-bottom: 25px;
}

button {
    padding: 12px 22px;
    background: #1e3a8a;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(37,99,235,0.3);
    transition: background 0.25s ease, transform 0.2s ease;
}

button:hover {
    background: #2563eb;
    transform: translateY(-2px);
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
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}

/* HEADER */
th {
    background: #1e3a8a;
    color: white;
    padding: 12px 10px;
    font-size: 13px;
    text-align: center;
}

/* ISI */
td {
    padding: 12px 10px;
    font-size: 13px;
    border-bottom: 1px solid #e5e7eb;
    text-align: center;
}

/* Kolom teks rata kiri */
td:nth-child(3),
td:nth-child(7) {
    text-align: left;
}

/* Hover baris */
tr:hover td {
    background: #f1f5ff;
}

/* =====================
   STATUS
===================== */
td:nth-child(5) {
    font-weight: bold;
    color: #16a34a;
}

/* =====================
   STATUS LAPORAN
===================== */
td:nth-child(8) {
    font-weight: bold;
    color: #475569;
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
    color: #1e3a8a;
    margin-bottom: 8px;
    text-align: center;
}

/* =====================
   PEMISAH
===================== */
hr {
    border: none;
    height: 1px;
    background: #cbd5e1;
    margin: 20px auto 30px auto;
    max-width: 1100px;
}

/* =====================
   TOMBOL KIRIM
===================== */
form {
    text-align: center;
    margin-bottom: 25px;
}

button {
    padding: 12px 22px;
    background: #1e3a8a;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(37,99,235,0.3);
    transition: background 0.25s ease, transform 0.2s ease;
}

button:hover {
    background
<?php
include('../../config/koneksi.php');
?>

<?php if (isset($_GET['notif'])): ?>
<script>
<?php if ($_GET['notif'] == 'terkirim'): ?>
    alert("✅ Laporan berhasil dikirim ke Waka Sarpras");
<?php elseif ($_GET['notif'] == 'gagal'): ?>
    alert("❌ Laporan gagal dikirim");
<?php endif; ?>
</script>
<?php endif; ?>

<!DOCTYPE html>
<html>

<head>
    <title>Laporan Administrasi - TU</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 8px; }
        th { background: #f2f2f2; }
        h2 { margin-bottom: 5px; }
    </style>
</head>
<body>

<h2>📄 Laporan Administrasi</h2>
<hr>

<form action="kirim_laporan.php" method="post" 
      onsubmit="return confirm('Kirim laporan ke Waka Sarpras?')">
    <button type="submit">📤 Kirim ke Waka</button>
</form>
<br>

<table>
<tr>
    <th>No</th>
    <th>ID Survei</th>
    <th>Nama Barang</th>
    <th>Kondisi</th>
    <th>Status</th>
    <th>Tanggal</th>
    <th>Keterangan</th>
    <th>Status Laporan</th> 
</tr>


<?php
$no = 1;
$q = mysqli_query($conn,"
    SELECT s.*, b.nama_barang
    FROM survei_aset s
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE s.status_validasi = 'disetujui'
");

if(mysqli_num_rows($q) == 0){
    echo "<tr><td colspan='7' align='center'>Belum ada data</td></tr>";
} else {
    while($d = mysqli_fetch_assoc($q)){
        echo "
        <tr>
            <td>$no</td>
            <td>{$d['id_survei']}</td>
            <td>{$d['nama_barang']}</td>
            <td>{$d['kondisi_barang']}</td>
            <td>{$d['status_validasi']}</td>
            <td>{$d['tanggal_survei']}</td>
            <td>{$d['keterangan']}</td>
            <td>{$d['status_laporan']}</td>
        </tr>";
        $no++;
    }
}
?>
</table>

<br>
<a href="index.php">⬅ Kembali ke Dashboard TU</a>

</body>
</html>

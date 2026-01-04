<title>Laporan Kerusakan</title><style>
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
    color: #b91c1c;
    margin-bottom: 20px;
}

/* =====================
   INFO BARANG
===================== */
p {
    max-width: 600px;
    margin: 0 auto 10px auto;
    font-size: 14px;
    color: #334155;
}

p b {
    color: #0f172a;
}

/* =====================
   FORM CONTAINER
===================== */
form {
    background: #ffffff;
    max-width: 600px;
    margin: 20px auto 0 auto;
    padding: 30px 35px;
    border-radius: 12px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}

/* =====================
   TEXTAREA
===================== */
textarea {
    width: 100%;
    min-height: 120px;
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
    margin-top: 6px;
    resize: vertical;
    transition: border 0.2s ease, box-shadow 0.2s ease;
}

textarea:focus {
    outline: none;
    border-color: #dc2626;
    box-shadow: 0 0 0 3px rgba(220,38,38,0.2);
}

/* =====================
   BUTTON
===================== */
button {
    width: 100%;
    padding: 13px;
    background: #dc2626;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.25s ease, transform 0.2s ease;
}

button:hover {
    background: #b91c1c;
    transform: translateY(-2px);
}

/* =====================
   LINK KEMBALI
===================== */
a {
    display: inline-block;
    margin-top: 20px;
    color: #1e40af;
    font-weight: 500;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
</style>
<?php
require_once "../../config/koneksi.php";

$id = $_GET['id'];
$barang = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id'")
);

if (isset($_POST['simpan'])) {
    $ket = $_POST['keterangan'];

    mysqli_query($conn, "
        INSERT INTO arsip_dokumen 
        (nama_dokumen, jenis_dokumen, tanggal_arsip)
        VALUES 
        ('Laporan Kerusakan {$barang['nama_barang']}', 'Laporan', CURDATE())
    ");

    echo "<p><b>Laporan kerusakan berhasil disimpan.</b></p>";
}
?>

<h2>📝 Buat Laporan Kerusakan</h2>

<p><b>Barang:</b> <?= $barang['nama_barang'] ?></p>
<p><b>Kondisi:</b> <?= $barang['kondisi'] ?></p>

<form method="POST">
    Keterangan Kerusakan:<br>
    <textarea name="keterangan" required></textarea><br><br>

    <button name="simpan">Simpan Laporan</button>
</form>

<br>
<a href="laporan_rusak.php">⬅ Kembali</a>

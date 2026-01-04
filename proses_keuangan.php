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
    color: #14532d; /* hijau keuangan */
    margin-bottom: 25px;
}

/* =====================
   FORM CONTAINER
===================== */
form {
    background: #ffffff;
    max-width: 500px;
    margin: 0 auto 20px auto;
    padding: 30px 35px;
    border-radius: 14px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}

/* =====================
   INFO BARANG
===================== */
form p {
    font-size: 15px;
    margin-bottom: 18px;
    color: #0f172a;
}

form p b {
    color: #14532d;
}

/* =====================
   LABEL
===================== */
label {
    font-size: 14px;
    font-weight: bold;
    color: #0f172a;
}

/* =====================
   INPUT
===================== */
input[type="number"] {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    font-size: 15px;
    margin-top: 6px;
    transition: border 0.2s ease, box-shadow 0.2s ease;
}

input[type="number"]:focus {
    outline: none;
    border-color: #16a34a;
    box-shadow: 0 0 0 3px rgba(22,163,74,0.25);
}

/* =====================
   BUTTON
===================== */
button {
    width: 100%;
    margin-top: 10px;
    padding: 14px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.25s ease, transform 0.2s ease;
}

button:hover {
    background: #15803d;
    transform: translateY(-2px);
}

/* =====================
   LINK KEMBALI
===================== */
a[href*="pengajuan_masuk.php"] {
    display: inline-block;
    margin-top: 10px;
    color: #1e40af;
    font-weight: 500;
    text-decoration: none;
}

a[href*="pengajuan_masuk.php"]:hover {
    text-decoration: underline;
}
</style>
<?php
include('../../config/koneksi.php');

$id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nominal = (int)$_POST['nominal_dana'];

    mysqli_query($conn, "
        UPDATE pengajuan_uang
        SET 
            nominal_dana = $nominal,
            status_dana = 'disetujui',
            tanggal_proses = NOW()
        WHERE id_pengajuan = $id
    ");

    header("Location: pengajuan_masuk.php");
    exit;
}

// ambil data buat ditampilkan
$q = mysqli_query($conn, "
    SELECT b.nama_barang
    FROM pengajuan_uang p
    JOIN survei_aset s ON p.id_survei = s.id_survei
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE p.id_pengajuan = $id
");
$d = mysqli_fetch_assoc($q);
?>

<h2>⚙️ Proses Pengajuan Keuangan</h2>

<form method="post">
    <p><b>Barang:</b> <?= $d['nama_barang'] ?></p>

    <label>Nominal Dana (Rp)</label><br>
    <input type="number" name="nominal_dana" required><br><br>

    <button type="submit">✔️ Setujui Pengajuan</button>
</form>

<a href="pengajuan_masuk.php">⬅ Kembali</a>

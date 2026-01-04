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
   LABEL
===================== */
label {
    font-size: 14px;
    font-weight: bold;
    color: #0f172a;
}

/* =====================
   INPUT FILE
===================== */
input[type="file"] {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    font-size: 14px;
}

/* =====================
   BUTTON
===================== */
button {
    width: 100%;
    padding: 14px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 12px;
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
a[href*="index.php"] {
    display: inline-block;
    margin-top: 12px;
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
?>

<h2>📤 Upload Laporan Keuangan ke Kepsek</h2>

<form action="upload_laporan_ke_kepsek_aksi.php"
      method="post"
      enctype="multipart/form-data">

    <label>File Laporan (PDF)</label><br><br>
    <input type="file" name="file_pdf" accept="application/pdf" required>
    <br><br>

    <button type="submit">📨 Upload & Kirim ke Kepsek</button>
</form>

<br>
<a href="index.php">⬅ Kembali</a>

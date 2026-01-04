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
   FORM CONTAINER
===================== */
form {
    background: #ffffff;
    max-width: 600px;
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
   INPUT & SELECT
===================== */
select,
textarea {
    width: 100%;
    padding: 11px 12px;
    margin-top: 6px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
    background: #f8fafc;
    transition: border 0.2s ease, box-shadow 0.2s ease;
}

textarea {
    min-height: 90px;
    resize: vertical;
}

select:focus,
textarea:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.25);
}

/* =====================
   TOMBOL AJUKAN (BIRU)
===================== */
.btn-ajukan {
    width: 100%;
    padding: 14px;
    background: #2563eb;        /* biru utama */
    color: #ffffff;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 10px 22px rgba(37,99,235,0.35);
    transition: background 0.25s ease, transform 0.2s ease;
}

.btn-ajukan:hover {
    background: #1e40af;        /* biru gelap */
    transform: translateY(-2px);
}


/* =====================
   LINK KEMBALI
===================== */
a[href*="index.php"] {
    display: inline-block;
    margin-top: 15px;
    color: #1e40af;
    font-weight: 500;
    text-decoration: none;
}

a[href*="index.php"]:hover {
    text-decoration: underline;
}
</style>
<?php
session_start();
include('../../config/koneksi.php');

// ambil survei yang sudah diverifikasi waka
$q = mysqli_query($conn,"
    SELECT s.id_survei, b.nama_barang, s.kondisi_barang
    FROM survei_aset s
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE s.status_laporan = 'disetujui_waka'
");
?>

<h2>💰 Ajukan Perbaikan / Pengadaan ke Bendahara</h2>

<form method="POST" action="simpan_pengajuan.php">

    <label>Pilih Barang:</label><br>
    <select name="id_survei" required>
        <option value="">-- Pilih --</option>
        <?php while($d=mysqli_fetch_assoc($q)): ?>
            <option value="<?= $d['id_survei'] ?>">
                <?= $d['nama_barang'] ?> (<?= $d['kondisi_barang'] ?>)
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Jenis Pengajuan:</label><br>
    <select name="jenis_pengajuan" required>
        <option value="perbaikan">Perbaikan</option>
        <option value="pengadaan">Pengadaan</option>
    </select><br><br>

    <label>Keterangan:</label><br>
    <textarea name="keterangan" required></textarea><br><br>

    <button type="submit" class="btn-ajukan">
    📤 Ajukan ke Bendahara
    </button>
</form>

<br>
<a href="index.php">⬅ Kembali</a>

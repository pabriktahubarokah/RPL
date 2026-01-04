<?php
include('../../config/koneksi.php');

$q = mysqli_query($conn, "
    SELECT 
        s.id_survei,
        b.nama_barang,
        s.kondisi_barang,
        s.status_validasi
    FROM survei_aset s
    JOIN barang b ON s.id_barang = b.id_barang
    WHERE s.status_validasi = 'disetujui_tu'
    ORDER BY s.tanggal_survei DESC
");
?>
<h2>📋 Pengajuan Inventaris (Waka Sarpras)</h2>

<table border="1" cellpadding="6" cellspacing="0">
<tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Kondisi</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($q)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama_barang'] ?></td>
    <td><?= $d['kondisi_barang'] ?></td>
    <td><?= $d['status_validasi'] ?></td>
    <td>
        <a href="aksi_pengajuan.php?id=<?= $d['id_survei'] ?>&aksi=setujui">✅ Setujui</a> |
        <a href="aksi_pengajuan.php?id=<?= $d['id_survei'] ?>&aksi=tolak">❌ Tolak</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="index.php">⬅ Kembali</a>

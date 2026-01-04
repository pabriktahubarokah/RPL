
CREATE DATABASE IF NOT EXISTS inventaris_lengkap;
USE inventaris_lengkap;

CREATE TABLE roles (
 id_role INT PRIMARY KEY,
 nama_role VARCHAR(50)
);

INSERT INTO roles VALUES
(1,'Operator'),(2,'Tata Usaha'),(3,'Waka Sarpras'),
(4,'Bendahara'),(5,'Kepala Sekolah'),
(6,'Dinas Pendidikan'),(7,'Supplier');

CREATE TABLE users (
 id_user INT AUTO_INCREMENT PRIMARY KEY,
 nama_user VARCHAR(100),
 username VARCHAR(50),
 password VARCHAR(255),
 id_role INT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (id_role) REFERENCES roles(id_role)
);

CREATE TABLE survei_aset (
 id_survei INT AUTO_INCREMENT PRIMARY KEY,
 id_user INT,
 tanggal_survei DATE,
 kondisi_barang ENUM('layak','rusak'),
 keterangan TEXT,
 status_validasi ENUM('menunggu','disetujui','ditolak') DEFAULT 'menunggu',
 FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE validasi_sarpras (
 id_validasi INT AUTO_INCREMENT PRIMARY KEY,
 id_survei INT,
 id_user INT,
 status_validasi ENUM('disetujui','ditolak'),
 catatan TEXT,
 tanggal_validasi DATE,
 FOREIGN KEY (id_survei) REFERENCES survei_aset(id_survei),
 FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE pengajuan_dana (
 id_pengajuan INT AUTO_INCREMENT PRIMARY KEY,
 id_survei INT,
 tanggal_pengajuan DATE,
 jumlah_dana BIGINT,
 status_pengajuan ENUM('diajukan','disetujui','ditolak'),
 FOREIGN KEY (id_survei) REFERENCES survei_aset(id_survei)
);

CREATE TABLE keputusan_dinas (
 id_keputusan INT AUTO_INCREMENT PRIMARY KEY,
 id_pengajuan INT,
 keputusan ENUM('disetujui','ditolak'),
 tanggal_keputusan DATE,
 catatan TEXT,
 FOREIGN KEY (id_pengajuan) REFERENCES pengajuan_dana(id_pengajuan)
);

CREATE TABLE pembelian_aset (
 id_pembelian INT AUTO_INCREMENT PRIMARY KEY,
 id_pengajuan INT,
 tanggal_pembelian DATE,
 status_aset VARCHAR(50),
 FOREIGN KEY (id_pengajuan) REFERENCES pengajuan_dana(id_pengajuan)
);

CREATE TABLE supplier (
 id_supplier INT AUTO_INCREMENT PRIMARY KEY,
 nama_supplier VARCHAR(100),
 alamat TEXT,
 kontak VARCHAR(50)
);

CREATE TABLE log_aktivitas (
 id_log INT AUTO_INCREMENT PRIMARY KEY,
 id_user INT,
 aktivitas TEXT,
 tanggal_aktivitas TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE arsip_dokumen (
 id_arsip INT AUTO_INCREMENT PRIMARY KEY,
 id_user INT,
 jenis_dokumen VARCHAR(100),
 nama_file VARCHAR(255),
 path_file VARCHAR(255),
 tanggal_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE permissions (
 id_permission INT AUTO_INCREMENT PRIMARY KEY,
 nama_permission VARCHAR(100)
);

CREATE TABLE role_permissions (
 id_role INT,
 id_permission INT,
 PRIMARY KEY(id_role,id_permission),
 FOREIGN KEY (id_role) REFERENCES roles(id_role),
 FOREIGN KEY (id_permission) REFERENCES permissions(id_permission)
);

-- Database: db_perpustakaan
-- Script SQL untuk membuat database dan tabel

CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;

-- Tabel User
CREATE TABLE IF NOT EXISTS user (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    role ENUM('admin', 'anggota') NOT NULL DEFAULT 'anggota',
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    id_data_referensi INT NULL,
    FOREIGN KEY (id_data_referensi) REFERENCES anggota(id_anggota) ON DELETE SET NULL,
    INDEX idx_username (username),
    INDEX idx_role (role),
    INDEX idx_data_referensi (id_data_referensi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Anggota
CREATE TABLE IF NOT EXISTS anggota (
    id_anggota INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(20),
    tanggal_input DATE NOT NULL,
    foto_profil VARCHAR(255),
    INDEX idx_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Kategori Buku
CREATE TABLE IF NOT EXISTS kategori_buku (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    tanggal_input DATE NOT NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    dibuat_oleh INT,
    FOREIGN KEY (dibuat_oleh) REFERENCES user(id_user) ON DELETE SET NULL,
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Rak Buku
CREATE TABLE IF NOT EXISTS rak_buku (
    id_rak INT AUTO_INCREMENT PRIMARY KEY,
    kode_rak VARCHAR(50) NOT NULL UNIQUE,
    nama_rak VARCHAR(100) NOT NULL,
    lokasi_rak VARCHAR(255),
    kapasitas INT NOT NULL DEFAULT 0,
    status_rak ENUM('aktif', 'tidak aktif') NOT NULL DEFAULT 'aktif',
    INDEX idx_kode_rak (kode_rak),
    INDEX idx_status_rak (status_rak)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Buku
CREATE TABLE IF NOT EXISTS buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul_buku VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    sampul_buku VARCHAR(255),
    penulis VARCHAR(100),
    jumlah_stok INT NOT NULL DEFAULT 0,
    id_kategori INT,
    id_rak INT,
    status ENUM('tersedia', 'dipinjam', 'hilang') NOT NULL DEFAULT 'tersedia',
    FOREIGN KEY (id_kategori) REFERENCES kategori_buku(id_kategori) ON DELETE SET NULL,
    FOREIGN KEY (id_rak) REFERENCES rak_buku(id_rak) ON DELETE SET NULL,
    INDEX idx_judul (judul_buku),
    INDEX idx_status (status),
    INDEX idx_kategori (id_kategori),
    INDEX idx_rak (id_rak)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Peminjaman Detail
CREATE TABLE IF NOT EXISTS peminjaman_detail (
    id_peminjaman INT AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT NOT NULL,
    id_buku INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali_target DATE NOT NULL,
    tanggal_kembali_aktual DATE,
    id_admin_pinjam INT,
    status_pinjaman ENUM('dipinjam', 'kembali', 'terlambat') NOT NULL DEFAULT 'dipinjam',
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE CASCADE,
    FOREIGN KEY (id_buku) REFERENCES buku(id_buku) ON DELETE CASCADE,
    FOREIGN KEY (id_admin_pinjam) REFERENCES user(id_user) ON DELETE SET NULL,
    INDEX idx_anggota (id_anggota),
    INDEX idx_buku (id_buku),
    INDEX idx_status (status_pinjaman),
    INDEX idx_tanggal_pinjam (tanggal_pinjam)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Denda
CREATE TABLE IF NOT EXISTS denda (
    id_denda INT AUTO_INCREMENT PRIMARY KEY,
    id_peminjaman INT NOT NULL,
    jumlah_denda DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    tanggal_bayar DATETIME,
    deskripsi VARCHAR(255),
    status_bayar ENUM('belum lunas', 'lunas') NOT NULL DEFAULT 'belum lunas',
    id_admin_bayar INT,
    FOREIGN KEY (id_peminjaman) REFERENCES peminjaman_detail(id_peminjaman) ON DELETE CASCADE,
    FOREIGN KEY (id_admin_bayar) REFERENCES user(id_user) ON DELETE SET NULL,
    INDEX idx_peminjaman (id_peminjaman),
    INDEX idx_status (status_bayar)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Data Sample

-- Insert User Admin (password: password)
-- Note: Password di atas adalah hash dari 'password'
-- Untuk login, gunakan password: password
INSERT INTO user (username, password, nama, role, status, id_data_referensi) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', 'aktif', NULL);

-- Insert User Anggota (akan dibuat otomatis saat registrasi)
-- Contoh jika sudah ada anggota dengan id_anggota = 1:
-- INSERT INTO user (username, password, nama, role, status, id_data_referensi) VALUES
-- ('user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Anggota Satu', 'anggota', 'aktif', 1);

-- Note: Password di atas adalah hash dari 'password'
-- Untuk login, gunakan password: password
-- Atau ubah password di database sesuai kebutuhan

-- Insert Kategori
INSERT INTO kategori_buku (kategori, deskripsi, tanggal_input, status, dibuat_oleh) VALUES
('Fiksi', 'Buku-buku fiksi seperti novel, cerpen, dll', CURDATE(), 'aktif', 1),
('Non-Fiksi', 'Buku-buku non-fiksi seperti biografi, sejarah, dll', CURDATE(), 'aktif', 1),
('Pendidikan', 'Buku-buku pendidikan dan referensi', CURDATE(), 'aktif', 1),
('Teknologi', 'Buku-buku tentang teknologi dan komputer', CURDATE(), 'aktif', 1),
('Agama', 'Buku-buku keagamaan', CURDATE(), 'aktif', 1);

-- Insert Anggota
INSERT INTO anggota (nama, alamat, telepon, tanggal_input) VALUES
('Budi Santoso', 'Jl. Merdeka No. 123, Jakarta', '081234567890', CURDATE()),
('Siti Nurhaliza', 'Jl. Sudirman No. 456, Bandung', '081234567891', CURDATE()),
('Ahmad Fauzi', 'Jl. Gatot Subroto No. 789, Surabaya', '081234567892', CURDATE());

-- Insert Rak Buku
INSERT INTO rak_buku (kode_rak, nama_rak, lokasi_rak, kapasitas, status_rak) VALUES
('R001', 'Rak Fiksi', 'Lantai 1, Ruang Baca Utama', 500, 'aktif'),
('R002', 'Rak Non-Fiksi', 'Lantai 1, Ruang Baca Utama', 500, 'aktif'),
('R003', 'Rak Pendidikan', 'Lantai 2, Ruang Referensi', 300, 'aktif'),
('R004', 'Rak Teknologi', 'Lantai 2, Ruang Referensi', 200, 'aktif'),
('R005', 'Rak Agama', 'Lantai 1, Ruang Baca Utama', 150, 'aktif');

-- Insert Buku
INSERT INTO buku (judul_buku, deskripsi, penulis, jumlah_stok, id_kategori, status) VALUES
('Pemrograman Web dengan PHP', 'Buku panduan lengkap pemrograman web menggunakan PHP', 'John Doe', 10, 4, 'tersedia'),
('Belajar MySQL dari Dasar', 'Panduan lengkap untuk belajar database MySQL', 'Jane Smith', 8, 4, 'tersedia'),
('Novel Laskar Pelangi', 'Novel inspiratif tentang perjuangan anak-anak di Belitung', 'Andrea Hirata', 15, 1, 'tersedia'),
('Sejarah Indonesia Modern', 'Buku sejarah Indonesia dari masa kemerdekaan hingga sekarang', 'Prof. Ahmad', 5, 2, 'tersedia'),
('Matematika Dasar untuk SMA', 'Buku pelajaran matematika untuk siswa SMA', 'Dr. Budi', 12, 3, 'tersedia');


-- Update Database untuk menambahkan kolom id_data_referensi di tabel user
-- dan mengubah role dari 'user' menjadi 'anggota'

USE db_perpustakaan;

-- Tambah kolom id_data_referensi di tabel user
ALTER TABLE user 
ADD COLUMN id_data_referensi INT NULL AFTER status,
ADD FOREIGN KEY (id_data_referensi) REFERENCES anggota(id_anggota) ON DELETE SET NULL;

-- Update role yang ada dari 'user' menjadi 'anggota'
-- Hati-hati: Pastikan backup database dulu sebelum menjalankan query ini
-- ALTER TABLE user MODIFY COLUMN role ENUM('admin', 'anggota') NOT NULL DEFAULT 'anggota';

-- Jika ada data user dengan role 'user', update menjadi 'anggota'
UPDATE user SET role = 'anggota' WHERE role = 'user';

-- Update role enum (jika perlu)
-- Hapus constraint lama dan buat baru
ALTER TABLE user DROP CHECK IF EXISTS user_role_check;
ALTER TABLE user MODIFY COLUMN role ENUM('admin', 'anggota') NOT NULL DEFAULT 'anggota';

-- Catatan: 
-- 1. Backup database sebelum menjalankan script ini
-- 2. Pastikan tidak ada data yang akan hilang
-- 3. Setelah update, pastikan semua user dengan role 'user' sudah diupdate menjadi 'anggota'


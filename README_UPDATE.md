# Update Sistem - Fitur Baru

## Perubahan yang Dilakukan

### 1. Dashboard Anggota (Public)
- Dashboard anggota sekarang dapat diakses tanpa login (public)
- Semua pengunjung dapat melihat ketersediaan buku
- Fitur pencarian dan filter tetap berfungsi

### 2. Sistem Login untuk Aksi
- Ketika pengunjung ingin meminjam buku, sistem akan meminta login terlebih dahulu
- Setelah login, akan langsung diarahkan ke form pinjam buku
- Link "Login untuk Pinjam" muncul di setiap kartu buku

### 3. Form Registrasi Anggota
- Halaman registrasi baru di `auth/register.php`
- Form registrasi mengisi:
  - **Tabel anggota**: nama, alamat, telepon, foto_profil
  - **Tabel user**: username, password (di-hash), nama, role='anggota', id_data_referensi
- Setelah registrasi sukses, otomatis redirect ke halaman login

### 4. Update Struktur Database

#### Tabel User
- Menambahkan kolom `id_data_referensi` (INT, Foreign Key ke `anggota.id_anggota`)
- Mengubah ENUM role dari `('admin', 'user')` menjadi `('admin', 'anggota')`
- Default role sekarang `'anggota'`

#### Relasi
- `user.id_data_referensi` → `anggota.id_anggota`
- Setiap user dengan role 'anggota' memiliki referensi ke data anggota

### 5. Alur Sistem

#### Alur Registrasi:
1. Pengunjung klik "Daftar" di header
2. Isi form registrasi (data pribadi + data akun)
3. Sistem insert ke tabel `anggota` terlebih dahulu
4. Ambil `id_anggota` yang baru dibuat
5. Insert ke tabel `user` dengan `role='anggota'` dan `id_data_referensi=id_anggota`
6. Redirect ke halaman login

#### Alur Login:
1. User login dengan username dan password
2. Sistem cek role:
   - Jika `role='admin'` → redirect ke `admin/dashboard.php`
   - Jika `role='anggota'` → redirect ke `anggota/dashboard.php`
3. Jika ada parameter `redirect=pinjam&id=X`, setelah login langsung ke form pinjam

#### Alur Pinjam Buku:
1. Pengunjung (belum login) klik "Login untuk Pinjam" di kartu buku
2. Redirect ke login dengan parameter `redirect=pinjam&id=X`
3. Setelah login, langsung ke form pinjam buku
4. Isi form pinjam (tanggal pinjam, tanggal kembali)
5. Sistem insert ke `peminjaman_detail` dan update stok buku

## File yang Diperbarui

1. `index.php` - Redirect ke dashboard anggota (public)
2. `config/config.php` - Update fungsi `isAnggota()` untuk cek role 'anggota'
3. `anggota/dashboard.php` - Halaman public, tidak require login
4. `anggota/includes/header.php` - Tampilkan tombol Login/Daftar jika belum login
5. `anggota/detail.php` - Halaman detail buku (baru)
6. `anggota/pinjam.php` - Form pinjam buku (baru, require login)
7. `auth/login.php` - Handle redirect setelah login
8. `auth/register.php` - Form registrasi anggota (baru)
9. `database.sql` - Update struktur tabel user
10. `database_update.sql` - Script untuk update database yang sudah ada

## Cara Update Database yang Sudah Ada

Jika database sudah ada dan perlu diupdate:

1. Backup database terlebih dahulu!
2. Jalankan query di `database_update.sql`:
   ```sql
   ALTER TABLE user 
   ADD COLUMN id_data_referensi INT NULL AFTER status,
   ADD FOREIGN KEY (id_data_referensi) REFERENCES anggota(id_anggota) ON DELETE SET NULL;
   
   UPDATE user SET role = 'anggota' WHERE role = 'user';
   
   ALTER TABLE user MODIFY COLUMN role ENUM('admin', 'anggota') NOT NULL DEFAULT 'anggota';
   ```

## Testing

1. **Test Registrasi:**
   - Buka `auth/register.php`
   - Isi form dengan data lengkap
   - Cek apakah data masuk ke tabel `anggota` dan `user`
   - Cek apakah `id_data_referensi` terisi dengan benar

2. **Test Login:**
   - Login dengan akun yang baru dibuat
   - Pastikan redirect ke dashboard anggota
   - Cek apakah data anggota muncul di dashboard

3. **Test Pinjam Buku:**
   - Sebagai pengunjung (belum login), klik "Login untuk Pinjam"
   - Login, pastikan langsung ke form pinjam
   - Isi form dan submit
   - Cek apakah peminjaman tersimpan dan stok berkurang

## Catatan Penting

1. **Password Hashing**: Semua password di-hash menggunakan `password_hash()`
2. **Transaction**: Registrasi menggunakan transaction untuk memastikan data konsisten
3. **File Upload**: Foto profil opsional, validasi tipe file (JPG, PNG)
4. **Security**: SQL injection protection dengan `mysqli_real_escape_string()`
5. **User Experience**: Redirect otomatis setelah registrasi dan pinjam buku

## Troubleshooting

### Error: "Foreign key constraint fails"
- Pastikan tabel `anggota` sudah dibuat sebelum `user`
- Pastikan `id_data_referensi` mengacu ke `id_anggota` yang valid

### Error: "Unknown column 'id_data_referensi'"
- Jalankan script update database di `database_update.sql`

### Role tidak terdeteksi sebagai 'anggota'
- Pastikan di database role sudah diupdate menjadi 'anggota'
- Cek fungsi `isAnggota()` di `config/config.php`


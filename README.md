# Sistem Informasi Perpustakaan

Sistem informasi perpustakaan berbasis web dengan PHP Native yang memiliki dua role pengguna: Admin dan Anggota.

## Fitur Utama

### Dashboard Admin
- **Manajemen Buku**: CRUD lengkap untuk data buku
- **Manajemen Kategori**: CRUD untuk kategori buku
- **Manajemen Anggota**: CRUD untuk data anggota
- **Manajemen User**: CRUD untuk user sistem
- **Manajemen Peminjaman**: Kelola peminjaman dan pengembalian buku
- **Manajemen Denda**: Kelola denda keterlambatan

### Dashboard Anggota
- **Lihat Ketersediaan Buku**: Melihat daftar buku yang tersedia
- **Pencarian Buku**: Fitur search berdasarkan judul dan penulis
- **Filter Kategori**: Filter buku berdasarkan kategori
- **Lihat Peminjaman Aktif**: Melihat buku yang sedang dipinjam

## Struktur Database

Sistem menggunakan 6 tabel utama:
1. **user** - Data pengguna sistem (admin dan anggota)
2. **anggota** - Data anggota perpustakaan
3. **kategori_buku** - Kategori buku
4. **buku** - Data buku
5. **peminjaman_detail** - Detail peminjaman buku
6. **denda** - Data denda keterlambatan

## Instalasi

### 1. Persyaratan
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web Server (Apache/Nginx) atau Laragon/XAMPP

### 2. Setup Database
1. Buat database baru dengan nama `sistem_perpustakaan`
2. Import file `database.sql` ke database Anda
3. Atau jalankan query SQL yang ada di file `database.sql`

### 3. Konfigurasi
1. Buka file `config/database.php`
2. Sesuaikan konfigurasi database:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'db_perpustakaan');
   ```

3. Buka file `config/config.php`
4. Sesuaikan BASE_URL sesuai dengan path aplikasi Anda:
   ```php
   define('BASE_URL', 'http://localhost/Sistem_Perpustakaan/');
   ```

### 4. Folder Uploads
Pastikan folder `uploads` memiliki permission write:
- `uploads/buku/` - Untuk menyimpan sampul buku
- `uploads/anggota/` - Untuk menyimpan foto profil anggota

### 5. Akses Aplikasi
1. Buka browser dan akses: `http://localhost/Sistem_Perpustakaan/`
2. Login dengan kredensial yang sudah dibuat di database

## Struktur Folder

```
Sistem_Perpustakaan/
├── admin/              # Halaman admin
│   ├── buku/          # CRUD buku
│   ├── kategori/      # CRUD kategori
│   ├── anggota/       # CRUD anggota
│   ├── user/          # CRUD user
│   ├── peminjaman/    # Manajemen peminjaman
│   ├── denda/         # Manajemen denda
│   └── includes/      # Header dan footer admin
├── anggota/           # Halaman anggota
│   └── includes/      # Header dan footer anggota
├── assets/            # File CSS, JS, dan gambar
│   ├── css/
│   └── js/
├── auth/              # Halaman login dan logout
├── config/            # File konfigurasi
│   ├── database.php
│   └── config.php
├── uploads/           # Folder untuk file upload
│   ├── buku/
│   └── anggota/
└── index.php          # File utama
```

## Teknologi yang Digunakan

- **Backend**: PHP Native (Procedural)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Styling**: Custom CSS dengan desain modern dan responsive

## Keamanan

- Password di-hash menggunakan `password_hash()`
- Prepared statements untuk mencegah SQL injection
- Session management untuk autentikasi
- Validasi input pada form
- File upload validation

## Catatan Penting

1. Pastikan folder `uploads` memiliki permission yang tepat
2. Untuk production, ubah konfigurasi database dan pastikan keamanan server
3. Disarankan untuk menggunakan HTTPS
4. Backup database secara berkala

## Kontribusi

Silakan buat issue atau pull request jika ingin berkontribusi.

## Lisensi

Proyek ini dibuat untuk keperluan edukasi dan dapat digunakan secara bebas.


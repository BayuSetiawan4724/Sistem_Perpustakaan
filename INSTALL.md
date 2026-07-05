# Panduan Instalasi Sistem Informasi Perpustakaan

## Persyaratan Sistem

1. **Web Server**
   - Apache 2.4+ atau Nginx
   - PHP 7.4 atau lebih tinggi
   - MySQL 5.7+ atau MariaDB 10.2+

2. **Ekstensi PHP yang Diperlukan**
   - mysqli
   - gd (untuk manipulasi gambar)
   - mbstring
   - fileinfo

3. **Software yang Disarankan**
   - Laragon (Windows)
   - XAMPP (Windows/Mac/Linux)
   - WAMP (Windows)
   - MAMP (Mac)

## Langkah Instalasi

### 1. Download dan Extract

1. Download atau clone repository ini
2. Extract ke folder web server Anda
   - Laragon: `C:\laragon\www\Sistem_Perpustakaan`
   - XAMPP: `C:\xampp\htdocs\Sistem_Perpustakaan`
   - Linux: `/var/www/html/Sistem_Perpustakaan`

### 2. Setup Database

1. Buka phpMyAdmin atau MySQL client
2. Buat database baru dengan nama `sistem_perpustakaan`
3. Import file `database.sql` ke database yang baru dibuat
   - Atau copy-paste isi file `database.sql` dan jalankan di SQL tab

### 3. Konfigurasi Database

1. Buka file `config/database.php`
2. Sesuaikan konfigurasi sesuai dengan setup Anda:

```php
define('DB_HOST', 'localhost');      // Host database
define('DB_USER', 'root');            // Username database
define('DB_PASS', '');                // Password database
define('DB_NAME', 'db_perpustakaan'); // Nama database
```

### 4. Konfigurasi Base URL

1. Buka file `config/config.php`
2. Sesuaikan BASE_URL sesuai dengan path aplikasi Anda:

```php
// Untuk Laragon
define('BASE_URL', 'http://localhost/Sistem_Perpustakaan/');

// Untuk XAMPP
define('BASE_URL', 'http://localhost/Sistem_Perpustakaan/');

// Untuk subdomain atau domain
define('BASE_URL', 'http://perpustakaan.domain.com/');
```

### 5. Setup Folder Uploads

Pastikan folder `uploads` memiliki permission write:

**Windows:**
- Folder sudah otomatis memiliki permission write

**Linux/Mac:**
```bash
chmod -R 755 uploads/
chmod -R 755 uploads/buku/
chmod -R 755 uploads/anggota/
```

### 6. Akses Aplikasi

1. Start web server dan MySQL
2. Buka browser dan akses:
   ```
   http://localhost/Sistem_Perpustakaan/
   ```
3. Anda akan diarahkan ke halaman login

### 7. Login Default

Setelah import database, gunakan kredensial berikut:

**Admin:**
- Username: `admin`
- Password: `password`

**User (Anggota):**
- Username: `user1`
- Password: `password`

> **PENTING:** Segera ubah password setelah login pertama kali!

## Troubleshooting

### Error: "Access Denied" saat login
- Pastikan password di database sudah benar
- Jika password di-hash, pastikan menggunakan `password_verify()`
- Cek apakah user status = 'aktif'

### Error: "Cannot connect to database"
- Pastikan MySQL service sudah running
- Cek konfigurasi di `config/database.php`
- Pastikan database sudah dibuat dan di-import

### Error: "Failed to upload file"
- Pastikan folder `uploads` dan subfoldernya memiliki permission write
- Cek ukuran file tidak melebihi limit PHP (default 2MB)
- Cek setting `upload_max_filesize` di php.ini

### Error: "404 Not Found"
- Pastikan BASE_URL di `config/config.php` sudah benar
- Pastikan mod_rewrite sudah diaktifkan (untuk Apache)
- Cek file `.htaccess` sudah ada

### Gambar tidak muncul
- Pastikan path gambar sudah benar
- Cek apakah file sudah terupload di folder `uploads`
- Pastikan permission folder uploads sudah benar

## Konfigurasi PHP (Opsional)

Untuk meningkatkan performa dan keamanan, edit file `php.ini`:

```ini
; Upload settings
upload_max_filesize = 10M
post_max_size = 10M

; Session settings
session.gc_maxlifetime = 1440
session.cookie_httponly = 1

; Error reporting (untuk production, set ke 0)
display_errors = 0
error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT
```

## Backup Database

Disarankan untuk melakukan backup database secara berkala:

```bash
# Backup via command line
mysqldump -u root -p sistem_perpustakaan > backup_$(date +%Y%m%d).sql

# Atau via phpMyAdmin
# Export > Go
```

## Update Password

Untuk mengubah password user, jalankan query berikut di database:

```sql
-- Update password admin (password baru: admin123)
UPDATE user 
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE username = 'admin';
```

Atau gunakan fungsi PHP:
```php
$new_password = password_hash('password_baru', PASSWORD_DEFAULT);
```

## Support

Jika mengalami masalah, silakan:
1. Cek file log error PHP
2. Cek console browser untuk error JavaScript
3. Pastikan semua persyaratan sudah terpenuhi
4. Buat issue di repository jika diperlukan

## Catatan Keamanan

1. **Jangan** commit file `config/database.php` dengan kredensial production
2. Gunakan HTTPS untuk production
3. Ubah password default setelah instalasi
4. Backup database secara berkala
5. Update PHP dan MySQL ke versi terbaru
6. Gunakan firewall untuk melindungi server


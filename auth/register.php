<?php

/**
 * Halaman Registrasi Anggota
 * Form pendaftaran untuk anggota baru
 */

require_once __DIR__ . '/../config/config.php';

// Jika sudah login, redirect ke dashboard sesuai role
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('admin/dashboard.php');
    } else {
        redirect('anggota/dashboard.php');
    }
}

$error = '';
$success = '';

// Proses registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $telepon = mysqli_real_escape_string($conn, trim($_POST['telepon']));
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    
    
    // Validasi Nama
    if (empty($nama)) {
        $errors[] = 'Nama lengkap wajib diisi';
    } elseif (strlen($nama) < 3) {
        $errors[] = 'Nama minimal 3 karakter';
    } elseif (strlen($nama) > 100) {
        $errors[] = 'Nama maksimal 100 karakter';
    }
    
    // Validasi Alamat
    if (empty($alamat)) {
        $errors[] = 'Alamat wajib diisi';
    } elseif (strlen($alamat) < 10) {
        $errors[] = 'Alamat minimal 10 karakter';
    } elseif (strlen($alamat) > 500) {
        $errors[] = 'Alamat maksimal 500 karakter';
    }
    
    // Validasi Telepon
    if (empty($telepon)) {
        $errors[] = 'Telepon wajib diisi';
    } elseif (!preg_match('/^[0-9+\-\s()]+$/', $telepon)) {
        $errors[] = 'Format telepon tidak valid';
    } elseif (strlen($telepon) < 10 || strlen($telepon) > 20) {
        $errors[] = 'Telepon harus 10-20 karakter';
    }
    
    // Validasi Username
    if (empty($username)) {
        $errors[] = 'Username wajib diisi';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Username hanya boleh huruf, angka, dan underscore';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username minimal 3 karakter';
    } elseif (strlen($username) > 50) {
        $errors[] = 'Username maksimal 50 karakter';
    }
    
    // Validasi Password
    if (empty($password)) {
        $errors[] = 'Password wajib diisi';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter';
    } elseif (strlen($password) > 100) {
        $errors[] = 'Password maksimal 100 karakter';
    }
    
    // Validasi Konfirmasi Password
    if (empty($password_confirm)) {
        $errors[] = 'Konfirmasi password wajib diisi';
    } elseif ($password !== $password_confirm) {
        $errors[] = 'Password dan konfirmasi password tidak sama';
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    } else {
        // Cek username sudah ada atau belum
        $query_check = "SELECT * FROM user WHERE username = '$username'";
        $result_check = mysqli_query($conn, $query_check);

        if (mysqli_num_rows($result_check) > 0) {
            $error = 'Username sudah digunakan!';
        } else {
            // Handle upload foto profil
            $foto_profil = '';
            $upload_error = false; // Flag untuk error upload

            if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === 0) {
                $upload_dir = __DIR__ . '/../uploads/anggota/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $file_ext = strtolower(pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION));
                $file_name = time() . '_' . uniqid() . '.' . $file_ext;
                $target_file = $upload_dir . $file_name;
                $file_size = $_FILES['foto_profil']['size'];
                $max_size = 2 * 1024 * 1024; // 2MB

                // Validasi tipe file
                $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
                $allowed_extensions = ['jpg', 'jpeg', 'png'];
                $file_type = $_FILES['foto_profil']['type'];

                if (!in_array($file_ext, $allowed_extensions)) {
                    $error = "Format file tidak diizinkan. Hanya JPG, JPEG, PNG.";
                    $upload_error = true;
                } elseif (!in_array($file_type, $allowed_types)) {
                    $error = "Tipe file tidak diizinkan. Hanya JPG, JPEG, PNG.";
                    $upload_error = true;
                } elseif ($file_size > $max_size) {
                    $error = "Ukuran file maksimal 2MB.";
                    $upload_error = true;
                } else {
                    if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $target_file)) {
                        $foto_profil = $file_name;
                    } else {
                        $error = "Gagal mengupload foto profil.";
                        $upload_error = true;
                    }
                }
            }

            // Lanjutkan hanya jika tidak ada error upload
            if (!$upload_error) {

                // Hash password
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                // Mulai transaction
                mysqli_begin_transaction($conn);

                try {
                    // Insert ke tabel anggota
                    $query_anggota = "INSERT INTO anggota (nama, alamat, telepon, tanggal_input, foto_profil) 
                  VALUES ('$nama', '$alamat', '$telepon', CURDATE(), '$foto_profil')";

                    if (!mysqli_query($conn, $query_anggota)) {
                        throw new Exception('Gagal menyimpan data anggota: ' . mysqli_error($conn));
                    }

                    // Ambil ID anggota yang baru dibuat
                    $id_anggota = mysqli_insert_id($conn);

                    // PERBAIKAN UTAMA: Pastikan status di-insert dengan benar.
                    // Insert ke tabel user dengan role 'anggota' dan id_data_referensi
                    $query_user = "INSERT INTO user (username, password, nama, role, status, id_data_referensi) 
                 VALUES ('$username', '$password_hash', '$nama', 'anggota', 'Aktif', $id_anggota)"; // Nilai 'Aktif' diubah menjadi 'Aktif' (huruf kapital sesuai ENUM) atau 'aktif' jika menggunakan huruf kecil. Cek DB Anda. Diasumsikan 'Aktif'

                    if (!mysqli_query($conn, $query_user)) {
                        // PERBAIKAN: Jika error MySQL yang spesifik terjadi pada kolom user, munculkan pesan yang lebih jelas.
                        $db_error = mysqli_error($conn);
                        if (strpos($db_error, "Data truncated for column 'role'") !== false) {
                            throw new Exception('Kesalahan database: Nilai "anggota" pada kolom role tidak valid.');
                        } else {
                            throw new Exception('Gagal menyimpan data user: ' . $db_error);
                        }
                    }

                    // Commit transaction
                    mysqli_commit($conn);

                    $success = 'Registrasi berhasil! Silakan login dengan akun Anda.';

                    // Redirect ke login setelah 2 detik
                    header("Refresh: 2; url=login.php");
                    exit(); // PERBAIKAN: Tambahkan exit setelah header redirect

                } catch (Exception $e) {
                    // Rollback transaction
                    mysqli_rollback($conn);
                    $error = $e->getMessage();

                    // Hapus file foto jika sudah terupload tapi gagal insert
                    if ($foto_profil && file_exists($upload_dir . $foto_profil)) {
                        unlink($upload_dir . $foto_profil);
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Sistem Informasi Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/login.css">
    <script src="../assets/js/validation.js"></script>
</head>

<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>📚 Daftar Anggota</h1>
                <p>Buat akun baru untuk menjadi anggota perpustakaan</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                    <p>Mengarahkan ke halaman login...</p>
                </div>
            <?php else: ?>

                <form method="POST" action=""class="login-form" novalidate>
                    <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Data Pribadi</h3>

                    <div class="form-group">
                        <label for="nama">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" required
                            minlength="3" maxlength="100"
                            placeholder="Masukkan nama lengkap (min 3 karakter)"
                            value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
                            <div class="error-message"></div>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat *</label>
                        <textarea id="alamat" name="alamat" rows="3" required
                            minlength="10" maxlength="500"
                            placeholder="Masukkan alamat lengkap (min 10 karakter)"><?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : ''; ?></textarea>
                            <div class="error-message"></div>
                    </div>

                    <div class="form-group">
                        <label for="telepon">Telepon *</label>
                        <input type="tel" id="telepon" name="telepon" required
                            pattern="[0-9+\-\s()]+" minlength="10" maxlength="20"
                            placeholder="Contoh: 081234567890"
                            value="<?php echo isset($_POST['telepon']) ? htmlspecialchars($_POST['telepon']) : ''; ?>">
                            <div class="error-message"></div>
                        <small>Format: angka, +, -, spasi, atau kurung. 10-20 karakter</small>
                    </div>

                    <div class="form-group">
                        <label for="foto_profil">Foto Profil</label>
                        <input type="file" id="foto_profil" name="foto_profil"
                            accept="image/jpeg,image/png,image/jpg">
                       
                    </div>

                    <h3 style="margin-top: 1.5rem; margin-bottom: 1rem; color: var(--primary-color);">Data Akun</h3>

                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username" required
                            pattern="[a-zA-Z0-9_]+" minlength="3" maxlength="50"
                            placeholder="Hanya huruf, angka, dan underscore (min 3 karakter)"
                            autocomplete="username"
                            value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                            <div class="error-message"></div>
                        <small>Hanya huruf, angka, dan underscore. Minimal 3 karakter, maksimal 50 karakter</small>
                    </div>

                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" required
                            minlength="6" maxlength="100"
                            placeholder="Minimal 6 karakter" autocomplete="new-password">
                            <div class="error-message"></div>
                        <small>Minimal 6 karakter, maksimal 100 karakter</small>
                    </div>

                    <div class="form-group">
                        <label for="password_confirm">Konfirmasi Password *</label>
                        <input type="password" id="password_confirm" name="password_confirm" required
                            minlength="6" maxlength="100"
                            placeholder="Ulangi password" autocomplete="new-password">
                            <div class="error-message"></div>
                        <small>Harus sama dengan password</small>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" onclick="return validateRegisterForm();">Daftar</button>

                    <div style="text-align: center; margin-top: 1rem;">
                        <p>Sudah punya akun? <a href="login.php" style="color: var(--primary-color);">Login di sini</a></p>
                    </div>
                </form>

            <?php endif; ?>
        </div>
    </div>
</body>

</html>
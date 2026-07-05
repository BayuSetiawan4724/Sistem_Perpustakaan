<?php

/**
 * Halaman Login
 * Untuk autentikasi admin dan anggota
 */

// Debug: Cek apakah file bisa diakses
if (isset($_GET['debug'])) {
    echo "File login.php bisa diakses!<br>";
    echo "Path: " . __FILE__ . "<br>";
    echo "Request URI: " . $_SERVER['REQUEST_URI'] . "<br>";
    exit;
}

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

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    // Validasi input
    if (empty($username) || empty($password)) {
        $error = 'Username dan Password wajib diisi!';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $error = 'Username harus 3-50 karakter!';
    } elseif (empty($password)) {
        $error = 'Password wajib diisi!';
    } elseif (strlen($password) < 6 || strlen($password) > 100) {
        $error = 'Password harus 6-100 karakter!';
    } else {
        // Query untuk mencari user
        $query = "SELECT * FROM user WHERE username = '$username' AND status = 'aktif'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            // Verifikasi password
            // Cek apakah password sudah di-hash atau masih plain text
            $password_valid = false;
            if (password_verify($password, $user['password'])) {
                // Password sudah di-hash
                $password_valid = true;
            } elseif ($user['password'] === $password) {
                // Password masih plain text (untuk kompatibilitas)
                $password_valid = true;
            }

            if ($password_valid) {
                // Set session
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['role'] = $user['role'];

                // Redirect sesuai role atau redirect parameter
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '';
                $redirect_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

                if ($user['role'] === 'admin') {
                    redirect('admin/dashboard.php');
                } elseif ($user['role'] === 'anggota') {
                    if ($redirect === 'pinjam' && $redirect_id > 0) {
                        redirect('anggota/pinjam.php?id=' . $redirect_id);
                    } else {
                        redirect('anggota/dashboard.php');
                    }
                } else {
                    redirect('anggota/dashboard.php');
                }
            } else {
                $error = 'Username atau password salah!';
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
    <title>Login - Sistem Informasi Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/login.css">
    <script src="../assets/js/validation.js"></script>
</head>

<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1>📚 Sistem Perpustakaan</h1>
                <p>Silakan login untuk melanjutkan</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="login-form" novalidate>
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" required
                        minlength="3" maxlength="50"
                        placeholder="Masukkan username" autocomplete="username"
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required
                        minlength="6" maxlength="100"
                        placeholder="Masukkan password" autocomplete="current-password"
                        value="<?php echo isset($_POST['password']) ? htmlspecialchars($_POST['password']) : ''; ?>">
                    <div class="error-message"></div>
                </div>

                <button type="submit" class="btn btn-primary btn-block" onclick="return validateLoginForm();">Login</button>

                <div style="text-align: center; margin-top: 1rem;">
                    <p>Belum punya akun? <a href="register.php" style="color: var(--primary-color);">Daftar di sini</a></p>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
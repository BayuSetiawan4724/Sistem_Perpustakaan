<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
$query = "SELECT * FROM user WHERE id_user = $id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if (!$user) redirect('admin/user/index.php?message=User tidak ditemukan&type=error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $password = !empty($_POST['password']) ? $_POST['password'] : '';
    
    // Validasi
    $errors = [];
    
    if (empty($username)) {
        $errors[] = 'Username wajib diisi';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Username hanya boleh huruf, angka, dan underscore';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username minimal 3 karakter';
    } elseif (strlen($username) > 50) {
        $errors[] = 'Username maksimal 50 karakter';
    } else {
        // Cek username sudah ada (kecuali untuk user yang sedang di-edit)
        $query_check = "SELECT * FROM user WHERE username = '$username' AND id_user != $id";
        $result_check = mysqli_query($conn, $query_check);
        if (mysqli_num_rows($result_check) > 0) {
            $errors[] = 'Username sudah digunakan';
        }
    }
    
    if (!empty($password)) {
        if (strlen($password) < 6) {
            $errors[] = 'Password minimal 6 karakter';
        } elseif (strlen($password) > 100) {
            $errors[] = 'Password maksimal 100 karakter';
        }
    }
    
    if (empty($nama)) {
        $errors[] = 'Nama wajib diisi';
    } elseif (strlen($nama) < 3) {
        $errors[] = 'Nama minimal 3 karakter';
    } elseif (strlen($nama) > 100) {
        $errors[] = 'Nama maksimal 100 karakter';
    }
    
    if (empty($role) || !in_array($role, ['admin', 'anggota'])) {
        $errors[] = 'Role tidak valid';
    }
    
    if (empty($status) || !in_array($status, ['aktif', 'nonaktif'])) {
        $errors[] = 'Status tidak valid';
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    } else {
        $query = "UPDATE user SET username = '$username', nama = '$nama', role = '$role', status = '$status'";
        if (!empty($password)) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $query .= ", password = '$password_hash'";
        }
        $query .= " WHERE id_user = $id";
        
        if (mysqli_query($conn, $query)) {
            redirect('admin/user/index.php?message=User berhasil diupdate&type=success');
        } else {
            $error = 'Gagal mengupdate user: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="../../assets/js/validation.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="page-header">
            <h1>Edit User</h1>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
        <?php if (isset($error) && $error): ?>
            <div class="alert alert-error">
                <strong>Perhatikan:</strong><br>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" class="form" novalidate>
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username" required
                               pattern="[a-zA-Z0-9_]+" minlength="3" maxlength="50"
                               value="<?php echo htmlspecialchars($user['username']); ?>">
                        <small>Hanya huruf, angka, dan underscore. Minimal 3 karakter, maksimal 50 karakter</small>
                    </div>
                    <div class="form-group">
                        <label for="password">Password (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" id="password" name="password"
                               minlength="6" maxlength="100"
                               placeholder="Minimal 6 karakter jika ingin mengubah">
                        <small>Minimal 6 karakter, maksimal 100 karakter</small>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama *</label>
                        <input type="text" id="nama" name="nama" required
                               minlength="3" maxlength="100"
                               value="<?php echo htmlspecialchars($user['nama']); ?>">
                        <small>Minimal 3 karakter, maksimal 100 karakter</small>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="role">Role *</label>
                            <select id="role" name="role" required>
                                <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                <option value="anggota" <?php echo $user['role'] === 'anggota' ? 'selected' : ''; ?>>Anggota</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="aktif" <?php echo $user['status'] === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="nonaktif" <?php echo $user['status'] === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>


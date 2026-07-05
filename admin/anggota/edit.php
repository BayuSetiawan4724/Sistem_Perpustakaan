<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
$query = "SELECT * FROM anggota WHERE id_anggota = $id";
$result = mysqli_query($conn, $query);
$anggota = mysqli_fetch_assoc($result);

if (!$anggota) redirect('admin/anggota/index.php?message=Anggota tidak ditemukan&type=error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $telepon = mysqli_real_escape_string($conn, trim($_POST['telepon']));
    
    // Validasi
    $errors = [];
    
    if (empty($nama)) {
        $errors[] = 'Nama wajib diisi';
    } elseif (strlen($nama) < 3) {
        $errors[] = 'Nama minimal 3 karakter';
    } elseif (strlen($nama) > 100) {
        $errors[] = 'Nama maksimal 100 karakter';
    }
    
    if (empty($alamat)) {
        $errors[] = 'Alamat wajib diisi';
    } elseif (strlen($alamat) < 10) {
        $errors[] = 'Alamat minimal 10 karakter';
    } elseif (strlen($alamat) > 500) {
        $errors[] = 'Alamat maksimal 500 karakter';
    }
    
    if (empty($telepon)) {
        $errors[] = 'Telepon wajib diisi';
    } elseif (!preg_match('/^[0-9+\-\s()]+$/', $telepon)) {
        $errors[] = 'Format telepon tidak valid';
    } elseif (strlen($telepon) < 10 || strlen($telepon) > 20) {
        $errors[] = 'Telepon harus 10-20 karakter';
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    } else {
        $foto_profil = $anggota['foto_profil'];
        $upload_error = false;
        
        if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === 0) {
            $upload_dir = __DIR__ . '/../../uploads/anggota/';
            $file_ext = strtolower(pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION));
            $file_name = time() . '_' . uniqid() . '.' . $file_ext;
            $target_file = $upload_dir . $file_name;
            $file_size = $_FILES['foto_profil']['size'];
            $max_size = 2 * 1024 * 1024;
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            
            if (!in_array($file_ext, $allowed_extensions)) {
                $error = 'Format file tidak diizinkan. Hanya JPG, JPEG, PNG.';
                $upload_error = true;
            } elseif (!in_array($_FILES['foto_profil']['type'], $allowed_types)) {
                $error = 'Tipe file tidak diizinkan. Hanya JPG, JPEG, PNG.';
                $upload_error = true;
            } elseif ($file_size > $max_size) {
                $error = 'Ukuran file maksimal 2MB';
                $upload_error = true;
            } else {
                if ($foto_profil && file_exists($upload_dir . $foto_profil)) {
                    unlink($upload_dir . $foto_profil);
                }
                if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $target_file)) {
                    $foto_profil = $file_name;
                } else {
                    $error = 'Gagal mengupload foto profil';
                    $upload_error = true;
                }
            }
        }
        
        if (!$upload_error) {
            $query = "UPDATE anggota SET nama = '$nama', alamat = '$alamat', telepon = '$telepon', foto_profil = '$foto_profil' WHERE id_anggota = $id";
            if (mysqli_query($conn, $query)) {
                redirect('admin/anggota/index.php?message=Anggota berhasil diupdate&type=success');
            } else {
                $error = 'Gagal mengupdate anggota: ' . mysqli_error($conn);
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
    <title>Edit Anggota - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="../../assets/js/validation.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="page-header">
            <h1>Edit Anggota</h1>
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
                <form method="POST" enctype="multipart/form-data" class="form" novalidate>
                    <div class="form-group">
                        <label for="nama">Nama *</label>
                        <input type="text" id="nama" name="nama" required
                               minlength="3" maxlength="100"
                               value="<?php echo htmlspecialchars($anggota['nama']); ?>">
                        <small>Minimal 3 karakter, maksimal 100 karakter</small>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat *</label>
                        <textarea id="alamat" name="alamat" rows="3" required
                                  minlength="10" maxlength="500"><?php echo htmlspecialchars($anggota['alamat']); ?></textarea>
                        <small>Minimal 10 karakter, maksimal 500 karakter</small>
                    </div>
                    <div class="form-group">
                        <label for="telepon">Telepon *</label>
                        <input type="tel" id="telepon" name="telepon" required
                               pattern="[0-9+\-\s()]+" minlength="10" maxlength="20"
                               value="<?php echo htmlspecialchars($anggota['telepon']); ?>">
                        <small>Format: angka, +, -, spasi, atau kurung. 10-20 karakter</small>
                    </div>
                    <div class="form-group">
                        <label for="foto_profil">Foto Profil</label>
                        <?php if ($anggota['foto_profil']): ?>
                            <img src="../../uploads/anggota/<?php echo htmlspecialchars($anggota['foto_profil']); ?>" 
                                 style="max-width: 100px; margin-bottom: 10px; border-radius: 50%;">
                        <?php endif; ?>
                        <input type="file" id="foto_profil" name="foto_profil" 
                               accept="image/jpeg,image/png,image/jpg">
                        <small>Format: JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah</small>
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


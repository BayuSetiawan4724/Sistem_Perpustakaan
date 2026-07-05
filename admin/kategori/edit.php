<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
$query = "SELECT * FROM kategori_buku WHERE id_kategori = $id";
$result = mysqli_query($conn, $query);
$kategori = mysqli_fetch_assoc($result);

if (!$kategori) redirect('admin/kategori/index.php?message=Kategori tidak ditemukan&type=error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kategori_name = mysqli_real_escape_string($conn, trim($_POST['kategori']));
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Validasi
    $errors = [];
    
    if (empty($kategori_name)) {
        $errors[] = 'Nama kategori wajib diisi';
    } elseif (strlen($kategori_name) < 2) {
        $errors[] = 'Nama kategori minimal 2 karakter';
    } elseif (strlen($kategori_name) > 100) {
        $errors[] = 'Nama kategori maksimal 100 karakter';
    }
    
    if (strlen($deskripsi) > 500) {
        $errors[] = 'Deskripsi maksimal 500 karakter';
    }
    
    if (empty($status) || !in_array($status, ['aktif', 'nonaktif'])) {
        $errors[] = 'Status tidak valid';
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    } else {
        $query = "UPDATE kategori_buku SET kategori = '$kategori_name', deskripsi = '$deskripsi', status = '$status' WHERE id_kategori = $id";
        if (mysqli_query($conn, $query)) {
            redirect('admin/kategori/index.php?message=Kategori berhasil diupdate&type=success');
        } else {
            $error = 'Gagal mengupdate kategori: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="../../assets/js/validation.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="page-header">
            <h1>Edit Kategori</h1>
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
                        <label for="kategori">Nama Kategori *</label>
                        <input type="text" id="kategori" name="kategori" required
                               minlength="2" maxlength="100"
                               value="<?php echo htmlspecialchars($kategori['kategori']); ?>">
                        <small>Minimal 2 karakter, maksimal 100 karakter</small>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="500"><?php echo htmlspecialchars($kategori['deskripsi']); ?></textarea>
                        <small>Maksimal 500 karakter</small>
                    </div>
                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" required>
                            <option value="aktif" <?php echo $kategori['status'] === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="nonaktif" <?php echo $kategori['status'] === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                        </select>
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


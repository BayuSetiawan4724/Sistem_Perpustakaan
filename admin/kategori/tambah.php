<?php
/**
 * Halaman Tambah Kategori Buku
 */

require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$error = '';
$success = '';

// Proses tambah kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kategori = mysqli_real_escape_string($conn, trim($_POST['kategori']));
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $dibuat_oleh = $_SESSION['user_id'];
    
    // Validasi input
    $errors = [];
    
    if (empty($kategori)) {
        $errors[] = 'Nama kategori wajib diisi';
    } elseif (strlen($kategori) < 2) {
        $errors[] = 'Nama kategori minimal 2 karakter';
    } elseif (strlen($kategori) > 100) {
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
        // PERBAIKAN LOGIKA: Cek apakah nama kategori sudah ada
        $query_check = "SELECT id_kategori FROM kategori_buku WHERE kategori = '$kategori' LIMIT 1";
        $result_check = mysqli_query($conn, $query_check);

        if (mysqli_num_rows($result_check) > 0) {
            $error = "Gagal: Kategori '<strong>$kategori</strong>' sudah tersedia. Gunakan nama lain.";
        } else {
            // Jalankan Insert jika tidak ada duplikasi
            $query = "INSERT INTO kategori_buku (kategori, deskripsi, tanggal_input, status, dibuat_oleh) 
                      VALUES ('$kategori', '$deskripsi', NOW(), '$status', $dibuat_oleh)";
            
            if (mysqli_query($conn, $query)) {
                redirect('admin/kategori/index.php?message=Kategori berhasil ditambahkan&type=success');
            } else {
                $error = 'Gagal menambahkan kategori: ' . mysqli_error($conn);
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
    <title>Tambah Kategori - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="../../assets/js/validation.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Tambah Kategori</h1>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <strong>Peringatan:</strong><br>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" class="form" id="kategoriForm" novalidate>
                    <div class="form-group">
                        <label for="kategori">Nama Kategori *</label>
                        <input type="text" id="kategori" name="kategori" required
                               minlength="2" maxlength="100"
                               placeholder="Contoh: Novel, Sains, Biografi"
                               value="<?php echo isset($_POST['kategori']) ? htmlspecialchars($_POST['kategori']) : ''; ?>">
                        <div class="error-message"></div>
                        <small>Minimal 2 karakter, maksimal 100 karakter</small>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="500"
                                  placeholder="Masukkan deskripsi kategori (opsional)"><?php echo isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : ''; ?></textarea>
                        <div class="error-message"></div>
                        <small>Maksimal 500 karakter</small>
                    </div>

                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" required>
                            <option value="aktif" <?php echo (isset($_POST['status']) && $_POST['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="nonaktif" <?php echo (isset($_POST['status']) && $_POST['status'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                        </select>
                        <div class="error-message"></div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
<?php
/**
 * Halaman Tambah Rak Buku - Admin
 */
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$error = '';
$success = '';

// Proses tambah rak buku
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_rak = mysqli_real_escape_string($conn, strtoupper(trim($_POST['kode_rak'])));
    $nama_rak = mysqli_real_escape_string($conn, trim($_POST['nama_rak']));
    $lokasi_rak = mysqli_real_escape_string($conn, trim($_POST['lokasi_rak']));
    $kapasitas = intval($_POST['kapasitas']);
    $status_rak = mysqli_real_escape_string($conn, $_POST['status_rak']);
    
    // Validasi input server-side
    $errors = [];
    
    if (empty($kode_rak)) {
        $errors[] = 'Kode rak wajib diisi';
    } elseif (strlen($kode_rak) < 2) {
        $errors[] = 'Kode rak minimal 2 karakter';
    } elseif (strlen($kode_rak) > 50) {
        $errors[] = 'Kode rak maksimal 50 karakter';
    }
    
    if (empty($nama_rak)) {
        $errors[] = 'Nama rak wajib diisi';
    }
    
    if ($kapasitas < 0) {
        $errors[] = 'Kapasitas tidak boleh angka negatif';
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    } else {
        // PERBAIKAN LOGIKA: Cek apakah kode rak sudah ada di database
        $query_check = "SELECT id_rak FROM rak_buku WHERE kode_rak = '$kode_rak' LIMIT 1";
        $result_check = mysqli_query($conn, $query_check);

        if (mysqli_num_rows($result_check) > 0) {
            $error = "Gagal: Kode Rak '<strong>$kode_rak</strong>' sudah digunakan. Silakan gunakan kode lain.";
        } else {
            // Jalankan Insert jika data unik
            $query = "INSERT INTO rak_buku (kode_rak, nama_rak, lokasi_rak, kapasitas, status_rak) 
                      VALUES ('$kode_rak', '$nama_rak', '$lokasi_rak', $kapasitas, '$status_rak')";
            
            if (mysqli_query($conn, $query)) {
                redirect('admin/rak/index.php?message=Rak buku berhasil ditambahkan&type=success');
            } else {
                $error = 'Gagal menambahkan rak buku: ' . mysqli_error($conn);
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
    <title>Tambah Rak Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="../../assets/js/validation.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Tambah Rak Buku</h1>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <strong>Perhatian:</strong><br>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" class="form" id="tambahRakForm" novalidate>
                    <div class="form-group">
                        <label for="kode_rak">Kode Rak *</label>
                        <input type="text" id="kode_rak" name="kode_rak" required
                               minlength="2" maxlength="50"
                               placeholder="Contoh: RAK-01, A1"
                               value="<?php echo isset($_POST['kode_rak']) ? htmlspecialchars($_POST['kode_rak']) : ''; ?>">
                        <div class="error-message"></div>
                        <small>Gunakan kode unik untuk membedakan antar rak.</small>
                    </div>

                    <div class="form-group">
                        <label for="nama_rak">Nama Rak *</label>
                        <input type="text" id="nama_rak" name="nama_rak" required
                               minlength="2" maxlength="100"
                               placeholder="Contoh: Rak Buku Novel"
                               value="<?php echo isset($_POST['nama_rak']) ? htmlspecialchars($_POST['nama_rak']) : ''; ?>">
                        <div class="error-message"></div>
                    </div>

                    <div class="form-group">
                        <label for="lokasi_rak">Lokasi Rak</label>
                        <input type="text" id="lokasi_rak" name="lokasi_rak"
                               placeholder="Contoh: Lantai 2, Ruang Tengah"
                               value="<?php echo isset($_POST['lokasi_rak']) ? htmlspecialchars($_POST['lokasi_rak']) : ''; ?>">
                        <div class="error-message"></div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kapasitas">Kapasitas (Buku) *</label>
                            <input type="number" id="kapasitas" name="kapasitas" required
                                   min="0" placeholder="0"
                                   value="<?php echo isset($_POST['kapasitas']) ? htmlspecialchars($_POST['kapasitas']) : '0'; ?>">
                            <div class="error-message"></div>
                        </div>

                        <div class="form-group">
                            <label for="status_rak">Status *</label>
                            <select id="status_rak" name="status_rak" required>
                                <option value="aktif" <?php echo (isset($_POST['status_rak']) && $_POST['status_rak'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                <option value="tidak aktif" <?php echo (isset($_POST['status_rak']) && $_POST['status_rak'] == 'tidak aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                            </select>
                            <div class="error-message"></div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Rak</button>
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
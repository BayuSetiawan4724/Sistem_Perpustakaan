<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
$query = "SELECT * FROM rak_buku WHERE id_rak = $id";
$result = mysqli_query($conn, $query);
$rak = mysqli_fetch_assoc($result);

if (!$rak) redirect('admin/rak/index.php?message=Rak buku tidak ditemukan&type=error');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_rak = mysqli_real_escape_string($conn, trim($_POST['kode_rak']));
    $nama_rak = mysqli_real_escape_string($conn, trim($_POST['nama_rak']));
    $lokasi_rak = mysqli_real_escape_string($conn, trim($_POST['lokasi_rak']));
    $kapasitas = intval($_POST['kapasitas']);
    $status_rak = mysqli_real_escape_string($conn, $_POST['status_rak']);
    
    // Validasi
    $errors = [];
    
    if (empty($kode_rak)) {
        $errors[] = 'Kode rak wajib diisi';
    } elseif (strlen($kode_rak) < 2) {
        $errors[] = 'Kode rak minimal 2 karakter';
    } elseif (strlen($kode_rak) > 50) {
        $errors[] = 'Kode rak maksimal 50 karakter';
    } else {
        // Cek kode rak sudah ada atau belum (kecuali untuk rak ini)
        $query_check = "SELECT * FROM rak_buku WHERE kode_rak = '$kode_rak' AND id_rak != $id";
        $result_check = mysqli_query($conn, $query_check);
        if (mysqli_num_rows($result_check) > 0) {
            $errors[] = 'Kode rak sudah digunakan';
        }
    }
    
    if (empty($nama_rak)) {
        $errors[] = 'Nama rak wajib diisi';
    } elseif (strlen($nama_rak) < 2) {
        $errors[] = 'Nama rak minimal 2 karakter';
    } elseif (strlen($nama_rak) > 100) {
        $errors[] = 'Nama rak maksimal 100 karakter';
    }
    
    if (strlen($lokasi_rak) > 255) {
        $errors[] = 'Lokasi rak maksimal 255 karakter';
    }
    
    if ($kapasitas < 0) {
        $errors[] = 'Kapasitas tidak boleh negatif';
    } elseif ($kapasitas > 10000) {
        $errors[] = 'Kapasitas maksimal 10000 buku';
    }
    
    if (empty($status_rak) || !in_array($status_rak, ['aktif', 'tidak aktif'])) {
        $errors[] = 'Status tidak valid';
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    } else {
        $query = "UPDATE rak_buku SET kode_rak = '$kode_rak', nama_rak = '$nama_rak', 
                  lokasi_rak = '$lokasi_rak', kapasitas = $kapasitas, status_rak = '$status_rak' 
                  WHERE id_rak = $id";
        if (mysqli_query($conn, $query)) {
            redirect('admin/rak/index.php?message=Rak buku berhasil diupdate&type=success');
        } else {
            $error = 'Gagal mengupdate rak buku: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Rak Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="../../assets/js/validation.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="page-header">
            <h1>Edit Rak Buku</h1>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
        <?php if ($error): ?>
            <div class="alert alert-error">
                <strong>Perhatikan:</strong><br>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" class="form" id="editRakForm" novalidate>
                    <div class="form-group">
                        <label for="kode_rak">Kode Rak *</label>
                        <input type="text" id="kode_rak" name="kode_rak" required
                               minlength="2" maxlength="50"
                               pattern="^[A-Z0-9\-_]+$" title="Hanya huruf kapital, angka, dash, dan underscore"
                               value="<?php echo htmlspecialchars($rak['kode_rak']); ?>">
                        <div class="error-message"></div>
                    </div>
                    <div class="form-group">
                        <label for="nama_rak">Nama Rak *</label>
                        <input type="text" id="nama_rak" name="nama_rak" required
                               minlength="2" maxlength="100"
                               value="<?php echo htmlspecialchars($rak['nama_rak']); ?>">
                        <div class="error-message"></div>
                    </div>
                    <div class="form-group">
                        <label for="lokasi_rak">Lokasi Rak</label>
                        <input type="text" id="lokasi_rak" name="lokasi_rak"
                               maxlength="255"
                               value="<?php echo htmlspecialchars($rak['lokasi_rak'] ?? ''); ?>">
                        <div class="error-message"></div>
                    </div>
                    <div class="form-group">
                        <label for="kapasitas">Kapasitas (Jumlah Buku) *</label>
                        <input type="number" id="kapasitas" name="kapasitas" required
                               min="0" max="10000"
                               value="<?php echo htmlspecialchars($rak['kapasitas']); ?>">
                        <div class="error-message"></div>
                    </div>
                    <div class="form-group">
                        <label for="status_rak">Status *</label>
                        <select id="status_rak" name="status_rak" required>
                            <option value="aktif" <?php echo $rak['status_rak'] === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="tidak aktif" <?php echo $rak['status_rak'] === 'tidak aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
                        </select>
                        <div class="error-message"></div>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setupFormValidation('editRakForm');
        });
    </script>
</body>
</html>


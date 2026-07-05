<?php
/**
 * Halaman Tambah Buku
 */

require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$error = '';
$success = '';

// Proses tambah buku
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul_buku = mysqli_real_escape_string($conn, trim($_POST['judul_buku']));
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $penulis = mysqli_real_escape_string($conn, trim($_POST['penulis']));
    $jumlah_stok = isset($_POST['jumlah_stok']) && $_POST['jumlah_stok'] !== '' ? intval($_POST['jumlah_stok']) : null;
    $id_kategori = intval($_POST['id_kategori']);
    $id_rak = isset($_POST['id_rak']) && $_POST['id_rak'] != '' ? intval($_POST['id_rak']) : NULL;
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Validasi input
    $errors = [];
    
    if (empty($judul_buku)) {
        $errors[] = 'Judul buku wajib diisi';
    } elseif (strlen($judul_buku) < 3) {
        $errors[] = 'Judul buku minimal 3 karakter';
    } elseif (strlen($judul_buku) > 255) {
        $errors[] = 'Judul buku maksimal 255 karakter';
    }
    
    if (empty($penulis)) {
        $errors[] = 'Penulis wajib diisi';
    } elseif (strlen($penulis) < 2) {
        $errors[] = 'Penulis minimal 2 karakter';
    } elseif (strlen($penulis) > 100) {
        $errors[] = 'Penulis maksimal 100 karakter';
    }
    
    if (empty($id_rak) || $id_rak <= 0) {
        $errors[] = 'Rak wajib dipilih';
    }
    if (empty($id_kategori) || $id_kategori <= 0) {
        $errors[] = 'Kategori wajib dipilih';
    }
    
    if ($jumlah_stok === null || $jumlah_stok === '') {
        $errors[] = 'Jumlah stok wajib diisi';
    } elseif ($jumlah_stok < 0) {
        $errors[] = 'Jumlah stok tidak boleh negatif';
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    } else {
        // PERBAIKAN LOGIKA: Cek apakah judul buku sudah ada di database
        $query_check = "SELECT id_buku FROM buku WHERE judul_buku = '$judul_buku' LIMIT 1";
        $result_check = mysqli_query($conn, $query_check);

        if (mysqli_num_rows($result_check) > 0) {
            $error = "Gagal: Buku dengan judul '<strong>$judul_buku</strong>' sudah ada dalam sistem.";
        } else {
            // Handle upload sampul
            $sampul_buku = '';
            if (isset($_FILES['sampul_buku']) && $_FILES['sampul_buku']['error'] === 0) {
                $upload_dir = __DIR__ . '/../../uploads/buku/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_ext = strtolower(pathinfo($_FILES['sampul_buku']['name'], PATHINFO_EXTENSION));
                $file_name = time() . '_' . uniqid() . '.' . $file_ext;
                $target_file = $upload_dir . $file_name;
                
                $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
                $file_type = $_FILES['sampul_buku']['type'];
                $file_size = $_FILES['sampul_buku']['size'];
                $max_size = 2 * 1024 * 1024; // 2MB
                
                if (!in_array($file_type, $allowed_types)) {
                    $error = 'Format file tidak diizinkan. Hanya JPG, JPEG, PNG.';
                } elseif ($file_size > $max_size) {
                    $error = 'Ukuran file maksimal 2MB';
                } else {
                    if (move_uploaded_file($_FILES['sampul_buku']['tmp_name'], $target_file)) {
                        $sampul_buku = $file_name;
                    }
                }
            }
            
            if (empty($error)) {
                // Insert ke database
                $id_rak_value = $id_rak ? $id_rak : 'NULL';
                $query = "INSERT INTO buku (judul_buku, deskripsi, sampul_buku, penulis, jumlah_stok, id_kategori, id_rak, status) 
                          VALUES ('$judul_buku', '$deskripsi', '$sampul_buku', '$penulis', $jumlah_stok, $id_kategori, $id_rak_value, '$status')";
                
                if (mysqli_query($conn, $query)) {
                    redirect('admin/buku/index.php?message=Buku berhasil ditambahkan&type=success');
                } else {
                    $error = 'Gagal menambahkan buku: ' . mysqli_error($conn);
                }
            }
        }
    }
}

// Ambil data kategori untuk dropdown
$query_kategori = "SELECT * FROM kategori_buku WHERE status = 'aktif' ORDER BY kategori";
$result_kategori = mysqli_query($conn, $query_kategori);

// Ambil data rak buku untuk dropdown
$query_rak = "SELECT * FROM rak_buku WHERE status_rak = 'aktif' ORDER BY kode_rak";
$result_rak = mysqli_query($conn, $query_rak);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <script src="../../assets/js/validation.js"></script>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Tambah Buku Baru</h1>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" class="form" novalidate>
                    <div class="form-group">
                        <label for="judul_buku">Judul Buku *</label>
                        <input type="text" id="judul_buku" name="judul_buku" required 
                               placeholder="Masukkan judul buku"
                               value="<?php echo isset($_POST['judul_buku']) ? htmlspecialchars($_POST['judul_buku']) : ''; ?>">
                        <div class="error-message"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="penulis">Penulis *</label>
                        <input type="text" id="penulis" name="penulis" required 
                               placeholder="Masukkan nama penulis"
                               value="<?php echo isset($_POST['penulis']) ? htmlspecialchars($_POST['penulis']) : ''; ?>">
                        <div class="error-message"></div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="id_kategori">Kategori *</label>
                            <select id="id_kategori" name="id_kategori" required>
                                <option value="">Pilih Kategori</option>
                                <?php while ($kategori = mysqli_fetch_assoc($result_kategori)): ?>
                                    <option value="<?php echo $kategori['id_kategori']; ?>" 
                                            <?php echo (isset($_POST['id_kategori']) && $_POST['id_kategori'] == $kategori['id_kategori']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($kategori['kategori']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <div class="error-message"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="id_rak">Rak Buku *</label>
                            <select id="id_rak" name="id_rak" required>
                                <option value="">Pilih Rak Buku</option>
                                <?php while ($rak = mysqli_fetch_assoc($result_rak)): ?>
                                    <option value="<?php echo $rak['id_rak']; ?>" 
                                            <?php echo (isset($_POST['id_rak']) && $_POST['id_rak'] == $rak['id_rak']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($rak['kode_rak'] . ' - ' . $rak['nama_rak']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <div class="error-message"></div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="5" 
                                  placeholder="Masukkan deskripsi buku (opsional)"><?php echo isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="jumlah_stok">Jumlah Stok *</label>
                            <input type="number" id="jumlah_stok" name="jumlah_stok" required 
                                   min="0" placeholder="0"
                                   value="<?php echo isset($_POST['jumlah_stok']) ? intval($_POST['jumlah_stok']) : ''; ?>">
                            <div class="error-message"></div>
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select id="status" name="status" required>
                                <option value="tersedia" <?php echo (isset($_POST['status']) && $_POST['status'] == 'tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                                <option value="dipinjam" <?php echo (isset($_POST['status']) && $_POST['status'] == 'dipinjam') ? 'selected' : ''; ?>>Dipinjam</option>
                                <option value="hilang" <?php echo (isset($_POST['status']) && $_POST['status'] == 'hilang') ? 'selected' : ''; ?>>Hilang</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="sampul_buku">Sampul Buku</label>
                        <input type="file" id="sampul_buku" name="sampul_buku" accept="image/*">
                        <small>Format: JPG, PNG. Maksimal 2MB (Opsional)</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Buku</button>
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
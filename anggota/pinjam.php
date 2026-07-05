<?php
/**
 * Halaman Pinjam Buku
 * Form untuk meminjam buku (hanya untuk anggota yang sudah login)
 */

require_once __DIR__ . '/../config/config.php';
requireAnggota(); // Harus login sebagai anggota

$id_buku = intval($_GET['id'] ?? 0);
$error = '';
$success = '';

// Ambil data buku
$query_buku = "SELECT * FROM buku WHERE id_buku = $id_buku AND status = 'tersedia' AND jumlah_stok > 0";
$result_buku = mysqli_query($conn, $query_buku);
$buku = mysqli_fetch_assoc($result_buku);

if (!$buku) {
    redirect('anggota/dashboard.php?message=Buku tidak tersedia&type=error');
}

// Ambil data anggota
$user_id = $_SESSION['user_id'];
$query_user = "SELECT * FROM user WHERE id_user = $user_id";
$result_user = mysqli_query($conn, $query_user);
$user_data = mysqli_fetch_assoc($result_user);

$anggota = null;
if ($user_data && isset($user_data['id_data_referensi'])) {
    $query_anggota = "SELECT * FROM anggota WHERE id_anggota = " . intval($user_data['id_data_referensi']);
    $result_anggota = mysqli_query($conn, $query_anggota);
    $anggota = mysqli_fetch_assoc($result_anggota);
}

if (!$anggota) {
    redirect('anggota/dashboard.php?message=Data anggota tidak ditemukan&type=error');
}

// Proses pinjam
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal_pinjam = mysqli_real_escape_string($conn, $_POST['tanggal_pinjam']);
    $tanggal_kembali_target = mysqli_real_escape_string($conn, $_POST['tanggal_kembali_target']);
    
    // Cari admin yang aktif untuk id_admin_pinjam
    // Karena anggota meminjam sendiri, kita perlu admin yang bertanggung jawab
    $query_admin = "SELECT id_user FROM user WHERE role = 'admin' AND status = 'aktif' LIMIT 1";
    $result_admin = mysqli_query($conn, $query_admin);
    $admin_data = mysqli_fetch_assoc($result_admin);
    $id_admin_pinjam = $admin_data ? $admin_data['id_user'] : NULL;
    
    // Validasi lengkap
    $errors = [];
    
    if (empty($tanggal_pinjam)) {
        $errors[] = 'Tanggal pinjam wajib diisi';
    }
    
    if (empty($tanggal_kembali_target)) {
        $errors[] = 'Tanggal kembali wajib diisi';
    } elseif (!empty($tanggal_pinjam)) {
        $tgl_pinjam = strtotime($tanggal_pinjam);
        $tgl_kembali = strtotime($tanggal_kembali_target);
        
        if ($tgl_kembali <= $tgl_pinjam) {
            $errors[] = 'Tanggal kembali harus setelah tanggal pinjam';
        } else {
            $diff_days = floor(($tgl_kembali - $tgl_pinjam) / (60 * 60 * 24));
            if ($diff_days > 7) {
                $errors[] = 'Maksimal peminjaman 7 hari';
            }
        }
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    } else {
        // Cek stok lagi
        $query_check = "SELECT jumlah_stok FROM buku WHERE id_buku = $id_buku";
        $result_check = mysqli_query($conn, $query_check);
        $buku_check = mysqli_fetch_assoc($result_check);
        
        if ($buku_check && $buku_check['jumlah_stok'] > 0) {
            // Insert peminjaman
            $id_admin_value = $id_admin_pinjam ? $id_admin_pinjam : 'NULL';
            $query = "INSERT INTO peminjaman_detail (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali_target, id_admin_pinjam, status_pinjaman) 
                      VALUES (" . $anggota['id_anggota'] . ", $id_buku, '$tanggal_pinjam', '$tanggal_kembali_target', $id_admin_value, 'dipinjam')";
            
            if (mysqli_query($conn, $query)) {
                // Update stok buku
                $new_stok = $buku_check['jumlah_stok'] - 1;
                $status_buku = $new_stok > 0 ? 'tersedia' : 'dipinjam';
                mysqli_query($conn, "UPDATE buku SET jumlah_stok = $new_stok, status = '$status_buku' WHERE id_buku = $id_buku");
                
                $success = 'Buku berhasil dipinjam!';
                header("Refresh: 2; url=dashboard.php");
            } else {
                $error = 'Gagal meminjam buku: ' . mysqli_error($conn);
            }
        } else {
            $error = 'Stok buku habis!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/anggota.css">
    
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Pinjam Buku</h1>
            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
                <p>Mengarahkan ke dashboard...</p>
            </div>
        <?php else: ?>
        
        <div class="card">
            <div class="card-body">
                <div class="info-box" style="margin-bottom: 2rem;">
                    <h3>Informasi Buku</h3>
                    <p><strong>Judul:</strong> <?php echo htmlspecialchars($buku['judul_buku']); ?></p>
                    <p><strong>Penulis:</strong> <?php echo htmlspecialchars($buku['penulis']); ?></p>
                    <p><strong>Stok Tersedia:</strong> <?php echo $buku['jumlah_stok']; ?> buku</p>
                </div>
                
                <div class="info-box" style="margin-bottom: 2rem;">
                    <h3>Informasi Anggota</h3>
                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($anggota['nama']); ?></p>
                    <p><strong>Alamat:</strong> <?php echo htmlspecialchars($anggota['alamat']); ?></p>
                    <p><strong>Telepon:</strong> <?php echo htmlspecialchars($anggota['telepon']); ?></p>
                </div>
                
                <form method="POST" class="form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal_pinjam">Tanggal Pinjam *</label>
                            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required 
                                   value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="tanggal_kembali_target">Tanggal Kembali (Target) *</label>
                            <input type="date" id="tanggal_kembali_target" name="tanggal_kembali_target" required
                                   min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                                   max="<?php echo date('Y-m-d', strtotime('+7 days')); ?>">
                            <small>Maksimal 7 hari dari tanggal pinjam</small>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" onclick="return validatePinjamForm();">Pinjam Buku</button>
                        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
        
        <?php endif; ?>
    </div>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
    <script>
        // Set max date untuk tanggal kembali (7 hari dari tanggal pinjam)
        document.getElementById('tanggal_pinjam').addEventListener('change', function() {
            const tanggalPinjam = new Date(this.value);
            const maxDate = new Date(tanggalPinjam);
            maxDate.setDate(maxDate.getDate() + 7);
            
            const tanggalKembali = document.getElementById('tanggal_kembali_target');
            tanggalKembali.min = this.value;
            tanggalKembali.max = maxDate.toISOString().split('T')[0];
        });
    </script>
</body>
</html>


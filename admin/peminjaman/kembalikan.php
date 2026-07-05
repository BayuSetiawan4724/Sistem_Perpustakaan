<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal_kembali_aktual = mysqli_real_escape_string($conn, $_POST['tanggal_kembali_aktual']);
    $status_pinjaman = mysqli_real_escape_string($conn, $_POST['status_pinjaman']);
    
    // Ambil data peminjaman
    $query_pinjam = "SELECT * FROM peminjaman_detail WHERE id_peminjaman = $id";
    $result_pinjam = mysqli_query($conn, $query_pinjam);
    $pinjam = mysqli_fetch_assoc($result_pinjam);
    
    if ($pinjam) {
        // Update peminjaman
        $query = "UPDATE peminjaman_detail SET 
                  tanggal_kembali_aktual = '$tanggal_kembali_aktual',
                  status_pinjaman = '$status_pinjaman'
                  WHERE id_peminjaman = $id";
        
        if (mysqli_query($conn, $query)) {
            // Update stok buku
            $query_buku = "UPDATE buku SET jumlah_stok = jumlah_stok + 1, status = 'tersedia' WHERE id_buku = " . $pinjam['id_buku'];
            mysqli_query($conn, $query_buku);
            
            // Cek apakah terlambat dan buat denda jika perlu
            $tanggal_target = strtotime($pinjam['tanggal_kembali_target']);
            $tanggal_aktual = strtotime($tanggal_kembali_aktual);
            
            if ($tanggal_aktual > $tanggal_target) {
                $selisih_hari = floor(($tanggal_aktual - $tanggal_target) / (60 * 60 * 24));
                $jumlah_denda = $selisih_hari * 5000; // 5000 per hari
                
                $query_denda = "INSERT INTO denda (id_peminjaman, jumlah_denda, deskripsi, status_bayar, id_admin_bayar) 
                                VALUES ($id, $jumlah_denda, 'Denda keterlambatan $selisih_hari hari', 'belum lunas', " . $_SESSION['user_id'] . ")";
                mysqli_query($conn, $query_denda);
            }
            
            redirect('admin/peminjaman/index.php?message=Buku berhasil dikembalikan&type=success');
        }
    }
}

$query = "SELECT p.*, a.nama as nama_anggota, b.judul_buku 
          FROM peminjaman_detail p 
          LEFT JOIN anggota a ON p.id_anggota = a.id_anggota 
          LEFT JOIN buku b ON p.id_buku = b.id_buku 
          WHERE p.id_peminjaman = $id";
$result = mysqli_query($conn, $query);
$pinjam = mysqli_fetch_assoc($result);

if (!$pinjam || $pinjam['status_pinjaman'] !== 'dipinjam') {
    redirect('admin/peminjaman/index.php?message=Peminjaman tidak valid&type=error');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="page-header">
            <h1>Pengembalian Buku</h1>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="info-box">
                    <p><strong>Anggota:</strong> <?php echo htmlspecialchars($pinjam['nama_anggota']); ?></p>
                    <p><strong>Buku:</strong> <?php echo htmlspecialchars($pinjam['judul_buku']); ?></p>
                    <p><strong>Tanggal Pinjam:</strong> <?php echo date('d/m/Y', strtotime($pinjam['tanggal_pinjam'])); ?></p>
                    <p><strong>Target Kembali:</strong> <?php echo date('d/m/Y', strtotime($pinjam['tanggal_kembali_target'])); ?></p>
                </div>
                <form method="POST" class="form">
                    <div class="form-group">
                        <label>Tanggal Kembali Aktual *</label>
                        <input type="date" name="tanggal_kembali_aktual" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status_pinjaman" required>
                            <option value="kembali">Kembali</option>
                            <option value="terlambat">Terlambat</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>


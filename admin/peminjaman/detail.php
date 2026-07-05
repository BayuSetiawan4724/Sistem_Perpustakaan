<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
$query = "SELECT p.*, a.nama as nama_anggota, a.alamat, a.telepon, b.judul_buku, b.penulis, 
                 u.nama as admin_nama, u.role as admin_role
          FROM peminjaman_detail p 
          LEFT JOIN anggota a ON p.id_anggota = a.id_anggota 
          LEFT JOIN buku b ON p.id_buku = b.id_buku 
          LEFT JOIN user u ON p.id_admin_pinjam = u.id_user AND u.role = 'admin'
          WHERE p.id_peminjaman = $id";
$result = mysqli_query($conn, $query);
$pinjam = mysqli_fetch_assoc($result);

if (!$pinjam) redirect('admin/peminjaman/index.php?message=Peminjaman tidak ditemukan&type=error');

// Jika admin_nama tidak ada atau user bukan admin, gunakan nama admin yang sedang login
if (empty($pinjam['admin_nama']) || $pinjam['admin_role'] !== 'admin') {
    $pinjam['admin_nama'] = $_SESSION['nama']; // Nama admin yang sedang login
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peminjaman - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="page-header">
            <h1>Detail Peminjaman</h1>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="detail-grid">
                    <div>
                        <h3>Informasi Anggota</h3>
                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($pinjam['nama_anggota']); ?></p>
                        <p><strong>Alamat:</strong> <?php echo htmlspecialchars($pinjam['alamat']); ?></p>
                        <p><strong>Telepon:</strong> <?php echo htmlspecialchars($pinjam['telepon']); ?></p>
                    </div>
                    <div>
                        <h3>Informasi Buku</h3>
                        <p><strong>Judul:</strong> <?php echo htmlspecialchars($pinjam['judul_buku']); ?></p>
                        <p><strong>Penulis:</strong> <?php echo htmlspecialchars($pinjam['penulis']); ?></p>
                    </div>
                    <div>
                        <h3>Informasi Peminjaman</h3>
                        <p><strong>Tanggal Pinjam:</strong> <?php echo date('d/m/Y', strtotime($pinjam['tanggal_pinjam'])); ?></p>
                        <p><strong>Target Kembali:</strong> <?php echo date('d/m/Y', strtotime($pinjam['tanggal_kembali_target'])); ?></p>
                        <p><strong>Kembali Aktual:</strong> <?php echo $pinjam['tanggal_kembali_aktual'] ? date('d/m/Y', strtotime($pinjam['tanggal_kembali_aktual'])) : '-'; ?></p>
                        <p><strong>Status:</strong> 
                            <span class="badge badge-<?php 
                                echo $pinjam['status_pinjaman'] === 'dipinjam' ? 'warning' : 
                                    ($pinjam['status_pinjaman'] === 'kembali' ? 'success' : 'danger'); 
                            ?>">
                                <?php echo ucfirst($pinjam['status_pinjaman']); ?>
                            </span>
                        </p>
                        <p><strong>Admin:</strong> <?php echo htmlspecialchars($pinjam['admin_nama']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>


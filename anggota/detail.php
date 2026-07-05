<?php
/**
 * Halaman Detail Buku (Public)
 * Menampilkan detail lengkap buku
 */

require_once __DIR__ . '/../config/config.php';

$id_buku = intval($_GET['id'] ?? 0);

if ($id_buku <= 0) {
    redirect('anggota/dashboard.php');
}

$query = "SELECT b.*, k.kategori, r.nama_rak, r.lokasi_rak, r.kode_rak
          FROM buku b 
          LEFT JOIN kategori_buku k ON b.id_kategori = k.id_kategori 
          LEFT JOIN rak_buku r ON b.id_rak = r.id_rak
          WHERE b.id_buku = $id_buku";
$result = mysqli_query($conn, $query);
$buku = mysqli_fetch_assoc($result);

if (!$buku) {
    redirect('anggota/dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/anggota.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Detail Buku</h1>
            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-image">
                        <?php if ($buku['sampul_buku']): ?>
                            <img src="../uploads/buku/<?php echo htmlspecialchars($buku['sampul_buku']); ?>" 
                                 alt="Sampul Buku" class="book-cover">
                        <?php else: ?>
                            <div class="no-image">Tidak Ada Gambar</div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="detail-info">
                        <h2><?php echo htmlspecialchars($buku['judul_buku']); ?></h2>
                        <div class="detail-item">
                            <strong>Penulis:</strong>
                            <span><?php echo htmlspecialchars($buku['penulis']); ?></span>
                        </div>
                        <div class="detail-item">
                            <strong>Kategori:</strong>
                            <span><?php echo htmlspecialchars($buku['kategori'] ?? '-'); ?></span>
                        </div>
                        <div class="detail-item">
                            <strong>Rak:</strong>
                            <span>
                                <?php if ($buku['nama_rak']): ?>
                                    <?php if ($buku['kode_rak']): ?>
                                        <strong><?php echo htmlspecialchars($buku['kode_rak']); ?></strong> - 
                                    <?php endif; ?>
                                    <?php echo htmlspecialchars($buku['nama_rak']); ?>
                                    <?php if ($buku['lokasi_rak']): ?>
                                        <br><span style="color: #666; font-size: 0.9em; margin-left: 0;">📍 <?php echo htmlspecialchars($buku['lokasi_rak']); ?></span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="detail-item">
                            <strong>Jumlah Stok:</strong>
                            <span><?php echo $buku['jumlah_stok']; ?> buku</span>
                        </div>
                        <div class="detail-item">
                            <strong>Status:</strong>
                            <span class="badge badge-<?php 
                                echo $buku['status'] === 'tersedia' ? 'success' : 
                                    ($buku['status'] === 'dipinjam' ? 'warning' : 'danger'); 
                            ?>">
                                <?php echo ucfirst($buku['status']); ?>
                            </span>
                        </div>
                        <div class="detail-item">
                            <strong>Deskripsi:</strong>
                            <p><?php echo nl2br(htmlspecialchars($buku['deskripsi'] ?? 'Tidak ada deskripsi')); ?></p>
                        </div>
                        
                        <div class="detail-actions" style="margin-top: 2rem;">
                            <?php if (isLoggedIn() && isAnggota()): ?>
                                <?php if ($buku['status'] === 'tersedia' && $buku['jumlah_stok'] > 0): ?>
                                    <a href="pinjam.php?id=<?php echo $buku['id_buku']; ?>" class="btn btn-primary">Pinjam Buku</a>
                                <?php else: ?>
                                    <button class="btn btn-secondary" disabled>Buku Tidak Tersedia</button>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="<?php echo BASE_URL; ?>auth/login.php?redirect=pinjam&id=<?php echo $buku['id_buku']; ?>" class="btn btn-primary">Login untuk Pinjam</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>


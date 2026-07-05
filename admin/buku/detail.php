<?php
/**
 * Halaman Detail Buku
 */

require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id_buku = intval($_GET['id'] ?? 0);

$query = "SELECT b.*, k.kategori 
          FROM buku b 
          LEFT JOIN kategori_buku k ON b.id_kategori = k.id_kategori 
          WHERE b.id_buku = $id_buku";
$result = mysqli_query($conn, $query);
$buku = mysqli_fetch_assoc($result);

if (!$buku) {
    redirect('admin/buku/index.php?message=Buku tidak ditemukan&type=error');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Detail Buku</h1>
            <div>
                <a href="edit.php?id=<?php echo $buku['id_buku']; ?>" class="btn btn-warning">Edit</a>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-image">
                        <?php if ($buku['sampul_buku']): ?>
                            <img src="../../uploads/buku/<?php echo htmlspecialchars($buku['sampul_buku']); ?>" 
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
                            <p><?php echo nl2br(htmlspecialchars($buku['deskripsi'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="../../assets/js/main.js"></script>
</body>
</html>


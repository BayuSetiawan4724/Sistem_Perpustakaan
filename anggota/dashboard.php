<?php
/**
 * Dashboard Anggota (Public)
 * Halaman utama untuk melihat ketersediaan buku
 * Dapat diakses tanpa login, tapi aksi tertentu memerlukan login
 */

require_once __DIR__ . '/../config/config.php';
// Tidak require login - halaman public

// Ambil data anggota jika sudah login
$anggota = null;
$peminjaman_aktif = [];

if (isLoggedIn() && isAnggota()) {
    $user_id = $_SESSION['user_id'];
    $query_user = "SELECT * FROM user WHERE id_user = $user_id";
    $result_user = mysqli_query($conn, $query_user);
    $user_data = mysqli_fetch_assoc($result_user);
    
    // Ambil data anggota berdasarkan id_data_referensi
    if ($user_data && isset($user_data['id_data_referensi'])) {
        $query_anggota = "SELECT * FROM anggota WHERE id_anggota = " . intval($user_data['id_data_referensi']);
        $result_anggota = mysqli_query($conn, $query_anggota);
        $anggota = mysqli_fetch_assoc($result_anggota);
        
        // Peminjaman aktif anggota
        if ($anggota && isset($anggota['id_anggota'])) {
            $query_pinjam = "SELECT p.*, b.judul_buku, b.sampul_buku 
                             FROM peminjaman_detail p 
                             LEFT JOIN buku b ON p.id_buku = b.id_buku 
                             WHERE p.id_anggota = " . intval($anggota['id_anggota']) . " AND p.status_pinjaman = 'dipinjam' 
                             ORDER BY p.tanggal_pinjam DESC";
            $result_pinjam = mysqli_query($conn, $query_pinjam);
            if ($result_pinjam) {
                while ($row = mysqli_fetch_assoc($result_pinjam)) {
                    $peminjaman_aktif[] = $row;
                }
            }
        }
    }
}

// Search dan filter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$kategori_filter = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;

// Query buku
$query = "SELECT b.*, k.kategori 
          FROM buku b 
          LEFT JOIN kategori_buku k ON b.id_kategori = k.id_kategori 
          WHERE b.status = 'tersedia' AND b.jumlah_stok > 0";
          
if ($search) {
    $query .= " AND (b.judul_buku LIKE '%$search%' OR b.penulis LIKE '%$search%')";
}

if ($kategori_filter > 0) {
    $query .= " AND b.id_kategori = $kategori_filter";
}

$query .= " ORDER BY b.judul_buku";

$result = mysqli_query($conn, $query);

// Ambil kategori untuk filter
$query_kategori = "SELECT * FROM kategori_buku WHERE status = 'aktif' ORDER BY kategori";
$result_kategori = mysqli_query($conn, $query_kategori);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/anggota.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    
    <div class="container">
        <div class="welcome-section">
            <?php if (isLoggedIn() && isAnggota()): ?>
                <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h1>
            <?php else: ?>
                <h1>Selamat Datang di Perpustakaan</h1>
            <?php endif; ?>
            <p>Jelajahi koleksi buku perpustakaan kami</p>
        </div>
        
        <?php if (isLoggedIn() && isAnggota() && $peminjaman_aktif): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h2>📚 Buku yang Sedang Dipinjam</h2>
            </div>
            <div class="card-body">
                <div class="book-grid">
                    <?php foreach ($peminjaman_aktif as $pinjam): ?>
                    <div class="book-card">
                        <?php if ($pinjam['sampul_buku']): ?>
                            <img src="../uploads/buku/<?php echo htmlspecialchars($pinjam['sampul_buku']); ?>" 
                                 alt="Sampul" class="book-cover">
                        <?php else: ?>
                            <div class="book-placeholder">No Image</div>
                        <?php endif; ?>
                        <div class="book-info">
                            <h3><?php echo htmlspecialchars($pinjam['judul_buku']); ?></h3>
                            <p><strong>Tanggal Pinjam:</strong> <?php echo date('d/m/Y', strtotime($pinjam['tanggal_pinjam'])); ?></p>
                            <p><strong>Target Kembali:</strong> <?php echo date('d/m/Y', strtotime($pinjam['tanggal_kembali_target'])); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Search dan Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="search-form">
                    <div class="form-row">
                        <div class="form-group flex-1">
                            <input type="text" name="search" placeholder="Cari buku atau penulis..." 
                                   value="<?php echo htmlspecialchars($search); ?>" class="form-control">
                        </div>
                        <div class="form-group">
                            <select name="kategori" class="form-control">
                                <option value="0">Semua Kategori</option>
                                <?php 
                                mysqli_data_seek($result_kategori, 0);
                                while ($kat = mysqli_fetch_assoc($result_kategori)): 
                                ?>
                                    <option value="<?php echo $kat['id_kategori']; ?>" 
                                            <?php echo $kategori_filter == $kat['id_kategori'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($kat['kategori']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">🔍 Cari</button>
                            <a href="dashboard.php" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Daftar Buku -->
        <div class="card">
            <div class="card-header">
                <h2>📖 Koleksi Buku Tersedia</h2>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <div class="book-grid">
                        <?php while ($buku = mysqli_fetch_assoc($result)): ?>
                        <div class="book-card">
                            <?php if ($buku['sampul_buku']): ?>
                                <img src="../uploads/buku/<?php echo htmlspecialchars($buku['sampul_buku']); ?>" 
                                     alt="Sampul" class="book-cover">
                            <?php else: ?>
                                <div class="book-placeholder">No Image</div>
                            <?php endif; ?>
                            <div class="book-info">
                                <h3><?php echo htmlspecialchars($buku['judul_buku']); ?></h3>
                                <p class="book-author">✍️ <?php echo htmlspecialchars($buku['penulis']); ?></p>
                                <p class="book-category">📁 <?php echo htmlspecialchars($buku['kategori'] ?? 'Tidak ada kategori'); ?></p>
                                <p class="book-stock">📚 Stok: <?php echo $buku['jumlah_stok']; ?> buku</p>
                                <?php if ($buku['deskripsi']): ?>
                                    <p class="book-description"><?php echo htmlspecialchars(substr($buku['deskripsi'], 0, 100)) . '...'; ?></p>
                                <?php endif; ?>
                                <div class="book-actions">
                                    <a href="detail.php?id=<?php echo $buku['id_buku']; ?>" class="btn btn-info btn-sm">Detail</a>
                                    <?php if (isLoggedIn() && isAnggota()): ?>
                                        <?php if ($buku['status'] === 'tersedia' && $buku['jumlah_stok'] > 0): ?>
                                            <a href="pinjam.php?id=<?php echo $buku['id_buku']; ?>" class="btn btn-primary btn-sm">Pinjam Buku</a>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-sm" disabled>Tidak Tersedia</button>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a href="<?php echo BASE_URL; ?>auth/login.php?redirect=pinjam&id=<?php echo $buku['id_buku']; ?>" class="btn btn-primary btn-sm">Login untuk Pinjam</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <p>😔 Tidak ada buku yang tersedia</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>

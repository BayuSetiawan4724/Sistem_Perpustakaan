<?php
/**
 * Dashboard Admin
 * Halaman utama admin untuk melihat ringkasan data
 */

require_once __DIR__ . '/../config/config.php';
requireAdmin();

// Query untuk statistik
$stats = [];

// Total buku
$query_buku = "SELECT COUNT(*) as total FROM buku";
$result_buku = mysqli_query($conn, $query_buku);
$stats['buku'] = mysqli_fetch_assoc($result_buku)['total'];

// Total anggota
$query_anggota = "SELECT COUNT(*) as total FROM anggota";
$result_anggota = mysqli_query($conn, $query_anggota);
$stats['anggota'] = mysqli_fetch_assoc($result_anggota)['total'];

// Total peminjaman aktif
$query_pinjam = "SELECT COUNT(*) as total FROM peminjaman_detail WHERE status_pinjaman = 'dipinjam'";
$result_pinjam = mysqli_query($conn, $query_pinjam);
$stats['peminjaman'] = mysqli_fetch_assoc($result_pinjam)['total'];

// Total denda belum lunas
$query_denda = "SELECT COUNT(*) as total FROM denda WHERE status_bayar = 'belum lunas'";
$result_denda = mysqli_query($conn, $query_denda);
$stats['denda'] = mysqli_fetch_assoc($result_denda)['total'];

// Buku terbaru
$query_buku_baru = "SELECT b.*, k.kategori 
                    FROM buku b 
                    LEFT JOIN kategori_buku k ON b.id_kategori = k.id_kategori 
                    ORDER BY b.id_buku DESC 
                    LIMIT 5";
$result_buku_baru = mysqli_query($conn, $query_buku_baru);

// Peminjaman terbaru
$query_pinjam_baru = "SELECT p.*, a.nama as nama_anggota, b.judul_buku 
                      FROM peminjaman_detail p 
                      LEFT JOIN anggota a ON p.id_anggota = a.id_anggota 
                      LEFT JOIN buku b ON p.id_buku = b.id_buku 
                      ORDER BY p.tanggal_pinjam DESC 
                      LIMIT 5";
$result_pinjam_baru = mysqli_query($conn, $query_pinjam_baru);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Dashboard Admin</h1>
            <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</p>
        </div>
        
        <!-- Statistik Cards -->
        <div class="stats-grid">
            <div class="stat-card stat-primary">
                <div class="stat-icon">📚</div>
                <div class="stat-content">
                    <h3><?php echo $stats['buku']; ?></h3>
                    <p>Total Buku</p>
                </div>
            </div>
            
            <div class="stat-card stat-success">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <h3><?php echo $stats['anggota']; ?></h3>
                    <p>Total Anggota</p>
                </div>
            </div>
            
            <div class="stat-card stat-warning">
                <div class="stat-icon">📖</div>
                <div class="stat-content">
                    <h3><?php echo $stats['peminjaman']; ?></h3>
                    <p>Peminjaman Aktif</p>
                </div>
            </div>
            
            <div class="stat-card stat-danger">
                <div class="stat-icon">💰</div>
                <div class="stat-content">
                    <h3><?php echo $stats['denda']; ?></h3>
                    <p>Denda Belum Lunas</p>
                </div>
            </div>
        </div>
        
        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Buku Terbaru -->
            <div class="card">
                <div class="card-header">
                    <h2>Buku Terbaru</h2>
                    <a href="buku/index.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($buku = mysqli_fetch_assoc($result_buku_baru)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($buku['judul_buku']); ?></td>
                                    <td><?php echo htmlspecialchars($buku['kategori'] ?? '-'); ?></td>
                                    <td><?php echo $buku['jumlah_stok']; ?></td>
                                    <td>
                                        <span class="badge badge-<?php 
                                            echo $buku['status'] === 'tersedia' ? 'success' : 
                                                ($buku['status'] === 'dipinjam' ? 'warning' : 'danger'); 
                                        ?>">
                                            <?php echo ucfirst($buku['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Peminjaman Terbaru -->
            <div class="card">
                <div class="card-header">
                    <h2>Peminjaman Terbaru</h2>
                    <a href="peminjaman/index.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Anggota</th>
                                    <th>Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($pinjam = mysqli_fetch_assoc($result_pinjam_baru)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($pinjam['nama_anggota']); ?></td>
                                    <td><?php echo htmlspecialchars($pinjam['judul_buku']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($pinjam['tanggal_pinjam'])); ?></td>
                                    <td>
                                        <span class="badge badge-<?php 
                                            echo $pinjam['status_pinjaman'] === 'dipinjam' ? 'warning' : 
                                                ($pinjam['status_pinjaman'] === 'kembali' ? 'success' : 'danger'); 
                                        ?>">
                                            <?php echo ucfirst($pinjam['status_pinjaman']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
</body>
</html>


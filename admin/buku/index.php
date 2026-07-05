<?php
/**
 * Halaman Daftar Buku (Admin) dengan Pagination
 */

require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$message = '';
$message_type = '';

if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = isset($_GET['type']) ? $_GET['type'] : 'success';
}

// --- LOGIKA PAGINATION START ---
$limit = 10; // Jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page > 1) ? ($page * $limit) - $limit : 0;

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';

// Hitung total data untuk menentukan jumlah halaman
$query_total = "SELECT COUNT(*) AS total FROM buku b 
                LEFT JOIN kategori_buku k ON b.id_kategori = k.id_kategori";
if (!empty($search)) {
    $query_total .= " WHERE b.judul_buku LIKE '%$search%' OR b.penulis LIKE '%$search%' OR k.kategori LIKE '%$search%'";
}
$result_total = mysqli_query($conn, $query_total);
$total_data = mysqli_fetch_assoc($result_total)['total'];
$total_pages = ceil($total_data / $limit);
// --- LOGIKA PAGINATION END ---

// Query dengan LIMIT untuk pagination
$query = "SELECT b.*, k.kategori, r.kode_rak, r.nama_rak 
          FROM buku b 
          LEFT JOIN kategori_buku k ON b.id_kategori = k.id_kategori 
          LEFT JOIN rak_buku r ON b.id_rak = r.id_rak";

if (!empty($search)) {
    $query .= " WHERE b.judul_buku LIKE '%$search%' OR b.penulis LIKE '%$search%' OR k.kategori LIKE '%$search%'";
}

$query .= " ORDER BY b.id_buku DESC LIMIT $start, $limit";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <style>
        /* Style sederhana untuk pagination */
        .pagination { display: flex; list-style: none; padding: 20px 0; gap: 5px; justify-content: center; }
        .page-item a { padding: 8px 12px; border: 1px solid #ddd; text-decoration: none; color: #333; border-radius: 4px; }
        .page-item.active a { background-color: #007bff; color: white; border-color: #007bff; }
        .page-item.disabled a { color: #ccc; pointer-events: none; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Manajemen Buku</h1>
            <a href="tambah.php" class="btn btn-primary"><span>+</span> Tambah Buku</a>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="search-form">
                    <div class="form-row">
                        <div class="form-group flex-1">
                            <input type="text" name="search" placeholder="Cari judul buku, penulis, atau kategori..." 
                                   value="<?php echo htmlspecialchars($search); ?>" class="form-control">
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">🔍 Cari</button>
                            <?php if (!empty($search)): ?>
                                <a href="index.php" class="btn btn-secondary">Reset</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Sampul</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Rak</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Penyesuaian nomor agar berlanjut di tiap halaman
                            $no = $start + 1;
                            if (mysqli_num_rows($result) > 0):
                                while ($buku = mysqli_fetch_assoc($result)): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <?php if ($buku['sampul_buku']): ?>
                                        <img src="../../uploads/buku/<?php echo htmlspecialchars($buku['sampul_buku']); ?>" 
                                             alt="Sampul" class="img-thumbnail" style="width: 50px; height: 70px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="img-placeholder">No Image</div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($buku['judul_buku']); ?></td>
                                <td><?php echo htmlspecialchars($buku['penulis']); ?></td>
                                <td><?php echo htmlspecialchars($buku['kategori'] ?? '-'); ?></td>
                                <td><?php echo $buku['kode_rak'] ? htmlspecialchars($buku['kode_rak'] . ' - ' . $buku['nama_rak']) : '-'; ?></td>
                                <td><?php echo $buku['jumlah_stok']; ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        echo $buku['status'] === 'tersedia' ? 'success' : 
                                            ($buku['status'] === 'dipinjam' ? 'warning' : 'danger'); 
                                    ?>">
                                        <?php echo ucfirst($buku['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="detail.php?id=<?php echo $buku['id_buku']; ?>" class="btn btn-sm btn-info" title="Detail">👁️</a>
                                        <a href="edit.php?id=<?php echo $buku['id_buku']; ?>" class="btn btn-sm btn-warning" title="Edit">✏️</a>
                                        <a href="hapus.php?id=<?php echo $buku['id_buku']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus?')" title="Hapus">🗑️</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; 
                            else: ?>
                            <tr><td colspan="9" style="text-align: center;">Data tidak ditemukan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($total_pages > 1): ?>
                <ul class="pagination">
                    <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                        <a href="?page=<?php echo $page - 1; ?>&search=<?php echo $search; ?>">Prev</a>
                    </li>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                            <a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                        <a href="?page=<?php echo $page + 1; ?>&search=<?php echo $search; ?>">Next</a>
                    </li>
                </ul>
                <?php endif; ?>
                </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
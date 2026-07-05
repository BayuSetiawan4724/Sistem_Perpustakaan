<?php
/**
 * Halaman Daftar Rak Buku (Admin)
 */

require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$message = '';
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = isset($_GET['type']) ? $_GET['type'] : 'success';
}

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';

$query = "SELECT * FROM rak_buku";

if (!empty($search)) {
    $query .= " WHERE kode_rak LIKE '%$search%' OR nama_rak LIKE '%$search%' OR lokasi_rak LIKE '%$search%'";
}

$query .= " ORDER BY id_rak DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Rak Buku - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Manajemen Rak Buku</h1>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Rak Buku</a>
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
                            <input type="text" name="search" placeholder="Cari kode rak, nama rak, atau lokasi..." 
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
                                <th>Kode Rak</th>
                                <th>Nama Rak</th>
                                <th>Lokasi Rak</th>
                                <th>Kapasitas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($rak = mysqli_fetch_assoc($result)): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo htmlspecialchars($rak['kode_rak']); ?></strong></td>
                                <td><?php echo htmlspecialchars($rak['nama_rak']); ?></td>
                                <td><?php echo htmlspecialchars($rak['lokasi_rak'] ?? '-'); ?></td>
                                <td><?php echo number_format($rak['kapasitas']); ?> buku</td>
                                <td>
                                    <span class="badge badge-<?php echo $rak['status_rak'] === 'aktif' ? 'success' : 'danger'; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $rak['status_rak'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit.php?id=<?php echo $rak['id_rak']; ?>" 
                                           class="btn btn-sm btn-warning">✏️</a>
                                        <a href="hapus.php?id=<?php echo $rak['id_rak']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Yakin ingin menghapus rak buku ini?')">🗑️</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="../../assets/js/main.js"></script>
</body>
</html>


<?php
/**
 * Halaman Daftar Kategori (Admin)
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

$query = "SELECT k.*, u.nama as dibuat_oleh_nama 
          FROM kategori_buku k 
          LEFT JOIN user u ON k.dibuat_oleh = u.id_user";

if (!empty($search)) {
    $query .= " WHERE k.kategori LIKE '%$search%' OR k.deskripsi LIKE '%$search%'";
}

$query .= " ORDER BY k.id_kategori DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    
    <div class="container">
        <div class="page-header">
            <h1>Manajemen Kategori</h1>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Kategori</a>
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
                            <input type="text" name="search" placeholder="Cari kategori atau deskripsi..." 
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
                                <th>Kategori</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Dibuat Oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($kategori = mysqli_fetch_assoc($result)): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($kategori['kategori']); ?></td>
                                <td><?php echo htmlspecialchars(substr($kategori['deskripsi'], 0, 50)) . '...'; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $kategori['status'] === 'aktif' ? 'success' : 'danger'; ?>">
                                        <?php echo ucfirst($kategori['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($kategori['dibuat_oleh_nama'] ?? '-'); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit.php?id=<?php echo $kategori['id_kategori']; ?>" 
                                           class="btn btn-sm btn-warning">✏️</a>
                                        <a href="hapus.php?id=<?php echo $kategori['id_kategori']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Yakin ingin menghapus?')">🗑️</a>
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


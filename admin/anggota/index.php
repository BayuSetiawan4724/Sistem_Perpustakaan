<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$message = '';
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = isset($_GET['type']) ? $_GET['type'] : 'success';
}

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';

$query = "SELECT * FROM anggota";

if (!empty($search)) {
    $query .= " WHERE nama LIKE '%$search%' OR alamat LIKE '%$search%' OR telepon LIKE '%$search%'";
}

$query .= " ORDER BY id_anggota DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Anggota - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="page-header">
            <h1>Manajemen Anggota</h1>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Anggota</a>
        </div>
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="search-form">
                    <div class="form-row">
                        <div class="form-group flex-1">
                            <input type="text" name="search" placeholder="Cari nama, alamat, atau telepon..." 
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
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Telepon</th>
                                <th>Tanggal Input</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($anggota = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <?php if ($anggota['foto_profil']): ?>
                                        <img src="../../uploads/anggota/<?php echo htmlspecialchars($anggota['foto_profil']); ?>" 
                                             class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                                    <?php else: ?>
                                        <div class="img-placeholder" style="width: 50px; height: 50px; border-radius: 50%;">No Photo</div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($anggota['nama']); ?></td>
                                <td><?php echo htmlspecialchars($anggota['alamat']); ?></td>
                                <td><?php echo htmlspecialchars($anggota['telepon']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($anggota['tanggal_input'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit.php?id=<?php echo $anggota['id_anggota']; ?>" class="btn btn-sm btn-warning">✏️</a>
                                        <a href="hapus.php?id=<?php echo $anggota['id_anggota']; ?>" 
                                           class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">🗑️</a>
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


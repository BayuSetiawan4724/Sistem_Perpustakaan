<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$message = '';
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = isset($_GET['type']) ? $_GET['type'] : 'success';
}

$query = "SELECT p.*, a.nama as nama_anggota, b.judul_buku, 
                 u.nama as admin_nama, u.role as admin_role
          FROM peminjaman_detail p 
          LEFT JOIN anggota a ON p.id_anggota = a.id_anggota 
          LEFT JOIN buku b ON p.id_buku = b.id_buku 
          LEFT JOIN user u ON p.id_admin_pinjam = u.id_user AND u.role = 'admin'
          ORDER BY p.id_peminjaman DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Peminjaman - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="page-header">
            <h1>Manajemen Peminjaman</h1>
        </div>
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Target Kembali</th>
                                <th>Kembali Aktual</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($pinjam = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($pinjam['nama_anggota']); ?></td>
                                <td><?php echo htmlspecialchars($pinjam['judul_buku']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($pinjam['tanggal_pinjam'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($pinjam['tanggal_kembali_target'])); ?></td>
                                <td><?php echo $pinjam['tanggal_kembali_aktual'] ? date('d/m/Y', strtotime($pinjam['tanggal_kembali_aktual'])) : '-'; ?></td>
                                <td>
                                    <span class="badge badge-<?php 
                                        echo $pinjam['status_pinjaman'] === 'dipinjam' ? 'warning' : 
                                            ($pinjam['status_pinjaman'] === 'kembali' ? 'success' : 'danger'); 
                                    ?>">
                                        <?php echo ucfirst($pinjam['status_pinjaman']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($pinjam['status_pinjaman'] === 'dipinjam'): ?>
                                            <a href="kembalikan.php?id=<?php echo $pinjam['id_peminjaman']; ?>" 
                                               class="btn btn-sm btn-success">Kembalikan</a>
                                        <?php endif; ?>
                                        <a href="detail.php?id=<?php echo $pinjam['id_peminjaman']; ?>" 
                                           class="btn btn-sm btn-info">Detail</a>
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


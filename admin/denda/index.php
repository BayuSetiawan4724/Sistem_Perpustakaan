<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$message = '';
if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = isset($_GET['type']) ? $_GET['type'] : 'success';
}

$query = "SELECT d.*, p.id_anggota, a.nama as nama_anggota, b.judul_buku, u.nama as admin_nama 
          FROM denda d 
          LEFT JOIN peminjaman_detail p ON d.id_peminjaman = p.id_peminjaman 
          LEFT JOIN anggota a ON p.id_anggota = a.id_anggota 
          LEFT JOIN buku b ON p.id_buku = b.id_buku 
          LEFT JOIN user u ON d.id_admin_bayar = u.id_user 
          ORDER BY d.id_denda DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Denda - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="page-header">
            <h1>Manajemen Denda</h1>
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
                                <th>Jumlah Denda</th>
                                <th>Deskripsi</th>
                                <th>Tanggal Bayar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($denda = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($denda['nama_anggota']); ?></td>
                                <td><?php echo htmlspecialchars($denda['judul_buku']); ?></td>
                                <td>Rp <?php echo number_format($denda['jumlah_denda'], 0, ',', '.'); ?></td>
                                <td><?php echo htmlspecialchars($denda['deskripsi']); ?></td>
                                <td><?php echo $denda['tanggal_bayar'] ? date('d/m/Y H:i', strtotime($denda['tanggal_bayar'])) : '-'; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $denda['status_bayar'] === 'lunas' ? 'success' : 'danger'; ?>">
                                        <?php echo ucfirst($denda['status_bayar']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($denda['status_bayar'] === 'belum lunas'): ?>
                                        <a href="bayar.php?id=<?php echo $denda['id_denda']; ?>" 
                                           class="btn btn-sm btn-success">Bayar</a>
                                    <?php endif; ?>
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


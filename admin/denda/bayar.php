<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = "UPDATE denda SET 
              tanggal_bayar = NOW(),
              status_bayar = 'lunas',
              id_admin_bayar = " . $_SESSION['user_id'] . "
              WHERE id_denda = $id";
    
    if (mysqli_query($conn, $query)) {
        redirect('admin/denda/index.php?message=Denda berhasil dibayar&type=success');
    }
}

$query = "SELECT d.*, a.nama as nama_anggota, b.judul_buku 
          FROM denda d 
          LEFT JOIN peminjaman_detail p ON d.id_peminjaman = p.id_peminjaman 
          LEFT JOIN anggota a ON p.id_anggota = a.id_anggota 
          LEFT JOIN buku b ON p.id_buku = b.id_buku 
          WHERE d.id_denda = $id";
$result = mysqli_query($conn, $query);
$denda = mysqli_fetch_assoc($result);

if (!$denda || $denda['status_bayar'] === 'lunas') {
    redirect('admin/denda/index.php?message=Denda tidak valid&type=error');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Denda - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="container">
        <div class="page-header">
            <h1>Pembayaran Denda</h1>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="info-box">
                    <p><strong>Anggota:</strong> <?php echo htmlspecialchars($denda['nama_anggota']); ?></p>
                    <p><strong>Buku:</strong> <?php echo htmlspecialchars($denda['judul_buku']); ?></p>
                    <p><strong>Jumlah Denda:</strong> Rp <?php echo number_format($denda['jumlah_denda'], 0, ',', '.'); ?></p>
                    <p><strong>Deskripsi:</strong> <?php echo htmlspecialchars($denda['deskripsi']); ?></p>
                </div>
                <form method="POST" class="form">
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Konfirmasi Pembayaran</button>
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>


<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    // Cek apakah rak digunakan oleh buku
    $query_check = "SELECT COUNT(*) as total FROM buku WHERE id_rak = $id";
    $result_check = mysqli_query($conn, $query_check);
    $check = mysqli_fetch_assoc($result_check);
    
    if ($check && $check['total'] > 0) {
        redirect('admin/rak/index.php?message=Tidak dapat menghapus rak karena masih digunakan oleh ' . $check['total'] . ' buku&type=error');
    }
    
    $query = "DELETE FROM rak_buku WHERE id_rak = $id";
    if (mysqli_query($conn, $query)) {
        redirect('admin/rak/index.php?message=Rak buku berhasil dihapus&type=success');
    } else {
        redirect('admin/rak/index.php?message=Gagal menghapus rak buku: ' . mysqli_error($conn) . '&type=error');
    }
}
redirect('admin/rak/index.php?message=Gagal menghapus&type=error');
?>


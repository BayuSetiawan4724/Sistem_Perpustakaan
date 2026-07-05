<?php
/**
 * Halaman Hapus Buku
 */

require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id_buku = intval($_GET['id'] ?? 0);

if ($id_buku > 0) {
    // Ambil data buku untuk hapus file sampul
    $query = "SELECT sampul_buku FROM buku WHERE id_buku = $id_buku";
    $result = mysqli_query($conn, $query);
    $buku = mysqli_fetch_assoc($result);
    
    // Hapus file sampul jika ada
    if ($buku && $buku['sampul_buku']) {
        $file_path = __DIR__ . '/../../uploads/buku/' . $buku['sampul_buku'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    // Hapus dari database
    $query = "DELETE FROM buku WHERE id_buku = $id_buku";
    if (mysqli_query($conn, $query)) {
        redirect('admin/buku/index.php?message=Buku berhasil dihapus&type=success');
    } else {
        redirect('admin/buku/index.php?message=Gagal menghapus buku&type=error');
    }
} else {
    redirect('admin/buku/index.php?message=ID buku tidak valid&type=error');
}
?>


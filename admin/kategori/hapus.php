<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $query = "DELETE FROM kategori_buku WHERE id_kategori = $id";
    if (mysqli_query($conn, $query)) {
        redirect('admin/kategori/index.php?message=Kategori berhasil dihapus&type=success');
    }
}
redirect('admin/kategori/index.php?message=Gagal menghapus&type=error');
?>


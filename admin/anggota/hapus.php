<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $query = "SELECT foto_profil FROM anggota WHERE id_anggota = $id";
    $result = mysqli_query($conn, $query);
    $anggota = mysqli_fetch_assoc($result);
    if ($anggota && $anggota['foto_profil']) {
        $file_path = __DIR__ . '/../../uploads/anggota/' . $anggota['foto_profil'];
        if (file_exists($file_path)) unlink($file_path);
    }
    $query = "DELETE FROM anggota WHERE id_anggota = $id";
    if (mysqli_query($conn, $query)) {
        redirect('admin/anggota/index.php?message=Anggota berhasil dihapus&type=success');
    }
}
redirect('admin/anggota/index.php?message=Gagal menghapus&type=error');
?>


<?php
require_once __DIR__ . '/../../config/config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
if ($id > 0 && $id != $_SESSION['user_id']) {
    $query = "DELETE FROM user WHERE id_user = $id";
    if (mysqli_query($conn, $query)) {
        redirect('admin/user/index.php?message=User berhasil dihapus&type=success');
    }
}
redirect('admin/user/index.php?message=Gagal menghapus&type=error');
?>


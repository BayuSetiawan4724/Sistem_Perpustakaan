<?php
/**
 * Halaman Utama
 * Redirect ke dashboard anggota (public) atau sesuai role jika sudah login
 */

require_once __DIR__ . '/config/config.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('admin/dashboard.php');
    } else {
        redirect('anggota/dashboard.php');
    }
} else {
    // Jika belum login, redirect ke dashboard anggota (public)
    redirect('anggota/dashboard.php');
}
?>


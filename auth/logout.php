<?php
/**
 * File Logout
 * Untuk keluar dari sistem
 */

require_once __DIR__ . '/../config/config.php';

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman login
redirect('auth/login.php');
?>


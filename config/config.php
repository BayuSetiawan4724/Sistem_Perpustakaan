<?php
/**
 * File Konfigurasi Umum
 * Berisi pengaturan umum aplikasi
 */

// Memulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include file database
require_once __DIR__ . '/database.php';

// Base URL aplikasi (sesuaikan dengan path Anda)
define('BASE_URL', 'http://localhost/Sistem_Perpustakaan/');

// Path untuk upload file
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Fungsi untuk redirect
function redirect($url) {
    // Jika URL sudah lengkap dengan http, gunakan langsung
    if (strpos($url, 'http') === 0) {
        header("Location: " . $url);
    } else {
        // Jika relatif, tambahkan BASE_URL
        $base = rtrim(BASE_URL, '/');
        $url = ltrim($url, '/');
        header("Location: " . $base . '/' . $url);
    }
    exit();
}

// Fungsi untuk cek apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fungsi untuk cek role user
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Fungsi untuk cek role anggota
function isAnggota() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'anggota';
}

// Fungsi untuk require login
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('auth/login.php');
    }
}

// Fungsi untuk require admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        redirect('index.php');
    }
}

// Fungsi untuk require anggota
function requireAnggota() {
    requireLogin();
    if (!isAnggota()) {
        redirect('index.php');
    }
}
?>


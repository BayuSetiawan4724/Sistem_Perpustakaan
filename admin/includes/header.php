<?php
/**
 * Header untuk Admin
 */
?>
<header class="header">
    <div class="header-content">
        <div class="logo">
            <a href="<?php echo BASE_URL; ?>admin/dashboard.php" style="text-decoration: none; color: white;">
                <h2>📚 Sistem Perpustakaan</h2>
            </a>
        </div>
        
        <button class="mobile-menu-toggle" aria-label="Buka Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="nav-menu">
            <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
                Dashboard
            </a>
            <div class="nav-dropdown">
                <a href="#" class="nav-link">Master Data <span>▼</span></a>
                <div class="dropdown-menu">
                    <a href="<?php echo BASE_URL; ?>admin/buku/index.php">Buku</a>
                    <a href="<?php echo BASE_URL; ?>admin/kategori/index.php">Kategori</a>
                    <a href="<?php echo BASE_URL; ?>admin/rak/index.php">Rak Buku</a>
                    <a href="<?php echo BASE_URL; ?>admin/anggota/index.php">Anggota</a>
                    <a href="<?php echo BASE_URL; ?>admin/user/index.php">User</a>
                </div>
            </div>
            <a href="<?php echo BASE_URL; ?>admin/peminjaman/index.php" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'peminjaman') !== false ? 'active' : ''; ?>">
                Peminjaman
            </a>
            <a href="<?php echo BASE_URL; ?>admin/denda/index.php" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'denda') !== false ? 'active' : ''; ?>">
                Denda
            </a>
        </nav>
        <div class="header-actions">
            <div class="user-menu">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                <div class="user-dropdown">
                    <a href="<?php echo BASE_URL; ?>auth/logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>
</header>
<?php
/**
 * Header untuk Anggota (Public)
 * Pastikan BASE_URL sudah terdefinisi sebelum include file ini
 */
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/Sistem_Perpustakaan/');
}

// Pastikan BASE_URL tidak ada double slash
$base_url = rtrim(BASE_URL, '/') . '/';
$login_url = $base_url . 'auth/login.php';
$register_url = $base_url . 'auth/register.php';
?>
<header class="header header-anggota" id="main-header">
    <div class="header-content">
        <div class="logo">
            <a href="<?php echo $base_url; ?>anggota/dashboard.php" style="text-decoration: none; color: white; display: block;">
                <h2>📚 Sistem Perpustakaan</h2>
            </a>
        </div>
        <nav class="nav-menu">
            <a href="<?php echo $base_url; ?>anggota/dashboard.php" class="nav-link active">Dashboard</a>
        </nav>
        <div class="header-actions">
            <?php if (isLoggedIn() && isAnggota()): ?>
                <div class="user-menu" id="anggotaUserMenu">
                    <span class="user-name" id="anggotaUserNameDisplay"><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                    <div class="user-dropdown" id="anggotaLogoutMenu">
                        <a href="<?php echo $base_url; ?>auth/logout.php">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="auth-buttons" id="auth-buttons-container">
                    <a href="<?php echo $login_url; ?>" 
                       class="auth-link-login" 
                       id="btn-login"
                       data-url="<?php echo $login_url; ?>"
                       style="text-decoration: none !important; color: white !important; display: inline-block !important; position: relative; z-index: 9999 !important; pointer-events: auto !important; cursor: pointer !important; background-color: rgba(255, 255, 255, 0.25) !important; border: 2px solid rgba(255, 255, 255, 0.5) !important; padding: 0.5rem 1rem !important; border-radius: 0.5rem !important; font-size: 0.875rem !important; font-weight: 500 !important; margin-right: 0.5rem !important;">Login</a>
                    <a href="<?php echo $register_url; ?>" 
                       class="auth-link-register" 
                       id="btn-register"
                       data-url="<?php echo $register_url; ?>"
                       style="text-decoration: none !important; color: white !important; display: inline-block !important; position: relative; z-index: 9999 !important; pointer-events: auto !important; cursor: pointer !important; background-color: transparent !important; border: 2px solid rgba(255, 255, 255, 0.3) !important; padding: 0.5rem 1rem !important; border-radius: 0.5rem !important; font-size: 0.875rem !important; font-weight: 500 !important;">Daftar</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>
<script>
// Script untuk memastikan link bisa diklik - dijalankan dengan priority tinggi
(function() {
    'use strict';
    
    const loginUrl = '<?php echo $login_url; ?>';
    const registerUrl = '<?php echo $register_url; ?>';
    
    console.log('Auth buttons script loaded');
    console.log('Login URL:', loginUrl);
    console.log('Register URL:', registerUrl);
    
    function forceNavigation(url, element) {
        console.log('Force navigation to:', url);
        try {
            window.location.href = url;
        } catch(e) {
            console.error('Navigation error:', e);
            window.location = url;
        }
    }
    
    function setupButtons() {
        console.log('Setting up auth buttons...');
        
        const btnLogin = document.getElementById('btn-login');
        const btnRegister = document.getElementById('btn-register');
        
        console.log('Login button found:', !!btnLogin);
        console.log('Register button found:', !!btnRegister);
        
        if (btnLogin) {
            // Pastikan href benar
            btnLogin.setAttribute('href', loginUrl);
            btnLogin.href = loginUrl;
            
            // Tambahkan multiple event handlers
            btnLogin.onclick = function(e) {
                console.log('Login clicked - onclick');
                forceNavigation(loginUrl, this);
                return false;
            };
            
            btnLogin.addEventListener('click', function(e) {
                console.log('Login clicked - addEventListener');
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                forceNavigation(loginUrl, this);
                return false;
            }, true);
            
            btnLogin.addEventListener('mousedown', function(e) {
                console.log('Login mousedown');
                forceNavigation(loginUrl, this);
            }, true);
        }
        
        if (btnRegister) {
            // Pastikan href benar
            btnRegister.setAttribute('href', registerUrl);
            btnRegister.href = registerUrl;
            
            // Tambahkan multiple event handlers
            btnRegister.onclick = function(e) {
                console.log('Register clicked - onclick');
                forceNavigation(registerUrl, this);
                return false;
            };
            
            btnRegister.addEventListener('click', function(e) {
                console.log('Register clicked - addEventListener');
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                forceNavigation(registerUrl, this);
                return false;
            }, true);
            
            btnRegister.addEventListener('mousedown', function(e) {
                console.log('Register mousedown');
                forceNavigation(registerUrl, this);
            }, true);
        }
    }
    
    // Jalankan segera
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupButtons);
    } else {
        setupButtons();
    }
    
    // Juga jalankan setelah window load
    window.addEventListener('load', function() {
        console.log('Window loaded, setting up buttons again');
        setupButtons();
    });
    
    // Jalankan sekali lagi setelah sedikit delay untuk memastikan
    setTimeout(setupButtons, 100);
    setTimeout(setupButtons, 500);
    setTimeout(setupButtons, 1000);
})();
</script>

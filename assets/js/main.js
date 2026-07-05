/**
 * File JavaScript Utama
 * Fungsi-fungsi JavaScript untuk interaktivitas
 */

// Fungsi untuk menampilkan alert otomatis hilang setelah beberapa detik
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts setelah 5 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 5000);
    });
    
    // Konfirmasi sebelum hapus
    const deleteLinks = document.querySelectorAll('a[onclick*="confirm"]');
    deleteLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (!confirm('Yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });
    
    // Preview gambar sebelum upload
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(function(input) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Cari elemen preview atau buat baru
                    let preview = input.parentElement.querySelector('.image-preview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.className = 'image-preview';
                        preview.style.maxWidth = '200px';
                        preview.style.marginTop = '10px';
                        preview.style.borderRadius = '8px';
                        input.parentElement.appendChild(preview);
                    }
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    });
    
    // Smooth scroll untuk anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // Mobile menu toggle (jika diperlukan)
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');

    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            navMenu.classList.toggle('active');
            console.log('Menu Toggle Clicked');
        });
    }

    // Menutup menu saat klik di luar
    document.addEventListener('click', function(e) {
        if (navMenu.classList.contains('active')) {
            if (!navMenu.contains(e.target) && !mobileToggle.contains(e.target)) {
                navMenu.classList.remove('active');
            }
        }
    });


// Fungsi untuk format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
}

// Fungsi untuk validasi form
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(function(field) {
        if (!field.value.trim()) {
            isValid = false;
            field.style.borderColor = '#ef4444';
        } else {
            field.style.borderColor = '';
        }
    });
    
    return isValid;
}

// Fungsi untuk menampilkan loading
function showLoading() {
    const loading = document.createElement('div');
    loading.id = 'loading';
    loading.innerHTML = '<div class="spinner"></div>';
    loading.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    `;
    document.body.appendChild(loading);
}

// Fungsi untuk menyembunyikan loading
function hideLoading() {
    const loading = document.getElementById('loading');
    if (loading) {
        loading.remove();
    }
}
// --- DROPDOWN LOGIC START ---

    const navDropdown = document.querySelector('.nav-dropdown');
    const userMenu = document.querySelector('.user-menu');
    
    // Fungsi universal untuk menutup semua dropdown
    function closeAllDropdowns() {
        const menus = document.querySelectorAll('.dropdown-menu, .user-dropdown');
        menus.forEach(menu => {
            menu.classList.remove('show');
        });
    }

    // Toggle Master Data Dropdown
    if (navDropdown) {
        navDropdown.addEventListener('click', function(e) {
            // Mengambil menu dropdown yang ada di dalam .nav-dropdown
            const menu = this.querySelector('.dropdown-menu');
            
            // Mencegah klik pada elemen lain di dalam menu memicu penutupan
            if (!e.target.closest('.dropdown-menu')) {
                e.preventDefault();
                
                // Tutup dropdown lain, lalu toggle dropdown ini
                closeAllDropdowns();
                menu.classList.toggle('show');
            }
        });
    }

    // Toggle User/Logout Dropdown
    if (userMenu) {
        userMenu.addEventListener('click', function(e) {
            const menu = this.querySelector('.user-dropdown');
            
            if (!e.target.closest('.user-dropdown')) {
                e.preventDefault();
                
                // Tutup dropdown lain, lalu toggle dropdown ini
                closeAllDropdowns();
                menu.classList.toggle('show');
            }
        });
    }

    // Tutup dropdown saat klik di luar area menu
    document.addEventListener('click', function(e) {
        // Cek jika klik tidak berada di dalam area .nav-dropdown atau .user-menu
        if (!e.target.closest('.nav-dropdown') && !e.target.closest('.user-menu')) {
            closeAllDropdowns();
        }
    });

    // --- DROPDOWN LOGIC END ---
    // --- DROPDOWN LOGIC UNTUK ANGGOTA START ---

    const anggotaUserMenu = document.getElementById('anggotaUserMenu');
    const anggotaLogoutMenu = document.getElementById('anggotaLogoutMenu');
    const anggotaUserNameDisplay = document.getElementById('anggotaUserNameDisplay');

    // Fungsi universal untuk menutup semua dropdown (jika belum didefinisikan)
    function closeAllDropdowns() {
        // Asumsi fungsi ini sudah didefinisikan dan menutup semua menu
        const allMenus = document.querySelectorAll('.dropdown-menu, .user-dropdown');
        allMenus.forEach(menu => {
            menu.classList.remove('show');
        });
    }

    if (anggotaUserMenu && anggotaLogoutMenu) {
        // Toggle User/Logout Dropdown Anggota saat nama diklik
        anggotaUserMenu.addEventListener('click', function(e) {
            
            // Mencegah klik di dalam menu itu sendiri menutupnya (kecuali klik link logout)
            if (!e.target.closest('a')) {
                 e.preventDefault(); 
            }
            
            // Tutup semua dropdown lain dan toggle dropdown ini
            closeAllDropdowns();
            anggotaLogoutMenu.classList.toggle('show');
        });
    }

    // Tambahkan logic penutupan untuk klik di luar area
    document.addEventListener('click', function(e) {
        // Cek jika klik tidak berada di dalam area user-menu Anggota
        if (anggotaUserMenu && !anggotaUserMenu.contains(e.target)) {
            anggotaLogoutMenu.classList.remove('show');
        }
        
        // Pastikan logic penutupan admin dropdown juga ada di sini jika main.js digunakan oleh admin
    });

    // --- DROPDOWN LOGIC UNTUK ANGGOTA END ---
});

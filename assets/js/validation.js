/**
 * File JavaScript untuk Validasi Form
 * Validasi client-side untuk semua form di aplikasi
 */

// Fungsi untuk validasi form registrasi
function validateRegisterForm() {
    const nama = document.getElementById('nama');
    const alamat = document.getElementById('alamat');
    const telepon = document.getElementById('telepon');
    const username = document.getElementById('username');
    const password = document.getElementById('password');
    const passwordConfirm = document.getElementById('password_confirm');
    const fotoProfil = document.getElementById('foto_profil');
    
    let isValid = true;
    
    // Validasi Nama
    if (!nama.value.trim()) {
        setFieldError(nama, true, 'Nama lengkap wajib diisi');
        isValid = false;
    } else if (nama.value.trim().length < 3) {
        setFieldError(nama, true, 'Nama minimal 3 karakter');
        isValid = false;
    } else if (nama.value.trim().length > 100) {
        setFieldError(nama, true, 'Nama maksimal 100 karakter');
        isValid = false;
    } else {
       setFieldError(nama, false);
    }
    
    // Validasi Alamat
    if (!alamat.value.trim()) {
        setFieldError(alamat, true, 'Alamat wajib diisi');
        isValid = false;
    } else if (alamat.value.trim().length < 10) {
        setFieldError(alamat, true, 'Alamat minimal 10 karakter');
        isValid = false;
    } else if (alamat.value.trim().length > 500) {
        setFieldError(alamat, true, 'Alamat maksimal 500 karakter');
        isValid = false;
    } else {
        setFieldError(alamat, false);
    }
    
    // Validasi Telepon
    const teleponPattern = /^[0-9+\-\s()]+$/;
    if (!telepon.value.trim()) {
        setFieldError(telepon, true, 'Telepon wajib diisi');
        isValid = false;
    } else if (!teleponPattern.test(telepon.value.trim())) {
        setFieldError(telepon, true, 'Format telepon tidak valid');
        isValid = false;
    } else if (telepon.value.trim().length < 10 || telepon.value.trim().length > 20) {
        setFieldError(telepon, true, 'Telepon harus 10-20 karakter');
        isValid = false;
    } else {
        setFieldError(telepon, false);
    }
    
    // Validasi Username
    const usernamePattern = /^[a-zA-Z0-9_]+$/;
    if (!username.value.trim()) {
        setFieldError(username, true, 'Username wajib diisi');
        isValid = false;
    } else if (!usernamePattern.test(username.value.trim())) {
        setFieldError(username, true, 'Username hanya boleh huruf, angka, dan underscore');
        isValid = false;
    } else if (username.value.trim().length < 3) {
        setFieldError(username, true, 'Username minimal 3 karakter');
        isValid = false;
    } else if (username.value.trim().length > 50) {
        setFieldError(username, true, 'Username maksimal 50 karakter');
        isValid = false;
    } else {
        setFieldError(username, false);
    }
    
    // Validasi Password
    if (!password.value) {
        setFieldError(password, true, 'Password wajib diisi');
        isValid = false;
    } else if (password.value.length < 6) {
        setFieldError(password, true, 'Password minimal 6 karakter');
        isValid = false;
    } else if (password.value.length > 100) {
        setFieldError(password, true, 'Password maksimal 100 karakter');
        isValid = false;
    } else {
        setFieldError(password, false);
    }
    
    // Validasi Konfirmasi Password
    if (!passwordConfirm.value) {
        setFieldError(passwordConfirm, true, 'Konfirmasi password wajib diisi');
        isValid = false;
    } else if (password.value !== passwordConfirm.value) {
        setFieldError(passwordConfirm, true, 'Password dan konfirmasi password tidak sama');
        isValid = false;
    } else {
        setFieldError(passwordConfirm, false);
    }
    
    // Validasi Foto Profil (jika ada)
    if (fotoProfil && fotoProfil.files.length > 0) {
        const file = fotoProfil.files[0];
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        const maxSize = 2 * 1024 * 1024; // 2MB
        
        if (!allowedTypes.includes(file.type)) {
            setFieldError(fotoProfil, true, 'Format foto harus JPG, JPEG, atau PNG');
            isValid = false;
        } else if (file.size > maxSize) {
            setFieldError(fotoProfil, true, 'Ukuran foto maksimal 2MB');
            isValid = false;
        } else {
            setFieldError(fotoProfil, false);
        }
    }
    
    return isValid;
}

// Fungsi untuk validasi form login
function validateLoginForm() {
    const username = document.getElementById('username');
    const password = document.getElementById('password');
    let isValid = true;
    
    if (!username.value.trim()) {
        setFieldError(username, true, 'Username wajib diisi');
        isValid = false;
    } else if (username.value.trim().length < 3) {
        setFieldError(username, true, 'Username minimal 3-50 karakter');
        isValid = false;
    } else {
        setFieldError(username, false);
    }
    
    if (!password.value) {
        setFieldError(password, true, 'Password wajib diisi');
        isValid = false;
    }else if (password.value.length < 6) {
        setFieldError(password, true, 'Password minimal 6-100 karakter');
        isValid = false;
    } else {
        setFieldError(password, false);
    }
    
    return isValid;
}

// Fungsi untuk validasi form buku
function validateBukuForm() {
    const judulBuku = document.getElementById('judul_buku');
    const penulis = document.getElementById('penulis');
    const idKategori = document.getElementById('id_kategori');
    const jumlahStok = document.getElementById('jumlah_stok');
    const status = document.getElementById('status');
    const sampulBuku = document.getElementById('sampul_buku');
    
    let isValid = true;
    let errors = [];
    
    // Validasi Judul Buku
    if (!judulBuku.value.trim()) {
        errors.push('Judul buku wajib diisi');
        setFieldError(judulBuku, true);
        isValid = false;
    } else if (judulBuku.value.trim().length < 3) {
        errors.push('Judul buku minimal 3 karakter');
        setFieldError(judulBuku, true);
        isValid = false;
    } else if (judulBuku.value.trim().length > 255) {
        errors.push('Judul buku maksimal 255 karakter');
        setFieldError(judulBuku, true);
        isValid = false;
    } else {
        setFieldError(judulBuku, false);
    }
    
    // Validasi Penulis
    if (!penulis.value.trim()) {
        errors.push('Penulis wajib diisi');
        setFieldError(penulis, true);
        isValid = false;
    } else if (penulis.value.trim().length < 2) {
        errors.push('Penulis minimal 2 karakter');
        setFieldError(penulis, true);
        isValid = false;
    } else if (penulis.value.trim().length > 100) {
        errors.push('Penulis maksimal 100 karakter');
        setFieldError(penulis, true);
        isValid = false;
    } else {
        setFieldError(penulis, false);
    }
    
    // Validasi Kategori
    if (!idKategori.value || idKategori.value === '') {
        errors.push('Kategori wajib dipilih');
        setFieldError(idKategori, true);
        isValid = false;
    } else {
        setFieldError(idKategori, false);
    }
    
    // Validasi Jumlah Stok
    if (!jumlahStok.value || jumlahStok.value === '') {
        errors.push('Jumlah stok wajib diisi');
        setFieldError(jumlahStok, true);
        isValid = false;
    } else {
        const stok = parseInt(jumlahStok.value);
        if (isNaN(stok) || stok < 0) {
            errors.push('Jumlah stok harus angka positif');
            setFieldError(jumlahStok, true);
            isValid = false;
        } else if (stok > 10000) {
            errors.push('Jumlah stok maksimal 10.000');
            setFieldError(jumlahStok, true);
            isValid = false;
        } else {
            setFieldError(jumlahStok, false);
        }
    }
    
    // Validasi Status
    if (!status.value) {
        errors.push('Status wajib dipilih');
        setFieldError(status, true);
        isValid = false;
    } else {
        setFieldError(status, false);
    }
    
    // Validasi Sampul Buku (jika ada)
    if (sampulBuku && sampulBuku.files.length > 0) {
        const file = sampulBuku.files[0];
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        const maxSize = 2 * 1024 * 1024; // 2MB
        
        if (!allowedTypes.includes(file.type)) {
            errors.push('Format sampul harus JPG, JPEG, atau PNG');
            setFieldError(sampulBuku, true);
            isValid = false;
        } else if (file.size > maxSize) {
            errors.push('Ukuran sampul maksimal 2MB');
            setFieldError(sampulBuku, true);
            isValid = false;
        } else {
            setFieldError(sampulBuku, false);
        }
    }
    
    if (!isValid && errors.length > 0) {
        showValidationErrors(errors);
    }
    
    return isValid;
}

// Fungsi untuk validasi form pinjam buku
function validatePinjamForm() {
    const tanggalPinjam = document.getElementById('tanggal_pinjam');
    const tanggalKembali = document.getElementById('tanggal_kembali_target');
    
    let isValid = true;
    let errors = [];
    
    if (!tanggalPinjam.value) {
        errors.push('Tanggal pinjam wajib diisi');
        tanggalPinjam.classList.add('error');
        isValid = false;
    } else {
        tanggalPinjam.classList.remove('error');
    }
    
    if (!tanggalKembali.value) {
        errors.push('Tanggal kembali wajib diisi');
        tanggalKembali.classList.add('error');
        isValid = false;
    } else {
        const tglPinjam = new Date(tanggalPinjam.value);
        const tglKembali = new Date(tanggalKembali.value);
        
        if (tglKembali <= tglPinjam) {
            errors.push('Tanggal kembali harus setelah tanggal pinjam');
            tanggalKembali.classList.add('error');
            isValid = false;
        } else {
            const diffTime = Math.abs(tglKembali - tglPinjam);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays > 7) {
                errors.push('Maksimal peminjaman 7 hari');
                tanggalKembali.classList.add('error');
                isValid = false;
            } else {
                tanggalKembali.classList.remove('error');
            }
        }
    }
    
    if (!isValid && errors.length > 0) {
        showValidationErrors(errors);
    }
    
    return isValid;
}

// Fungsi untuk menampilkan error validasi
function showValidationErrors(errors) {
    // Hapus error sebelumnya
    const existingErrors = document.querySelectorAll('.validation-errors');
    existingErrors.forEach(el => el.remove());
    
    // Buat container error
    const errorContainer = document.createElement('div');
    errorContainer.className = 'alert alert-error validation-errors';
    errorContainer.innerHTML = '<strong>Perhatikan:</strong><br>' + 
        errors.join('<br>');
    
    // Sisipkan sebelum form card
    const card = document.querySelector('.card');
    const container = document.querySelector('.container');
    if (card) {
        card.parentNode.insertBefore(errorContainer, card);
        
        // Scroll ke error
        errorContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } else if (container) {
        const pageHeader = container.querySelector('.page-header');
        if (pageHeader) {
            pageHeader.parentNode.insertBefore(errorContainer, pageHeader.nextSibling);
        } else {
            container.insertBefore(errorContainer, container.firstChild);
        }
        errorContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

// Fungsi untuk menghapus error saat user mengetik
function setupRealTimeValidation() {
    document.querySelectorAll('input, textarea, select').forEach(function(field) {
        field.addEventListener('input', function() {
            setFieldError(this, false);
        });
        
        field.addEventListener('change', function() {
            setFieldError(this, false);
        });
    });
}

// Fungsi untuk menambahkan/ menghapus class error pada form group
function setFieldError(field, hasError, message = '') {
    if (!field) return;
    
    const formGroup = field.closest('.form-group');
    if (!formGroup) return;

    let errorDiv = formGroup.querySelector('.error-message');
    
    // Jika elemen pesan belum ada di HTML, buat secara dinamis
    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        formGroup.appendChild(errorDiv);
    }
    
    if (hasError) {
        field.classList.add('error');
        formGroup.classList.add('has-error');
        const label = formGroup.querySelector('label');
        if (label) label.classList.add('error');
        
        // Tampilkan pesan teks dan paksa display block
        errorDiv.innerText = message;
        errorDiv.style.display = 'block';
    } else {
        field.classList.remove('error');
        formGroup.classList.remove('has-error');
        const label = formGroup.querySelector('label');
        if (label) label.classList.remove('error');
        
        // Sembunyikan pesan teks
        errorDiv.style.display = 'none';
    }
}

// Fungsi untuk validasi form kategori
function validateKategoriForm() {
    const kategori = document.getElementById('kategori');
    const deskripsi = document.getElementById('deskripsi');
    const status = document.getElementById('status');
    
    let isValid = true;
    let errors = [];
    
    // Validasi Nama Kategori
    if (!kategori || !kategori.value.trim()) {
        errors.push('Nama kategori wajib diisi');
        setFieldError(kategori, true);
        isValid = false;
    } else if (kategori.value.trim().length < 2) {
        errors.push('Nama kategori minimal 2 karakter');
        setFieldError(kategori, true);
        isValid = false;
    } else if (kategori.value.trim().length > 100) {
        errors.push('Nama kategori maksimal 100 karakter');
        setFieldError(kategori, true);
        isValid = false;
    } else {
        setFieldError(kategori, false);
    }
    
    // Validasi Deskripsi
    if (deskripsi && deskripsi.value.trim().length > 500) {
        errors.push('Deskripsi maksimal 500 karakter');
        setFieldError(deskripsi, true);
        isValid = false;
    } else if (deskripsi) {
        setFieldError(deskripsi, false);
    }
    
    // Validasi Status
    if (!status || !status.value) {
        errors.push('Status wajib dipilih');
        setFieldError(status, true);
        isValid = false;
    } else {
        setFieldError(status, false);
    }
    
    if (!isValid && errors.length > 0) {
        showValidationErrors(errors);
    }
    
    return isValid;
}

// Fungsi untuk validasi form rak buku
function validateRakForm() {
    const kodeRak = document.getElementById('kode_rak');
    const namaRak = document.getElementById('nama_rak');
    const lokasiRak = document.getElementById('lokasi_rak');
    const kapasitas = document.getElementById('kapasitas');
    const statusRak = document.getElementById('status_rak');
    
    let isValid = true;
    let errors = [];
    
    // Validasi Kode Rak
    if (!kodeRak || !kodeRak.value.trim()) {
        errors.push('Kode rak wajib diisi');
        setFieldError(kodeRak, true);
        isValid = false;
    } else if (kodeRak.value.trim().length < 2) {
        errors.push('Kode rak minimal 2 karakter');
        setFieldError(kodeRak, true);
        isValid = false;
    } else if (kodeRak.value.trim().length > 50) {
        errors.push('Kode rak maksimal 50 karakter');
        setFieldError(kodeRak, true);
        isValid = false;
    } else {
        const kodePattern = /^[A-Z0-9\-_]+$/;
        if (!kodePattern.test(kodeRak.value.trim())) {
            errors.push('Kode rak hanya boleh huruf kapital, angka, dash, dan underscore');
            setFieldError(kodeRak, true);
            isValid = false;
        } else {
            setFieldError(kodeRak, false);
        }
    }
    
    // Validasi Nama Rak
    if (!namaRak || !namaRak.value.trim()) {
        errors.push('Nama rak wajib diisi');
        setFieldError(namaRak, true);
        isValid = false;
    } else if (namaRak.value.trim().length < 2) {
        errors.push('Nama rak minimal 2 karakter');
        setFieldError(namaRak, true);
        isValid = false;
    } else if (namaRak.value.trim().length > 100) {
        errors.push('Nama rak maksimal 100 karakter');
        setFieldError(namaRak, true);
        isValid = false;
    } else {
        setFieldError(namaRak, false);
    }
    
    // Validasi Lokasi Rak
    if (lokasiRak && lokasiRak.value.trim().length > 255) {
        errors.push('Lokasi rak maksimal 255 karakter');
        setFieldError(lokasiRak, true);
        isValid = false;
    } else if (lokasiRak) {
        setFieldError(lokasiRak, false);
    }
    
    // Validasi Kapasitas
    if (!kapasitas || !kapasitas.value || kapasitas.value === '') {
        errors.push('Kapasitas wajib diisi');
        setFieldError(kapasitas, true);
        isValid = false;
    } else {
        const kap = parseInt(kapasitas.value);
        if (isNaN(kap) || kap < 0) {
            errors.push('Kapasitas tidak boleh negatif');
            setFieldError(kapasitas, true);
            isValid = false;
        } else if (kap > 10000) {
            errors.push('Kapasitas maksimal 10000 buku');
            setFieldError(kapasitas, true);
            isValid = false;
        } else {
            setFieldError(kapasitas, false);
        }
    }
    
    // Validasi Status Rak
    if (!statusRak || !statusRak.value) {
        errors.push('Status wajib dipilih');
        setFieldError(statusRak, true);
        isValid = false;
    } else {
        setFieldError(statusRak, false);
    }
    
    if (!isValid && errors.length > 0) {
        showValidationErrors(errors);
    }
    
    return isValid;
}

// Fungsi untuk validasi form user
function validateUserForm() {
    const username = document.getElementById('username');
    const password = document.getElementById('password');
    const nama = document.getElementById('nama');
    const role = document.getElementById('role');
    const status = document.getElementById('status');
    
    let isValid = true;
    let errors = [];
    
    // Validasi Username
    if (!username || !username.value.trim()) {
        errors.push('Username wajib diisi');
        setFieldError(username, true);
        isValid = false;
    } else {
        const usernamePattern = /^[a-zA-Z0-9_]+$/;
        if (!usernamePattern.test(username.value.trim())) {
            errors.push('Username hanya boleh huruf, angka, dan underscore');
            setFieldError(username, true);
            isValid = false;
        } else if (username.value.trim().length < 3) {
            errors.push('Username minimal 3 karakter');
            setFieldError(username, true);
            isValid = false;
        } else if (username.value.trim().length > 50) {
            errors.push('Username maksimal 50 karakter');
            setFieldError(username, true);
            isValid = false;
        } else {
            setFieldError(username, false);
        }
    }
    
    // Validasi Password (hanya untuk form tambah, tidak untuk edit jika kosong)
    const isEditForm = password && password.hasAttribute('data-edit-mode');
    if (!isEditForm && (!password || !password.value)) {
        errors.push('Password wajib diisi');
        setFieldError(password, true);
        isValid = false;
    } else if (password && password.value && password.value.length < 6) {
        errors.push('Password minimal 6 karakter');
        setFieldError(password, true);
        isValid = false;
    } else if (password && password.value && password.value.length > 100) {
        errors.push('Password maksimal 100 karakter');
        setFieldError(password, true);
        isValid = false;
    } else if (password) {
        setFieldError(password, false);
    }
    
    // Validasi Nama
    if (!nama || !nama.value.trim()) {
        errors.push('Nama wajib diisi');
        setFieldError(nama, true);
        isValid = false;
    } else if (nama.value.trim().length < 3) {
        errors.push('Nama minimal 3 karakter');
        setFieldError(nama, true);
        isValid = false;
    } else if (nama.value.trim().length > 100) {
        errors.push('Nama maksimal 100 karakter');
        setFieldError(nama, true);
        isValid = false;
    } else {
        setFieldError(nama, false);
    }
    
    // Validasi Role
    if (!role || !role.value) {
        errors.push('Role wajib dipilih');
        setFieldError(role, true);
        isValid = false;
    } else {
        setFieldError(role, false);
    }
    
    // Validasi Status
    if (!status || !status.value) {
        errors.push('Status wajib dipilih');
        setFieldError(status, true);
        isValid = false;
    } else {
        setFieldError(status, false);
    }
    
    if (!isValid && errors.length > 0) {
        showValidationErrors(errors);
    }
    
    return isValid;
}

// Fungsi untuk validasi form anggota
function validateAnggotaForm() {
    const nama = document.getElementById('nama');
    const alamat = document.getElementById('alamat');
    const telepon = document.getElementById('telepon');
    const fotoProfil = document.getElementById('foto_profil');
    
    let isValid = true;
    let errors = [];
    
    // Validasi Nama
    if (!nama || !nama.value.trim()) {
        errors.push('Nama wajib diisi');
        setFieldError(nama, true,);
        isValid = false;
    } else if (nama.value.trim().length < 3) {
        errors.push('Nama minimal 3 karakter');
        setFieldError(nama, true);
        isValid = false;
    } else if (nama.value.trim().length > 100) {
        errors.push('Nama maksimal 100 karakter');
        setFieldError(nama, true);
        isValid = false;
    } else {
        setFieldError(nama, false);
    }
    
    // Validasi Alamat
    if (!alamat || !alamat.value.trim()) {
        errors.push('Alamat wajib diisi');
        setFieldError(alamat, true);
        isValid = false;
    } else if (alamat.value.trim().length < 10) {
        errors.push('Alamat minimal 10 karakter');
        setFieldError(alamat, true);
        isValid = false;
    } else if (alamat.value.trim().length > 500) {
        errors.push('Alamat maksimal 500 karakter');
        setFieldError(alamat, true);
        isValid = false;
    } else {
        setFieldError(alamat, false);
    }
    
    // Validasi Telepon
    const teleponPattern = /^[0-9+\-\s()]+$/;
    if (!telepon || !telepon.value.trim()) {
        errors.push('Telepon wajib diisi');
        setFieldError(telepon, true);
        isValid = false;
    } else if (!teleponPattern.test(telepon.value.trim())) {
        errors.push('Format telepon tidak valid');
        setFieldError(telepon, true);
        isValid = false;
    } else if (telepon.value.trim().length < 10 || telepon.value.trim().length > 20) {
        errors.push('Telepon harus 10-20 karakter');
        setFieldError(telepon, true);
        isValid = false;
    } else {
        setFieldError(telepon, false);
    }
    
    // Validasi Foto Profil (jika ada)
    if (fotoProfil && fotoProfil.files.length > 0) {
        const file = fotoProfil.files[0];
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        const maxSize = 2 * 1024 * 1024; // 2MB
        
        if (!allowedTypes.includes(file.type)) {
            errors.push('Format foto harus JPG, JPEG, atau PNG');
            setFieldError(fotoProfil, true);
            isValid = false;
        } else if (file.size > maxSize) {
            errors.push('Ukuran foto maksimal 2MB');
            setFieldError(fotoProfil, true);
            isValid = false;
        } else {
            setFieldError(fotoProfil, false);
        }
    }
    
    if (!isValid && errors.length > 0) {
        showValidationErrors(errors);
    }
    
    return isValid;
}

document.addEventListener('DOMContentLoaded', function() {
    // Cari form login atau register
    const forms = document.querySelectorAll('.login-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let formValid = true;
            
            // Jika ini form register
            if (this.querySelector('#nama')) {
                formValid = validateRegisterForm();
            } else {
                // Logika login sederhana
                const u = document.getElementById('username');
                const p = document.getElementById('password');
                if (!u.value.trim()) { setFieldError(u, true, 'Username wajib diisi'); formValid = false; }
                if (!p.value) { setFieldError(p, true, 'Password wajib diisi'); formValid = false; }
            }

            if (!formValid) {
                e.preventDefault(); // Hentikan kirim data ke PHP jika tidak valid
            }
        });
    });
});
// Inisialisasi saat DOM ready
document.addEventListener('DOMContentLoaded', function() {
    setupRealTimeValidation();
    
    // Auto-hide validation errors setelah beberapa detik
    const validationErrors = document.querySelectorAll('.validation-errors');
    validationErrors.forEach(function(error) {
        setTimeout(function() {
            error.style.transition = 'opacity 0.5s ease';
            error.style.opacity = '0';
            setTimeout(function() {
                error.remove();
            }, 500);
        }, 5000);
    });
    
    // Setup form validation berdasarkan form yang ada
    const forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.setAttribute('novalidate', 'novalidate'); // Nonaktifkan validasi HTML5 default
        
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const formId = form.id || '';
            const formAction = form.action || '';
            
            // Deteksi jenis form berdasarkan ID atau action
            if (formId.includes('kategori') || formAction.includes('kategori')) {
                isValid = validateKategoriForm();
            } else if (formId.includes('rak') || formAction.includes('rak')) {
                isValid = validateRakForm();
            } else if (formId.includes('user') || formAction.includes('user')) {
                isValid = validateUserForm();
            } else if (formId.includes('anggota') || formAction.includes('anggota')) {
                isValid = validateAnggotaForm();
            } else if (formId.includes('buku') || formAction.includes('buku')) {
                isValid = validateBukuForm();
            }
            
            if (!isValid) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        });
    });
});


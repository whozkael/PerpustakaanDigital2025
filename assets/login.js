// assets/login.js - JS untuk Interaktivitas Login
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Mencegah reload halaman
    
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const errorMsg = document.getElementById('error-msg');
    const successMsg = document.getElementById('success-msg');
    
    // Validasi frontend sederhana dengan JS
    if (!email || !password) {
        errorMsg.textContent = 'Harap isi semua field.';
        errorMsg.style.display = 'block';
        successMsg.style.display = 'none';
        return;
    }
    
    // Simulasi login (karena belum ada backend PHP)
    if (email === 'admin@bukuhub.com' && password === 'password123') {
        successMsg.textContent = 'Login berhasil! (Simulasi)';
        successMsg.style.display = 'block';
        errorMsg.style.display = 'none';
        // Redirect simulasi
        setTimeout(() => alert('Redirect ke dashboard...'), 1000);
    } else {
        errorMsg.textContent = 'Email atau password salah.';
        errorMsg.style.display = 'block';
        successMsg.style.display = 'none';
    }
});

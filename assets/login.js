document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const errorMsg = document.getElementById('error-msg');
    const successMsg = document.getElementById('success-msg');
    
    if (!email || !password) {
        errorMsg.textContent = 'Harap isi semua field.';
        errorMsg.style.display = 'block';
        successMsg.style.display = 'none';
        return;
    }
    
    if (email === 'admin@bukuhub.com' && password === 'password123') {
        successMsg.textContent = 'Login berhasil! (Simulasi)';
        successMsg.style.display = 'block';
        errorMsg.style.display = 'none';
        setTimeout(() => alert('Redirect ke dashboard...'), 1000);
    } else {
        errorMsg.textContent = 'Email atau password salah.';
        errorMsg.style.display = 'block';
        successMsg.style.display = 'none';
    }
});

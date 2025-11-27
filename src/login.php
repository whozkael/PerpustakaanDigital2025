<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BukuHub</title>
    
    <!-- Font Awesome untuk Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS Utama -->
    <link rel="stylesheet" href="../assets/style.css">
    
    <!-- CSS Khusus Login -->
    <link rel="stylesheet" href="../assets/login.css">

</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <!-- naik satu folder ke index.php -->
            <a href="../index.php" class="logo">
                <i class="fas fa-book-open"></i>
                <span>BukuHub</span>
            </a>
            <div class="nav-actions">
                <a href="../index.php" class="btn btn-outline">Kembali ke Beranda</a>
            </div>
        </div>
    </nav>

    <!-- Login Form -->
    <div class="login-container">
        <h2>Masuk ke BukuHub</h2>
        <p>Masukkan kredensial kamu untuk melanjutkan</p>
        
        <form id="loginForm" method="POST">
            <div class="form-group">
                <label for="email">Email atau Username</label>
                <input type="text" id="email" name="email" placeholder="Masukkan email atau username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            
            <button type="submit" class="btn-login">Masuk</button>
            
            <div class="error-message" id="error-msg"></div>
            <div class="success-message" id="success-msg"></div>
        </form>
        
        <div class="login-links">
            <a href="#">Lupa Password?</a>
            <!-- register.php juga di folder src, jadi path-nya cukup ini -->
            <a href="register.php">Belum punya akun? Daftar</a>
        </div>
    </div>

</body>
</html>

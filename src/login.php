<?php
session_start();
require_once '../config/koneksi.php';

$error = '';
$email_input = '';

// Kalau form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $email_input = $email;

    // Validasi sederhana
    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        // Escape email
        $email_safe = escape($email);

        // Cari user berdasarkan email
        $result = query("SELECT * FROM users WHERE email = '$email_safe' LIMIT 1");

        if (mysqli_num_rows($result) === 0) {
            $error = 'Email tidak ditemukan.';
        } else {
            $user = fetch_one($result);

            // Cek password hash - sesuai schema database
            $password_hash = $user['password'];

            if (!$password_hash || !password_verify($password, $password_hash)) {
                $error = 'Password salah.';
            } else {
                // Login sukses → simpan ke session
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['email']     = $user['email'];
                $_SESSION['role']      = $user['role'];

                // Debug: tampilkan role untuk memastikan
                echo "<script>console.log('User Role: " . ($user['ROLE'] ?? $user['role'] ?? 'unknown') . "');</script>";

                // Redirect berdasarkan role
                if (strtolower($_SESSION['role']) === 'admin') {
                    header('Location: ../admin/index.php');
                    exit;
                } else {
                    header('Location: ../index.php');
                    exit;
                }
            }
        }
    }
}
?>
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
            <a href="../index.php" class="logo">
                <i class="fas fa-book-open"></i>
                <span>PustakaMaya</span>
            </a>
            <div class="nav-actions">
                <a href="../index.php" class="btn btn-outline">Kembali ke Beranda</a>
            </div>
        </div>
    </nav>

    <!-- Login Form -->
    <div class="login-container">
        <h2>Masuk ke PustakaMaya</h2>
        <p>Masukkan email dan password kamu untuk melanjutkan</p>

        <?php if (!empty($error)) : ?>
            <div class="error-message" style="display:block;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form id="loginForm" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="Masukkan email yang terdaftar"
                    value="<?php echo htmlspecialchars($email_input); ?>"
                    required
                >
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Masukkan password"
                    required
                >
            </div>
            
            <button type="submit" class="btn-login">Masuk</button>
        </form>
        
        <div class="login-links">
            <a href="lupa_password.php">Lupa Password?</a>
            <a href="register.php">Belum punya akun? Daftar</a>
        </div>
    </div>

</body>
</html>

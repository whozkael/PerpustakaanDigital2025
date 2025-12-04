<?php
require_once '../config/koneksi.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($email === '' || $password === '' || $confirm === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $email_safe = escape($email);

        $cek = query("SELECT * FROM users WHERE email = '$email_safe' LIMIT 1");

        if (mysqli_num_rows($cek) === 0) {
            $error = 'Email tidak ditemukan.';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "
                UPDATE users 
                SET password = '$password_hash'
                WHERE email = '$email_safe'
                LIMIT 1
            ";

            if (query($sql)) {
                $success = 'Password berhasil direset! Silakan login dengan password baru.';
            } else {
                $error = 'Terjadi kesalahan saat mengupdate password.';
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
    <title>Lupa Password - PustakaMaya</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/login.css?v=<?php echo time(); ?>">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="../index.php" class="logo">
            <i class="fas fa-book-open"></i>
            <span>PustakaMaya</span>
        </a>
        <div class="nav-actions">
            <a href="login.php" class="btn btn-outline">Kembali ke Login</a>
        </div>
    </div>
</nav>

<div class="login-container">
    <h2>Lupa Password</h2>
    <p>Masukkan email dan buat password baru</p>

    <?php if (!empty($error)) : ?>
        <div class="error-message" style="display:block;"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (!empty($success)) : ?>
        <div class="success-message" style="display:block;"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="email">Email terdaftar</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                placeholder="Masukkan email yang kamu daftarkan"
                required
            >
        </div>

        <div class="form-group password-group">
            <label for="password">Password baru</label>
            <div class="password-wrapper">
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Masukkan password baru"
                    required
                >
                <span class="toggle-password" onclick="togglePassword('password')">
                    <i class="fas fa-eye" id="toggleIcon-password"></i>
                </span>
            </div>
        </div>

        <div class="form-group password-group">
            <label for="confirm_password">Konfirmasi password baru</label>
            <div class="password-wrapper">
                <input 
                    type="password" 
                    id="confirm_password" 
                    name="confirm_password" 
                    placeholder="Ulangi password baru"
                    required
                >
                <span class="toggle-password" onclick="togglePassword('confirm_password')">
                    <i class="fas fa-eye" id="toggleIcon-confirm_password"></i>
                </span>
            </div>
        </div>

        <button type="submit" class="btn-login">Reset Password</button>
    </form>

    <div class="login-links">
        <a href="login.php">Sudah ingat password? Masuk</a>
    </div>
</div>

    <script>
        function togglePassword(fieldId) {
            const passwordField = document.getElementById(fieldId);
            const toggleIcon = document.getElementById('toggleIcon-' + fieldId);
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>

<?php
session_start();
require_once '../config/koneksi.php';

$error = '';
$email_input = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $email_input = $email;

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        $email_safe = escape($email);

        $result = query("SELECT * FROM users WHERE email = '$email_safe' AND `ROLE` != 'admin' LIMIT 1");

        if (mysqli_num_rows($result) === 0) {
            $error = 'Email tidak ditemukan atau bukan akun user.';
        } else {
            $user = fetch_one($result);

            $password_hash = $user['PASSWORD'] ?? $user['password'];

            if (!$password_hash || !password_verify($password, $password_hash)) {
                $error = 'Password salah.';
            } else {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['email']     = $user['email'];
                $_SESSION['role']      = $user['ROLE'] ?? $user['role'];

                header('Location: ../index.php');
                exit;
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
                <a href="../index.php" class="btn btn-outline">Kembali ke Beranda</a>
            </div>
        </div>
    </nav>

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
            
            <div class="form-group password-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Masukkan password"
                        required
                    >
                    <span class="toggle-password" onclick="togglePassword('password')">
                        <i class="fas fa-eye" id="toggleIcon-password"></i>
                    </span>
                </div>
            </div>
            
            <button type="submit" class="btn-login">Masuk</button>
        </form>
        
        <div class="login-links">
            <a href="lupa_password.php">Lupa Password?</a>
            <a href="register.php">Belum punya akun? Daftar</a>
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

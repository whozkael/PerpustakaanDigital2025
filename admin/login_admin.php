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

        $result = query("SELECT * FROM users WHERE email = '$email_safe' AND `ROLE` = 'admin' LIMIT 1");

        if (mysqli_num_rows($result) === 0) {
            $error = 'Email tidak terdaftar sebagai admin atau tidak ditemukan.';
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

                header('Location: index.php');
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
    <title>Login Admin - PustakaMaya</title>
    

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../assets/login_admin.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="login-admin-container">
        <div class="login-admin-box">
            <div class="admin-logo">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h2>Admin Panel Login</h2>
            <p>Masukkan kredensial admin untuk melanjutkan</p>

            <?php if (!empty($error)) : ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form id="loginAdminForm" method="POST">
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email Admin
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Masukkan email admin"
                        value="<?php echo htmlspecialchars($email_input); ?>"
                        required
                    >
                </div>
                
                <div class="form-group password-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Masukkan password admin"
                            required
                        >
                        <span class="toggle-password" onclick="togglePassword('password')">
                            <i class="fas fa-eye" id="toggleIcon-password"></i>
                        </span>
                    </div>
                </div>
                
                <button type="submit" class="btn-login-admin">
                    <i class="fas fa-sign-in-alt"></i> Masuk ke Admin Panel
                </button>
            </form>
            
            <div class="login-footer">
                <a href="../index.php">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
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

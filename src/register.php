<?php
require_once '../config/koneksi.php';

$success = '';
$error = '';

$nama_lengkap = '';
$username     = '';
$email        = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $username     = trim($_POST['username'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $password     = $_POST['password'] ?? '';
    $confirm      = $_POST['confirm_password'] ?? '';

    // Validasi dasar
    if ($nama_lengkap === '' || $username === '' || $email === '' || $password === '' || $confirm === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        // Escape input
        $nama_safe     = escape($nama_lengkap);
        $username_safe = escape($username);
        $email_safe    = escape($email);

        // Cek username sudah dipakai belum
        $cek_username = query("SELECT id FROM users WHERE username = '$username_safe' LIMIT 1");
        if (mysqli_num_rows($cek_username) > 0) {
            $error = 'Username sudah digunakan. Silakan pilih username lain.';
        } else {
            // Cek email sudah dipakai belum
            $cek_email = query("SELECT id FROM users WHERE email = '$email_safe' LIMIT 1");
            if (mysqli_num_rows($cek_email) > 0) {
                $error = 'Email sudah terdaftar. Silakan gunakan email lain.';
            } else {
                // Hash password
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                // Insert user baru, role default: peminjam
                $sql = "
                    INSERT INTO users (username, `PASSWORD`, `ROLE`, nama_lengkap, email)
                    VALUES ('$username_safe', '$password_hash', 'peminjam', '$nama_safe', '$email_safe')
                ";

                if (query($sql)) {
                    $success = 'Registrasi berhasil! Silakan login.';
                    // kosongin form
                    $nama_lengkap = '';
                    $username     = '';
                    $email        = '';
                } else {
                    $error = 'Terjadi kesalahan saat menyimpan data.';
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
    <title>Registrasi - BukuHub</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="../assets/style.css">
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

    <!-- Register Form -->
    <div class="login-container">
        <h2>Daftar Akun Baru</h2>
        <p>Buat akun untuk mulai meminjam buku di PustakaMaya</p>

        <?php if (!empty($error)) : ?>
            <div class="error-message" style="display:block;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)) : ?>
            <div class="success-message" style="display:block;">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input 
                    type="text" 
                    id="nama_lengkap" 
                    name="nama_lengkap" 
                    placeholder="Masukkan nama lengkap"
                    value="<?php echo htmlspecialchars($nama_lengkap); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    placeholder="Buat username unik"
                    value="<?php echo htmlspecialchars($username); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="Masukkan email aktif"
                    value="<?php echo htmlspecialchars($email); ?>"
                    required
                >
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Buat password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password</label>
                <input 
                    type="password" 
                    id="confirm_password" 
                    name="confirm_password" 
                    placeholder="Ulangi password"
                    required
                >
            </div>
            
            <button type="submit" class="btn-login">Daftar</button>
        </form>
        
        <div class="login-links">
            <a href="login.php">Sudah punya akun? Masuk</a>
        </div>
    </div>

</body>
</html>

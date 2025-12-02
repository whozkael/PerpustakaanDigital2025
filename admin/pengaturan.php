<?php
session_start();
require_once '../config/koneksi.php';

// Cek apakah user sudah login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../src/login.php');
    exit;
}

// Handle settings update
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'update_profile') {
            $username = escape($_POST['username']);
            $email = escape($_POST['email']);

            // Check if email already exists for other users
            $query_check = "SELECT id FROM users WHERE email='$email' AND id != " . $_SESSION['user_id'];
            $result_check = query($query_check);
            if (mysqli_num_rows($result_check) > 0) {
                $message = 'Email sudah digunakan oleh pengguna lain.';
                $message_type = 'error';
            } else {
                $query = "UPDATE users SET username='$username', email='$email' WHERE id=" . $_SESSION['user_id'];
                if (query($query)) {
                    $_SESSION['username'] = $username;
                    $_SESSION['email'] = $email;
                    $message = 'Profil berhasil diupdate!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal mengupdate profil.';
                    $message_type = 'error';
                }
            }
        } elseif ($action === 'change_password') {
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            if ($new_password !== $confirm_password) {
                $message = 'Password konfirmasi tidak cocok.';
                $message_type = 'error';
            } elseif (strlen($new_password) < 6) {
                $message = 'Password minimal 6 karakter.';
                $message_type = 'error';
            } else {
                // Verify current password
                $query_user = "SELECT PASSWORD FROM users WHERE id=" . $_SESSION['user_id'];
                $result_user = query($query_user);
                $user = fetch_one($result_user);

                if (!password_verify($current_password, $user['PASSWORD'])) {
                    $message = 'Password saat ini salah.';
                    $message_type = 'error';
                } else {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $query = "UPDATE users SET PASSWORD='$hashed_password' WHERE id=" . $_SESSION['user_id'];
                    if (query($query)) {
                        $message = 'Password berhasil diubah!';
                        $message_type = 'success';
                    } else {
                        $message = 'Gagal mengubah password.';
                        $message_type = 'error';
                    }
                }
            }
        }
    }
}

// Get current user data
$query_user = "SELECT username, email FROM users WHERE id=" . $_SESSION['user_id'];
$result_user = query($query_user);
$current_user = fetch_one($result_user);

// Menutup koneksi
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/dashboard_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2><i class="fas fa-tachometer-alt"></i> Admin Panel</h2>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="buku.php"><i class="fas fa-book"></i> Kelola Buku</a></li>
                <li><a href="kategori.php"><i class="fas fa-tags"></i> Kelola Kategori</a></li>
                <li><a href="pengguna.php"><i class="fas fa-users"></i> Kelola Pengguna</a></li>
                <li><a href="pengaturan.php" class="active"><i class="fas fa-cog"></i> Pengaturan</a></li>
                <li><a href="../src/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-cog"></i> Pengaturan</h1>
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="settings-container">
                <!-- Profile Settings -->
                <div class="settings-section">
                    <h2><i class="fas fa-user"></i> Pengaturan Profil</h2>
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="action" value="update_profile">

                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($current_user['username']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($current_user['email']); ?>" required>
                        </div>

                        <button type="submit" class="btn-primary">Update Profil</button>
                    </form>
                </div>

                <!-- Password Settings -->
                <div class="settings-section">
                    <h2><i class="fas fa-lock"></i> Ubah Password</h2>
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="action" value="change_password">

                        <div class="form-group">
                            <label for="current_password">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>

                        <div class="form-group">
                            <label for="new_password">Password Baru</label>
                            <input type="password" id="new_password" name="new_password" required>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Konfirmasi Password Baru</label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                        </div>

                        <button type="submit" class="btn-primary">Ubah Password</button>
                    </form>
                </div>

                <!-- System Information -->
                <div class="settings-section">
                    <h2><i class="fas fa-info-circle"></i> Informasi Sistem</h2>
                    <div class="system-info">
                        <div class="info-item">
                            <strong>PHP Version:</strong> <?php echo phpversion(); ?>
                        </div>
                        <div class="info-item">
                            <strong>MySQL Version:</strong>
                            <?php
                            $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
                            echo mysqli_get_server_info($conn);
                            mysqli_close($conn);
                            ?>
                        </div>
                        <div class="info-item">
                            <strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?>
                        </div>
                        <div class="info-item">
                            <strong>Login Terakhir:</strong> <?php echo date('d M Y H:i:s'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Password confirmation validation
        document.querySelector('form[action*="change_password"]').addEventListener('submit', function(e) {
            var newPass = document.getElementById('new_password').value;
            var confirmPass = document.getElementById('confirm_password').value;

            if (newPass !== confirmPass) {
                alert('Password konfirmasi tidak cocok!');
                e.preventDefault();
                return false;
            }

            if (newPass.length < 6) {
                alert('Password minimal 6 karakter!');
                e.preventDefault();
                return false;
            }
        });
    </script>

    <style>
        .settings-container {
            max-width: 800px;
        }

        .settings-section {
            background-color: #f9fafb;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .settings-section h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #2563eb;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
        }

        .settings-section h2 i {
            margin-right: 10px;
        }

        .settings-form {
            margin-top: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #374151;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-primary {
            background-color: #2563eb;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        .system-info {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
        }

        .info-item {
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .alert {
            padding: 15px;
            margin-bottom: 30px;
            border-radius: 6px;
            font-weight: bold;
        }

        .alert.success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert.error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .header h1 {
            margin: 0;
        }

        .header h1 i {
            margin-right: 10px;
        }
    </style>
</body>
</html>

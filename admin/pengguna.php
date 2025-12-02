<?php
session_start();
require_once '../config/koneksi.php';

// Cek apakah user sudah login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../src/login.php');
    exit;
}

// Handle CRUD operations
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'add') {
            $username = escape($_POST['username']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = escape($_POST['role']);
            $nama_lengkap = escape($_POST['nama_lengkap']);
            $email = escape($_POST['email']);

            $query = "INSERT INTO users (username, password, role, nama_lengkap, email) VALUES ('$username', '$password', '$role', '$nama_lengkap', '$email')";
            if (query($query)) {
                $message = 'Pengguna berhasil ditambahkan!';
                $message_type = 'success';
            } else {
                $message = 'Gagal menambahkan pengguna.';
                $message_type = 'error';
            }
        } elseif ($action === 'edit') {
            $id = (int)$_POST['id'];
            $username = escape($_POST['username']);
            $role = escape($_POST['role']);
            $nama_lengkap = escape($_POST['nama_lengkap']);
            $email = escape($_POST['email']);

            $query = "UPDATE users SET username='$username', role='$role', nama_lengkap='$nama_lengkap', email='$email' WHERE id=$id";
            if (query($query)) {
                $message = 'Pengguna berhasil diupdate!';
                $message_type = 'success';
            } else {
                $message = 'Gagal mengupdate pengguna.';
                $message_type = 'error';
            }
        }
    }
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Prevent admin from deleting themselves
    if ($id == $_SESSION['user_id']) {
        $message = 'Tidak dapat menghapus akun sendiri!';
        $message_type = 'error';
    } else {
        $query = "DELETE FROM users WHERE id=$id";
        if (query($query)) {
            $message = 'Pengguna berhasil dihapus!';
            $message_type = 'success';
        } else {
            $message = 'Gagal menghapus pengguna.';
            $message_type = 'error';
        }
    }
}

// Get all users
$query_users = "SELECT * FROM users ORDER BY id DESC";
$result_users = query($query_users);
$users = fetch_all($result_users);

// Get user for editing (for AJAX or direct load)
$edit_user = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query_edit = "SELECT * FROM users WHERE id=$id";
    $result_edit = query($query_edit);
    $edit_user = fetch_one($result_edit);

    // If AJAX request, return JSON
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode($edit_user);
        exit;
    }
}

// Menutup koneksi
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - Admin Dashboard</title>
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
                <li><a href="pengguna.php" class="active"><i class="fas fa-users"></i> Kelola Pengguna</a></li>
                <li><a href="pengaturan.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
                <li><a href="../src/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-users"></i> Kelola Pengguna</h1>
                <button id="addUserBtn" class="btn-primary">Tambah Pengguna</button>
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['nama_lengkap'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($user['email'] ?? '-'); ?></td>
                                <td>
                                    <span class="role-badge <?php echo $user['role']; ?>">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($user['tanggal_daftar']); ?></td>
                                <td>
                                    <a href="#" onclick="editUser(<?php echo $user['id']; ?>)" class="btn-edit">Edit</a>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <a href="#" onclick="confirmDelete(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')" class="btn-delete">Hapus</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit User -->
    <div id="userModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Tambah Pengguna</h2>
            <form id="userForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="userId">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group" id="passwordGroup">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="peminjam">Peminjam</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">Simpan</button>
            </form>
        </div>
    </div>

    <script>
        // Modal functionality
        var modal = document.getElementById('userModal');
        var btn = document.getElementById('addUserBtn');
        var span = document.getElementsByClassName('close')[0];

        btn.onclick = function() {
            document.getElementById('modalTitle').textContent = 'Tambah Pengguna';
            document.getElementById('formAction').value = 'add';
            document.getElementById('userForm').reset();
            document.getElementById('passwordGroup').style.display = 'block';
            document.getElementById('password').required = true;
            document.getElementById('userModal').style.display = 'block';
        }

        span.onclick = function() {
            modal.style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        function confirmDelete(id, username) {
            if (confirm('Apakah Anda yakin ingin menghapus pengguna "' + username + '"?')) {
                window.location.href = 'pengguna.php?action=delete&id=' + id;
            }
        }

        function editUser(id) {
            fetch('pengguna.php?action=edit&id=' + id, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('modalTitle').textContent = 'Edit Pengguna';
                document.getElementById('formAction').value = 'edit';
                document.getElementById('userId').value = data.id;
                document.getElementById('username').value = data.username;
                document.getElementById('nama_lengkap').value = data.nama_lengkap || '';
                document.getElementById('email').value = data.email || '';
                document.getElementById('role').value = data.role;
                document.getElementById('passwordGroup').style.display = 'none';
                document.getElementById('password').required = false;
                document.getElementById('userModal').style.display = 'block';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal memuat data pengguna.');
            });
        }

        // Pre-fill form for editing
        <?php if ($edit_user): ?>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('modalTitle').textContent = 'Edit Pengguna';
                document.getElementById('formAction').value = 'edit';
                document.getElementById('userId').value = '<?php echo $edit_user['id']; ?>';
                document.getElementById('username').value = '<?php echo addslashes($edit_user['username']); ?>';
                document.getElementById('nama_lengkap').value = '<?php echo addslashes($edit_user['nama_lengkap']); ?>';
                document.getElementById('email').value = '<?php echo addslashes($edit_user['email']); ?>';
                document.getElementById('role').value = '<?php echo $edit_user['role']; ?>';
                document.getElementById('passwordGroup').style.display = 'none';
                document.getElementById('password').required = false;
                document.getElementById('userModal').style.display = 'block';
            });
        <?php endif; ?>
    </script>

    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0,0,0);
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            border-radius: 10px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .btn-primary {
            background-color: #2563eb;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        .btn-edit {
            background-color: #f59e0b;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            margin-right: 5px;
        }

        .btn-delete {
            background-color: #ef4444;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
        }

        .alert {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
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

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
        }

        .role-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .role-badge.admin {
            background-color: #fef3c7;
            color: #92400e;
        }

        .role-badge.peminjam {
            background-color: #dbeafe;
            color: #1e40af;
        }
    </style>
</body>
</html>


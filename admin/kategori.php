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
            $nama_kategori = escape($_POST['nama_kategori']);
            $deskripsi = escape($_POST['deskripsi']);

            $query = "INSERT INTO kategori_buku (nama_kategori, deskripsi) VALUES ('$nama_kategori', '$deskripsi')";
            if (query($query)) {
                $message = 'Kategori berhasil ditambahkan!';
                $message_type = 'success';
            } else {
                $message = 'Gagal menambahkan kategori.';
                $message_type = 'error';
            }
        } elseif ($action === 'edit') {
            $id = (int)$_POST['id'];
            $nama_kategori = escape($_POST['nama_kategori']);
            $deskripsi = escape($_POST['deskripsi']);

            $query = "UPDATE kategori_buku SET nama_kategori='$nama_kategori', deskripsi='$deskripsi' WHERE id=$id";
            if (query($query)) {
                $message = 'Kategori berhasil diupdate!';
                $message_type = 'success';
            } else {
                $message = 'Gagal mengupdate kategori.';
                $message_type = 'error';
            }
        }
    }
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Check if category is being used
    $query_check = "SELECT COUNT(*) AS count FROM buku WHERE kategori_id=$id";
    $result_check = query($query_check);
    $count = mysqli_fetch_assoc($result_check)['count'];

    if ($count > 0) {
        $message = 'Kategori tidak dapat dihapus karena masih digunakan oleh buku.';
        $message_type = 'error';
    } else {
        $query = "DELETE FROM kategori_buku WHERE id=$id";
        if (query($query)) {
            $message = 'Kategori berhasil dihapus!';
            $message_type = 'success';
        } else {
            $message = 'Gagal menghapus kategori.';
            $message_type = 'error';
        }
    }
}

// Get all categories
$query_kategori = "SELECT * FROM kategori_buku ORDER BY nama_kategori";
$result_kategori = query($query_kategori);
$categories = fetch_all($result_kategori);

// Get category for editing (for AJAX)
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query_edit = "SELECT * FROM kategori_buku WHERE id=$id";
    $result_edit = query($query_edit);
    $edit_category = fetch_one($result_edit);

    header('Content-Type: application/json');
    echo json_encode($edit_category);
    exit;
}

// Menutup koneksi akan dilakukan di akhir file
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Admin Dashboard</title>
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
                <li><a href="kategori.php" class="active"><i class="fas fa-tags"></i> Kelola Kategori</a></li>
                <li><a href="pengguna.php"><i class="fas fa-users"></i> Kelola Pengguna</a></li>
                <li><a href="pengaturan.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
                <li><a href="../src/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-tags"></i> Kelola Kategori</h1>
                <button id="addCategoryBtn" class="btn-primary">Tambah Kategori</button>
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
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Buku</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <?php
                            // Count books in this category
                            $query_count = "SELECT COUNT(*) AS count FROM buku WHERE kategori_id=" . $category['id'];
                            $result_count = query($query_count);
                            $book_count = mysqli_fetch_assoc($result_count)['count'];
                            ?>
                            <tr>
                                <td><?php echo $category['id']; ?></td>
                                <td><?php echo htmlspecialchars($category['nama_kategori']); ?></td>
                                <td><?php echo htmlspecialchars($category['deskripsi']); ?></td>
                                <td><?php echo $book_count; ?></td>
                                <td>
                                    <a href="#" onclick="editCategory(<?php echo $category['id']; ?>)" class="btn-edit">Edit</a>
                                    <a href="#" onclick="confirmDelete(<?php echo $category['id']; ?>, '<?php echo htmlspecialchars($category['nama_kategori']); ?>')" class="btn-delete">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit Category -->
    <div id="categoryModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Tambah Kategori</h2>
            <form id="categoryForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="categoryId">

                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" id="nama_kategori" name="nama_kategori" required>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"></textarea>
                </div>

                <button type="submit" class="btn-primary">Simpan</button>
            </form>
        </div>
    </div>

    <script>
        // Modal functionality
        var modal = document.getElementById('categoryModal');
        var btn = document.getElementById('addCategoryBtn');
        var span = document.getElementsByClassName('close')[0];

        btn.onclick = function() {
            document.getElementById('modalTitle').textContent = 'Tambah Kategori';
            document.getElementById('formAction').value = 'add';
            document.getElementById('categoryForm').reset();
            modal.style.display = 'block';
        }

        span.onclick = function() {
            modal.style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        function confirmDelete(id, name) {
            if (confirm('Apakah Anda yakin ingin menghapus kategori "' + name + '"?')) {
                window.location.href = 'kategori.php?action=delete&id=' + id;
            }
        }

        function editCategory(id) {
            fetch('kategori.php?action=edit&id=' + id, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('modalTitle').textContent = 'Edit Kategori';
                document.getElementById('formAction').value = 'edit';
                document.getElementById('categoryId').value = data.id;
                document.getElementById('nama_kategori').value = data.nama_kategori || '';
                document.getElementById('deskripsi').value = data.deskripsi || '';
                modal.style.display = 'block';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal memuat data kategori.');
            });
        }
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
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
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
    </style>
</body>
</html>
<?php
// Menutup koneksi database
mysqli_close($conn);
?>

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
            $judul = escape($_POST['judul']);
            $penulis = escape($_POST['penulis']);
            $kategori_id = (int)$_POST['kategori_id'];
            $deskripsi = escape($_POST['deskripsi']);
            $status = escape($_POST['status']);
            $cover = '';

            // Handle file upload
            if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../assets/img/';
                $file_name = time() . '_' . basename($_FILES['cover']['name']);
                $target_file = $upload_dir . $file_name;

                if (move_uploaded_file($_FILES['cover']['tmp_name'], $target_file)) {
                    $cover = $file_name;
                }
            }

            $query = "INSERT INTO buku (judul, penulis, kategori_id, deskripsi, stok, cover) VALUES ('$judul', '$penulis', $kategori_id, '$deskripsi', 1, '$cover')";
            if (query($query)) {
                $message = 'Buku berhasil ditambahkan!';
                $message_type = 'success';
            } else {
                $message = 'Gagal menambahkan buku.';
                $message_type = 'error';
            }
        } elseif ($action === 'edit') {
            $id = (int)$_POST['id'];
            $judul = escape($_POST['judul']);
            $penulis = escape($_POST['penulis']);
            $kategori_id = (int)$_POST['kategori_id'];
            $deskripsi = escape($_POST['deskripsi']);
            $status = escape($_POST['status']);
            $cover = escape($_POST['cover_lama']);

            // Handle file upload
            if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../assets/img/';
                $file_name = time() . '_' . basename($_FILES['cover']['name']);
                $target_file = $upload_dir . $file_name;

                if (move_uploaded_file($_FILES['cover']['tmp_name'], $target_file)) {
                    // Delete old cover if exists
                    if (!empty($_POST['cover_lama']) && file_exists($upload_dir . $_POST['cover_lama'])) {
                        unlink($upload_dir . $_POST['cover_lama']);
                    }
                    $cover = $file_name;
                }
            }

            $query = "UPDATE buku SET judul='$judul', penulis='$penulis', kategori_id=$kategori_id, deskripsi='$deskripsi', stok='$status', cover='$cover' WHERE id=$id";
            if (query($query)) {
                $message = 'Buku berhasil diupdate!';
                $message_type = 'success';
            } else {
                $message = 'Gagal mengupdate buku.';
                $message_type = 'error';
            }
        }
    }
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Get cover filename before deleting
    $query_cover = "SELECT cover FROM buku WHERE id=$id";
    $result_cover = query($query_cover);
    $cover_data = fetch_one($result_cover);

    $query = "DELETE FROM buku WHERE id=$id";
    if (query($query)) {
        // Delete cover file if exists
        if (!empty($cover_data['cover']) && file_exists('../assets/img/' . $cover_data['cover'])) {
            unlink('../assets/img/' . $cover_data['cover']);
        }
        $message = 'Buku berhasil dihapus!';
        $message_type = 'success';
    } else {
        $message = 'Gagal menghapus buku.';
        $message_type = 'error';
    }
}

// Get all books
$query_buku = "SELECT b.*, kb.nama_kategori FROM buku b LEFT JOIN kategori_buku kb ON b.kategori_id = kb.id ORDER BY b.id DESC";
$result_buku = query($query_buku);
$books = fetch_all($result_buku);

// Get categories for dropdown
$query_kategori = "SELECT * FROM kategori_buku ORDER BY nama_kategori";
$result_kategori = query($query_kategori);
$categories = fetch_all($result_kategori);

// Get book for editing (for AJAX)
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query_edit = "SELECT * FROM buku WHERE id=$id";
    $result_edit = query($query_edit);
    $edit_book = fetch_one($result_edit);

    header('Content-Type: application/json');
    echo json_encode($edit_book);
    exit;
}

// Menutup koneksi akan dilakukan di akhir file
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/dashboard_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2><i class="fas fa-tachometer-alt"></i> Admin Panel</h2>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="buku.php" class="active"><i class="fas fa-book"></i> Kelola Buku</a></li>
                <li><a href="kategori.php"><i class="fas fa-tags"></i> Kelola Kategori</a></li>
                <li><a href="pengguna.php"><i class="fas fa-users"></i> Kelola Pengguna</a></li>
                <li><a href="pengaturan.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
                <li><a href="../src/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-book"></i> Kelola Buku</h1>
                <button id="addBookBtn" class="btn-primary">Tambah Buku</button>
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
                            <th>Cover</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>ID</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td><?php echo $book['id']; ?></td>
                                <td>
                                    <?php if (!empty($book['cover'])): ?>
                                        <img src="../assets/img/<?php echo htmlspecialchars($book['cover']); ?>" alt="Cover" style="width: 50px; height: 70px; object-fit: cover;">
                                    <?php else: ?>
                                        No Cover
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($book['judul']); ?></td>
                                <td><?php echo htmlspecialchars($book['penulis']); ?></td>
                                <td><?php echo htmlspecialchars($book['nama_kategori'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($book['stok']); ?></td>
                                <td><?php echo htmlspecialchars($book['id']); ?></td>
                                <td>
                                    <button type="button" onclick="editBook(<?php echo $book['id']; ?>)" class="btn-edit">Edit</button>
                                    <button type="button" onclick="confirmDelete(<?php echo $book['id']; ?>, 'buku')" class="btn-delete">Hapus</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit Book -->
    <div id="bookModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Tambah Buku</h2>
            <form id="bookForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="bookId">
                <input type="hidden" name="cover_lama" id="coverLama">

                <div class="form-group">
                    <label for="judul">Judul Buku</label>
                    <input type="text" id="judul" name="judul" required>
                </div>

                <div class="form-group">
                    <label for="penulis">Penulis</label>
                    <input type="text" id="penulis" name="penulis" required>
                </div>

                <div class="form-group">
                    <label for="kategori_id">Kategori</label>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nama_kategori']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4"></textarea>
                </div>

                <div class="form-group">
                    <label for="status">Stok</label>
                    <input type="number" id="status" name="status" min="0" required>
                </div>

                <div class="form-group">
                    <label for="cover">Cover Buku</label>
                    <input type="file" id="cover" name="cover" accept="image/*">
                    <div id="currentCover"></div>
                </div>

                <button type="submit" class="btn-primary">Simpan</button>
            </form>
        </div>
    </div>

    <script>
        console.log('Script loaded');
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOMContentLoaded');
            var modal = document.getElementById('bookModal');
            var btn = document.getElementById('addBookBtn');
            var span = document.getElementsByClassName('close')[0];

            if (btn) {
                btn.addEventListener('click', function() {
                    console.log('Add book button clicked');
                    document.getElementById('modalTitle').textContent = 'Tambah Buku';
                    document.getElementById('formAction').value = 'add';
                    document.getElementById('bookForm').reset();
                    document.getElementById('currentCover').innerHTML = '';
                    document.getElementById('bookModal').style.display = 'block';
                    console.log('Modal displayed');
                });
            }

            if (span) {
                span.addEventListener('click', function() {
                    modal.style.display = 'none';
                });
            }

            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
        });

        function confirmDelete(id, type) {
            console.log('Delete called for id ' + id);
            if (confirm('Apakah Anda yakin ingin menghapus buku ini?')) {
                window.location.href = 'buku.php?action=delete&id=' + id;
            }
        }

        function editBook(id) {
            console.log('Edit book called for id ' + id);
            fetch('buku.php?action=edit&id=' + id, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('modalTitle').textContent = 'Edit Buku';
                document.getElementById('formAction').value = 'edit';
                document.getElementById('bookId').value = data.id;
                document.getElementById('judul').value = data.judul;
                document.getElementById('penulis').value = data.penulis;
                document.getElementById('kategori_id').value = data.kategori_id;
                document.getElementById('deskripsi').value = data.deskripsi;
                document.getElementById('status').value = data.stok;
                document.getElementById('coverLama').value = data.cover;
                if (data.cover) {
                    document.getElementById('currentCover').innerHTML = '<img src="../assets/img/' + data.cover + '" alt="Current Cover" style="width: 100px; height: 140px; object-fit: cover; margin-top: 10px;">';
                } else {
                    document.getElementById('currentCover').innerHTML = '';
                }
                document.getElementById('bookModal').style.display = 'block';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal memuat data buku untuk diedit.');
            });
        }

        // Pre-fill form for editing
        <?php if ($edit_book): ?>
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('modalTitle').textContent = 'Edit Buku';
                document.getElementById('formAction').value = 'edit';
                document.getElementById('bookId').value = '<?php echo $edit_book['id']; ?>';
                document.getElementById('judul').value = '<?php echo addslashes($edit_book['judul']); ?>';
                document.getElementById('penulis').value = '<?php echo addslashes($edit_book['penulis']); ?>';
                document.getElementById('kategori_id').value = '<?php echo $edit_book['kategori_id']; ?>';
                document.getElementById('deskripsi').value = '<?php echo addslashes($edit_book['deskripsi']); ?>';
                document.getElementById('status').value = '<?php echo $edit_book['stok']; ?>';
                document.getElementById('coverLama').value = '<?php echo addslashes($edit_book['cover']); ?>';
                if ('<?php echo $edit_book['cover']; ?>') {
                    document.getElementById('currentCover').innerHTML = '<img src="../assets/img/<?php echo htmlspecialchars($edit_book['cover']); ?>" alt="Current Cover" style="width: 100px; height: 140px; object-fit: cover; margin-top: 10px;">';
                }
                document.getElementById('bookModal').style.display = 'block';
            });
        <?php endif; ?>
    </script>

    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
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
    </style>
</body>
</html>
<?php
// Menutup koneksi database
mysqli_close($conn);
?>

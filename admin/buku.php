<?php
session_start();
require_once '../config/koneksi.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'add') {
            $judul = escape($_POST['judul']);
            $penulis = escape($_POST['penulis']);
            $tahun_terbit = !empty($_POST['tahun_terbit']) ? (int)$_POST['tahun_terbit'] : 'NULL';
            $kategori_id = (int)$_POST['kategori_id'];
            $deskripsi = escape($_POST['deskripsi']);
            $stok = (int)$_POST['status'];
            $is_populer = isset($_POST['is_populer']) ? 1 : 0;
            $cover = '';

            if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../assets/img/';
                
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $file_name = time() . '_' . basename($_FILES['cover']['name']);
                $target_file = $upload_dir . $file_name;

                if (move_uploaded_file($_FILES['cover']['tmp_name'], $target_file)) {
                    $cover = $file_name;
                } else {
                    $message = 'Gagal mengupload cover. Pastikan folder assets/img ada dan memiliki permission write.';
                    $message_type = 'error';
                }
            }

            $query = "INSERT INTO buku (judul, penulis, tahun_terbit, kategori_id, deskripsi, stok, is_populer, cover) VALUES ('$judul', '$penulis', $tahun_terbit, $kategori_id, '$deskripsi', $stok, $is_populer, '$cover')";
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
            $tahun_terbit = !empty($_POST['tahun_terbit']) ? (int)$_POST['tahun_terbit'] : 'NULL';
            $kategori_id = (int)$_POST['kategori_id'];
            $deskripsi = escape($_POST['deskripsi']);
            $stok = (int)$_POST['status'];
            $is_populer = isset($_POST['is_populer']) ? 1 : 0;
            $cover = escape($_POST['cover_lama']);

            if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../assets/img/';
                
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $file_name = time() . '_' . basename($_FILES['cover']['name']);
                $target_file = $upload_dir . $file_name;

                if (move_uploaded_file($_FILES['cover']['tmp_name'], $target_file)) {
                    if (!empty($_POST['cover_lama']) && file_exists($upload_dir . $_POST['cover_lama'])) {
                        unlink($upload_dir . $_POST['cover_lama']);
                    }
                    $cover = $file_name;
                } else {
                    $message = 'Gagal mengupload cover. Pastikan folder assets/img ada dan memiliki permission write.';
                    $message_type = 'error';
                }
            }

            $query = "UPDATE buku SET judul='$judul', penulis='$penulis', tahun_terbit=$tahun_terbit, kategori_id=$kategori_id, deskripsi='$deskripsi', stok=$stok, is_populer=$is_populer, cover='$cover' WHERE id=$id";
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

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $query_cover = "SELECT cover FROM buku WHERE id=$id";
    $result_cover = query($query_cover);
    $cover_data = fetch_one($result_cover);

    $query = "DELETE FROM buku WHERE id=$id";
    if (query($query)) {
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

$query_buku = "SELECT b.*, kb.nama_kategori FROM buku b LEFT JOIN kategori_buku kb ON b.kategori_id = kb.id ORDER BY b.id DESC";
$result_buku = query($query_buku);
$books = fetch_all($result_buku);

$query_kategori = "SELECT * FROM kategori_buku ORDER BY nama_kategori";
$result_kategori = query($query_kategori);
$categories = fetch_all($result_kategori);

$edit_book = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query_edit = "SELECT * FROM buku WHERE id=$id";
    $result_edit = query($query_edit);
    $edit_book = fetch_one($result_edit);

    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode($edit_book);
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/dashboard_admin.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <h2><i class="fas fa-book-open"></i> Admin Panel</h2>
            <ul>
                <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="buku.php" class="active"><i class="fas fa-book"></i> Kelola Buku</a></li>
                <li><a href="kategori.php"><i class="fas fa-tags"></i> Kelola Kategori</a></li>
                <li><a href="pengguna.php"><i class="fas fa-users"></i> Kelola Pengguna</a></li>
                <li><a href="pengaturan.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
                <li><a href="../src/logout.php" style="margin-top: 20px;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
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

            <div class="filter-section">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" placeholder="Cari judul, penulis, atau kategori..." />
                </div>
                <div class="category-filter">
                    <i class="fas fa-filter filter-icon"></i>
                    <select id="categoryFilter">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo strtolower(trim(htmlspecialchars($cat['nama_kategori']))); ?>">
                                <?php echo htmlspecialchars($cat['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="btn-reset" onclick="resetFilters()">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cover</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Populer</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td><?php echo $book['id']; ?></td>
                                <td>
                                    <?php if (!empty($book['cover'])): ?>
                                        <?php
                                        // Cek apakah cover adalah URL atau path lokal
                                        if (filter_var($book['cover'], FILTER_VALIDATE_URL)) {
                                            $coverSrc = $book['cover'];
                                        } else {
                                            $coverSrc = '../assets/img/' . $book['cover'];
                                        }
                                        ?>
                                        <img src="<?php echo htmlspecialchars($coverSrc); ?>" alt="Cover" style="width: 50px; height: 70px; object-fit: cover;">
                                    <?php else: ?>
                                        <span style="color: #999;">No Cover</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($book['judul']); ?></td>
                                <td><?php echo htmlspecialchars($book['penulis']); ?></td>
                                <td><?php echo htmlspecialchars($book['tahun_terbit'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($book['nama_kategori'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($book['stok']); ?></td>
                                <td>
                                    <?php if ($book['is_populer'] == 1): ?>
                                        <span style="color: #f59e0b; font-weight: bold;">★</span>
                                    <?php else: ?>
                                        <span style="color: #d1d5db;">☆</span>
                                    <?php endif; ?>
                                </td>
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
                    <label for="tahun_terbit">Tahun Terbit</label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2100" placeholder="Contoh: 2024">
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
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" id="is_populer" name="is_populer" value="1">
                        <span>Tandai sebagai Buku Populer</span>
                    </label>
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


        function filterBooks() {
            var searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
            var selectedCategory = document.getElementById('categoryFilter').value.toLowerCase().trim();
            var rows = document.querySelectorAll('tbody tr');
            
            var visibleCount = 0;

            rows.forEach(function(row) {
                var titleCell = row.cells[2];
                var authorCell = row.cells[3];
                var yearCell = row.cells[4];
                var categoryCell = row.cells[5];

                var titleText = titleCell ? titleCell.textContent.toLowerCase().trim() : '';
                var authorText = authorCell ? authorCell.textContent.toLowerCase().trim() : '';
                var yearText = yearCell ? yearCell.textContent.toLowerCase().trim() : '';
                var categoryText = categoryCell ? categoryCell.textContent.toLowerCase().trim() : '';

                var matchesSearch = searchTerm === '' ||
                    titleText.includes(searchTerm) ||
                    authorText.includes(searchTerm) ||
                    yearText.includes(searchTerm) ||
                    categoryText.includes(searchTerm);

                var matchesCategory = selectedCategory === '' || categoryText.includes(selectedCategory);

                if (matchesSearch && matchesCategory) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            updateResultCount(visibleCount, rows.length);
        }

        function updateResultCount(visible, total) {
            var existingMsg = document.querySelector('.filter-result-msg');
            if (existingMsg) {
                existingMsg.remove();
            }

            if (visible === 0) {
                var msg = document.createElement('div');
                msg.className = 'filter-result-msg no-results';
                msg.innerHTML = '<i class="fas fa-search"></i> Tidak ada buku yang sesuai dengan filter';
                document.querySelector('.table-container').prepend(msg);
            } else if (visible < total) {
                var msg = document.createElement('div');
                msg.className = 'filter-result-msg';
                msg.innerHTML = '<i class="fas fa-filter"></i> Menampilkan ' + visible + ' dari ' + total + ' buku';
                document.querySelector('.table-container').prepend(msg);
            }
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('categoryFilter').value = '';
            filterBooks();
        }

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
                    document.getElementById('bookId').value = '';
                    document.getElementById('tahun_terbit').value = '';
                    document.getElementById('is_populer').checked = false;
                    document.getElementById('coverLama').value = '';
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

            var searchInput = document.getElementById('searchInput');
            var categoryFilter = document.getElementById('categoryFilter');

            if (searchInput) {
                searchInput.addEventListener('input', filterBooks);
                console.log('Search input listener added');
            } else {
                console.log('Search input not found');
            }

            if (categoryFilter) {
                categoryFilter.addEventListener('change', filterBooks);
                console.log('Category filter listener added');
            } else {
                console.log('Category filter not found');
            }

            <?php if (isset($edit_book) && $edit_book): ?>
                document.getElementById('modalTitle').textContent = 'Edit Buku';
                document.getElementById('formAction').value = 'edit';
                document.getElementById('bookId').value = '<?php echo $edit_book['id']; ?>';
                document.getElementById('judul').value = '<?php echo addslashes($edit_book['judul']); ?>';
                document.getElementById('penulis').value = '<?php echo addslashes($edit_book['penulis']); ?>';
                document.getElementById('tahun_terbit').value = '<?php echo $edit_book['tahun_terbit'] ?? ''; ?>';
                document.getElementById('kategori_id').value = '<?php echo $edit_book['kategori_id']; ?>';
                document.getElementById('deskripsi').value = '<?php echo addslashes($edit_book['deskripsi']); ?>';
                document.getElementById('status').value = '<?php echo $edit_book['stok']; ?>';
                document.getElementById('is_populer').checked = <?php echo ($edit_book['is_populer'] == 1) ? 'true' : 'false'; ?>;
                document.getElementById('coverLama').value = '<?php echo addslashes($edit_book['cover']); ?>';
                if ('<?php echo $edit_book['cover']; ?>') {
                    <?php
                    // Cek apakah cover adalah URL atau path lokal
                    if (filter_var($edit_book['cover'], FILTER_VALIDATE_URL)) {
                        $editCoverSrc = $edit_book['cover'];
                    } else {
                        $editCoverSrc = '../assets/img/' . $edit_book['cover'];
                    }
                    ?>
                    document.getElementById('currentCover').innerHTML = '<img src="<?php echo htmlspecialchars($editCoverSrc); ?>" alt="Current Cover" style="width: 100px; height: 140px; object-fit: cover; margin-top: 10px;">';
                }
                document.getElementById('bookModal').style.display = 'block';
            <?php endif; ?>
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
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('modalTitle').textContent = 'Edit Buku';
                document.getElementById('formAction').value = 'edit';
                document.getElementById('bookId').value = data.id;
                document.getElementById('judul').value = data.judul;
                document.getElementById('penulis').value = data.penulis;
                document.getElementById('tahun_terbit').value = data.tahun_terbit || '';
                document.getElementById('kategori_id').value = data.kategori_id;
                document.getElementById('deskripsi').value = data.deskripsi;
                document.getElementById('status').value = data.stok;
                document.getElementById('is_populer').checked = data.is_populer == 1;
                document.getElementById('coverLama').value = data.cover;
                if (data.cover) {
                    // Cek apakah cover adalah URL atau path lokal
                    let coverSrc = data.cover;
                    if (!coverSrc.startsWith('http://') && !coverSrc.startsWith('https://')) {
                        coverSrc = '../assets/img/' + data.cover;
                    }
                    document.getElementById('currentCover').innerHTML = '<img src="' + coverSrc + '" alt="Current Cover" style="width: 100px; height: 140px; object-fit: cover; margin-top: 10px;">';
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

        .form-group input[type="checkbox"] {
            width: auto;
            margin: 0;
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
            border: none;
            cursor: pointer;
            text-decoration: none;
            border-radius: 3px;
            margin-right: 5px;
        }

        .btn-edit:hover {
            background-color: #d97706;
        }

        .btn-delete {
            background-color: #ef4444;
            color: white;
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            border-radius: 3px;
        }

        .btn-delete:hover {
            background-color: #dc2626;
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

        .filter-section {
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 20px;
            flex-wrap: wrap;
        }

        .search-group,
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .search-group label,
        .filter-group label {
            font-weight: bold;
            margin: 0;
        }

        .search-group input {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            min-width: 250px;
            font-size: 14px;
        }

        .filter-group select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            min-width: 200px;
            font-size: 14px;
        }
    </style>
</body>
</html>
<?php
mysqli_close($conn);
?>

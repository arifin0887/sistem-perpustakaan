<?php
session_start();
include 'koneksi.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tambah data sirkulasi
    if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
        $book_id = $_POST['book_id'];
        $member_id = $_POST['member_id'];
        $borrow_date = $_POST['borrow_date'];

        $insert_query = "INSERT INTO circulation (book_id, member_id, borrow_date) VALUES ('$book_id', '$member_id', '$borrow_date')";
        mysqli_query($koneksi, $insert_query);

        // Log the activity
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $book_title_query = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT judul_buku FROM tbl_buku WHERE id = '$book_id'"))['judul_buku'];
            $member_name_query = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama FROM tbl_anggota WHERE id = '$member_id'"))['nama'];
            $aktivitas = "Admin menambahkan sirkulasi baru: Buku '{$book_title_query}' dipinjam oleh '{$member_name_query}' pada {$borrow_date}.";
            $log_sql = "INSERT INTO log_aktivitas (user_id, aktivitas) VALUES ('$user_id', '$aktivitas')";
            mysqli_query($koneksi, $log_sql);
        }

        header("Location: sirkulasi_admin.php");
        exit;
    }

    // Kembali buku
    if (isset($_POST['aksi']) && $_POST['aksi'] === 'kembali') {
        $circulation_id = $_POST['circulation_id'];
        $return_date = date('Y-m-d');

        $update_query = "UPDATE circulation SET return_date = '$return_date' WHERE id = '$circulation_id'";
        mysqli_query($koneksi, $update_query);

        // Log the activity
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $sirkulasi_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT c.book_id, c.member_id FROM circulation c WHERE c.id = '$circulation_id'"));
            $book_title_query = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT judul_buku FROM tbl_buku WHERE id = '{$sirkulasi_data['book_id']}'"))['judul_buku'];
            $member_name_query = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama FROM tbl_anggota WHERE id = '{$sirkulasi_data['member_id']}'"))['nama'];
            $aktivitas = "Admin mengonfirmasi pengembalian buku: '{$book_title_query}' oleh '{$member_name_query}' pada {$return_date}.";
            $log_sql = "INSERT INTO log_aktivitas (user_id, aktivitas) VALUES ('$user_id', '$aktivitas')";
            mysqli_query($koneksi, $log_sql);
        }

        header("Location: sirkulasi_admin.php");
        exit;
    }

    // Hapus data sirkulasi
    if (isset($_POST['aksi']) && $_POST['aksi'] === 'hapus') {
        $circulation_id = $_POST['circulation_id'];
        
        // Fetch details before deleting for logging
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $sirkulasi_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT c.book_id, c.member_id, c.borrow_date FROM circulation c WHERE c.id = '$circulation_id'"));
            $book_title_query = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT judul_buku FROM tbl_buku WHERE id = '{$sirkulasi_data['book_id']}'"))['judul_buku'];
            $member_name_query = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama FROM tbl_anggota WHERE id = '{$sirkulasi_data['member_id']}'"))['nama'];
            $aktivitas = "Admin menghapus data sirkulasi: Buku '{$book_title_query}' oleh '{$member_name_query}' (Pinjam: {$sirkulasi_data['borrow_date']}).";
            $log_sql = "INSERT INTO log_aktivitas (user_id, aktivitas) VALUES ('$user_id', '$aktivitas')";
            mysqli_query($koneksi, $log_sql);
        }

        $delete_query = "DELETE FROM circulation WHERE id = '$circulation_id'";
        mysqli_query($koneksi, $delete_query);
        header("Location: sirkulasi_admin.php");
        exit;
    }
}

// Fetch circulation data
$query = "SELECT c.id, c.book_id, b.judul_buku, a.nama AS peminjam, c.borrow_date, 
          DATE_ADD(c.borrow_date, INTERVAL 7 DAY) AS due_date, c.return_date
          FROM circulation c
          JOIN tbl_buku b ON c.book_id = b.id
          JOIN tbl_anggota a ON c.member_id = a.id";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sirkulasi Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
/* Base Styles for consistency */
body {
    background: linear-gradient(135deg, #dfe9f3 0%, #ffffff 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Sidebar */
.sidebar {
    height: 100vh;
    width: 230px;
    background: linear-gradient(160deg, #4154f1, #6dd5ed);
    color: white;
    padding: 20px;
    position: fixed;
    left: 0;
    top: 0;
    box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
}

.sidebar a {
    color: #f1f1f1;
    text-decoration: none;
    display: block;
    padding: 12px 15px;
    margin: 8px 0;
    border-radius: 8px;
    transition: 0.3s;
    font-weight: 500;
}

.sidebar a:hover {
    background: rgba(255, 255, 255, 0.2);
    padding-left: 20px;
}

.profile {
    text-align: center;
    margin-bottom: 40px;
}

.profile i {
    font-size: 70px;
    color: #fff;
}

.profile h4 {
    margin-top: 10px;
    font-weight: 600;
}

/* Main content */
.main-content {
    margin-left: 230px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.navbar {
    background: #4154f1;
    color: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.navbar-brand, .navbar-text {
    color: white !important;
    font-weight: 500;
}

/* Table styles */
.table {
    background-color: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.table thead {
    background-color: #4154f1;
    color: white;
}

.table th, .table td {
    padding: 12px 15px;
    vertical-align: middle;
    border-top: 1px solid #dee2e6;
}

.table tbody tr:hover {
    background-color: #f5f5f5;
}

/* Button styles */
.btn-primary {
    background-color: #4154f1;
    border-color: #4154f1;
    transition: background-color 0.3s, border-color 0.3s;
}

.btn-primary:hover {
    background-color: #3647b0;
    border-color: #3647b0;
}

.btn-success {
    background-color: #28a745;
    border-color: #28a745;
    transition: background-color 0.3s, border-color 0.3s;
}

.btn-success:hover {
    background-color: #218838;
    border-color: #1e7e34;
}

.btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
    transition: background-color 0.3s, border-color 0.3s;
}

.btn-danger:hover {
    background-color: #c82333;
    border-color: #bd2130;
}

/* Modal styles */
.modal-content {
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.modal-header {
    background-color: #4154f1;
    color: white;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
}

.modal-title {
    font-weight: 600;
}

.modal-footer .btn {
    border-radius: 8px;
}

/* Specific styles for this page */
.fine {
    color: #dc3545; /* Red color for fines */
    font-weight: bold;
}

footer {
    background: #343a40;
    color: white;
    padding: 12px 0;
    margin-top: auto;
    text-align: center;
}
</style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar">
        <div class="profile">
            <i class="bi bi-person-circle"></i>
            <h4>Admin</h4>
        </div>
        <a href="index_admin.php" class="bi bi-speedometer2"> Dashboard</a>
        <a href="databuku.php" class="bi bi-table"> Kelola Data</a>
        <a href="sirkulasi_admin.php" class="bi bi-grid"> Sirkulasi</a>
        
        <a href="laporan.php" class="bi bi-journal-text"> Laporan</a>
        <a href="login.php" class="bi bi-box-arrow-right"> Logout</a>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">📚 E-Library</a>
                <span class="navbar-text">Sistem Informasi Perpustakaan</span>
            </div>
        </nav>

        <div class="container mt-4 flex-grow-1">
            <h1 class="mb-4">Sirkulasi Buku</h1>
            <!-- Tambah Data -->
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="bi bi-plus-circle"></i> Tambah Data
            </button>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Buku</th>
                            <th>Judul Buku</th>
                            <th>Peminjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $due_date_obj = new DateTime($row['due_date']);
                            $now_obj = new DateTime();
                            $late_days = 0;
                            if ($row['return_date'] == NULL) { // Book is not returned yet
                                if ($now_obj > $due_date_obj) {
                                    $late_days = $now_obj->diff($due_date_obj)->days;
                                }
                            } else { // Book is returned
                                $return_date_obj = new DateTime($row['return_date']);
                                if ($return_date_obj > $due_date_obj) {
                                    $late_days = $return_date_obj->diff($due_date_obj)->days;
                                }
                            }
                            $fine = $late_days * 1000;
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['book_id']) ?></td>
                            <td><?= htmlspecialchars($row['judul_buku']) ?></td>
                            <td><?= htmlspecialchars($row['peminjam']) ?></td>
                            <td><?= htmlspecialchars($row['borrow_date']) ?></td>
                            <td><?= htmlspecialchars($row['due_date']) ?></td>
                            <td class="<?= $fine > 0 ? 'fine' : '' ?>">Rp. <?= number_format($fine,0,',','.') ?></td>
                            <td>
                                <?php if ($row['return_date'] == NULL) { ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="aksi" value="kembali">
                                    <input type="hidden" name="circulation_id" value="<?= htmlspecialchars($row['id']) ?>">
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Konfirmasi pengembalian buku ini?')"><i class="bi bi-check-lg"></i> Kembali</button>
                                </form>
                                <?php } else { ?>
                                    <span class="badge bg-secondary">Dikembalikan</span>
                                <?php } ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="circulation_id" value="<?= htmlspecialchars($row['id']) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah yakin ingin menghapus data?')"><i class="bi bi-trash"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <p class="mt-3"><strong>Note:</strong> Masa peminjaman buku 7 hari. Denda Rp 1.000/hari jika terlambat.</p>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
    <h5 class="modal-title" id="tambahModalLabel">Tambah Data Sirkulasi</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<form method="POST">
    <input type="hidden" name="aksi" value="tambah">
    <div class="mb-3">
        <label for="book_id" class="form-label">Buku</label>
        <select class="form-select" name="book_id" required>
            <option value="" disabled selected>Pilih Buku</option>
            <?php
            $books = mysqli_query($koneksi, "SELECT id, judul_buku FROM tbl_buku");
            while ($book = mysqli_fetch_assoc($books)) {
                echo "<option value='{$book['id']}'>" . htmlspecialchars($book['judul_buku']) . "</option>";
            }
            ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="member_id" class="form-label">Peminjam</label>
        <select class="form-select" name="member_id" required>
            <option value="" disabled selected>Pilih Peminjam</option>
            <?php
            $members = mysqli_query($koneksi, "SELECT id, nama FROM tbl_anggota");
            while ($member = mysqli_fetch_assoc($members)) {
                echo "<option value='{$member['id']}'>" . htmlspecialchars($member['nama']) . "</option>";
            }
            ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="borrow_date" class="form-label">Tanggal Pinjam</label>
        <input type="date" class="form-control" name="borrow_date" required>
    </div>
    <div class="modal-footer px-0 pb-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>
</div>
</div>
</div>
</div>

<!-- Footer -->
<footer>
    <p>&copy; 2024 E-Library. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
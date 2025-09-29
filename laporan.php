<?php
session_start();
include 'koneksi.php'; // Include your database connection

// Fetch circulation report data
$query = "SELECT c.id, c.book_id, b.judul_buku, m.nama, c.borrow_date, DATE_ADD(c.borrow_date, INTERVAL 7 DAY) AS due_date, c.return_date, IF(c.return_date IS NULL, DATEDIFF(NOW(), DATE_ADD(c.borrow_date, INTERVAL 7 DAY)), DATEDIFF(c.return_date, DATE_ADD(c.borrow_date, INTERVAL 7 DAY))) AS late_days
          FROM circulation c
          JOIN tbl_buku b ON c.book_id = b.id
          JOIN tbl_anggota m ON c.member_id = m.id";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Sirkulasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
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

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            transition: background-color 0.3s, border-color 0.3s;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        /* Fine highlight */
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
        <!-- Sidebar -->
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

        <!-- Main Content -->
        <div class="main-content">
            <nav class="navbar navbar-light">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#">📚 E-Library</a>
                    <span class="navbar-text">Sistem Informasi Perpustakaan</span>
                </div>
            </nav>

            <div class="container mt-5 flex-grow-1">
                <h1 class="mb-4">Laporan Sirkulasi</h1>
                <button class="btn btn-success mb-3" onclick="window.print()"><i class="bi bi-printer"></i> Print Laporan</button>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID SKL</th>
                                <th>Buku</th>
                                <th>Peminjam</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Tgl Dikembalikan</th>
                                <th>Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total_fine = 0;
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                $fine = $row['late_days'] > 0 ? $row['late_days'] * 1000 : 0;
                                $total_fine += $fine;
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row['book_id'] ?></td>
                                <td><?= $row['judul_buku'] ?></td>
                                <td><?= $row['nama'] ?></td>
                                <td><?= $row['borrow_date'] ?></td>
                                <td><?= $row['due_date'] ?></td>
                                <td><?= $row['return_date'] ?: 'Belum Dikembalikan' ?></td>
                                <td class="<?= $fine > 0 ? 'fine' : '' ?>">Rp. <?= number_format($fine, 0, ',', '.') ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <p class="mt-4"><strong>Total Denda: </strong><span class="<?= $total_fine > 0 ? 'fine' : '' ?>">Rp. <?= number_format($total_fine, 0, ',', '.') ?></span></p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 E-Library. All rights reserved.</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
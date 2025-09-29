<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Perpustakaan</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Custom CSS -->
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

    .btn-primary {
      background-color: #4154f1;
      border-color: #4154f1;
      transition: background-color 0.3s, border-color 0.3s;
    }

    .btn-primary:hover {
      background-color: #3647b0;
      border-color: #3647b0;
    }

    .btn-warning {
      background-color: #ffc107;
      border-color: #ffc107;
      color: #212529; /* Darker text for better contrast */
    }

    .btn-warning:hover {
      background-color: #e0a800;
      border-color: #e0a800;
    }

    .btn-danger {
      background-color: #dc3545;
      border-color: #dc3545;
    }

    .btn-danger:hover {
      background-color: #c82333;
      border-color: #c82333;
    }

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
          <span class="navbar-text">
            Sistem Informasi Perpustakaan
          </span>
        </div>
      </nav>

      <!-- Table Section -->
      <div class="container mt-4 flex-grow-1">
        <h2 class="mb-4">Data Buku</h2>
        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addBookModal">
          <i class="bi bi-plus-circle"></i> Tambah Data Buku
        </button>
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Kelola</th>
              </tr>
            </thead>
            <tbody>
              <?php
              include 'koneksi.php';
              $no = 1;
              $data = mysqli_query($koneksi,"select * from tbl_buku");
              while($d = mysqli_fetch_array($data)){
              ?>
              <tr>
                  <td><?php echo $no++;?></td>
                  <td><?php echo $d['judul_buku'];?></td>
                  <td><?php echo $d['pengarang'];?></td>
                  <td><?php echo $d['penerbit'];?></td>
                  <td><?php echo $d['tahun_terbit'];?></td>
                  <td>
                      <button type="button" class="btn btn-warning btn-sm editBtn" data-bs-toggle="modal" data-bs-target="#editModal" data-id="<?php echo $d['id']; ?>" data-judul="<?php echo $d['judul_buku']; ?>" data-pengarang="<?php echo $d['pengarang']; ?>" data-penerbit="<?php echo $d['penerbit']; ?>" data-tahun="<?php echo $d['tahun_terbit']; ?>">
                      <i class="bi bi-pencil-square"></i> EDIT</button>
                      <a href="delete.php?id=<?php echo $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i> DELETE</a>
                  </td>
              </tr>   
              <?php  
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal for Adding Book -->
  <div class="modal fade" id="addBookModal" tabindex="-1" aria-labelledby="addBookModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addBookModalLabel">Tambah Data Buku</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="simpan.php" method="POST">
            <div class="mb-3">
              <label for="id_buku" class="form-label">ID</label>
              <input type="number" class="form-control" id="id_buku" name="id_buku" required>
            </div>
            <div class="mb-3">
              <label for="judul_buku" class="form-label">Judul</label>
              <input type="text" class="form-control" id="judul_buku" name="judul_buku" required>
            </div>
            <div class="mb-3">
              <label for="pengarang" class="form-label">Pengarang</label>
              <input type="text" class="form-control" id="pengarang" name="pengarang" required>
            </div>
            <div class="mb-3">
              <label for="penerbit" class="form-label">Penerbit</label>
              <input type="text" class="form-control" id="penerbit" name="penerbit" required>
            </div>
            <div class="mb-3">
              <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
              <input type="text" class="form-control" id="tahun_terbit" name="tahun_terbit" required>
            </div>
            <div class="modal-footer px-0 pb-0">
              <button type="submit" class="btn btn-primary">TAMBAH</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CANCEL</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Data Buku</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editForm" action="update.php" method="POST">
            <input type="hidden" name="id_buku" id="editIdBuku">
            <div class="mb-3">
              <label for="editJudulBuku" class="form-label">Judul</label>
              <input type="text" class="form-control" id="editJudulBuku" name="judul_buku" required>
            </div>
            <div class="mb-3">
              <label for="editPengarang" class="form-label">Pengarang</label>
              <input type="text" class="form-control" id="editPengarang" name="pengarang" required>
            </div>
            <div class="mb-3">
              <label for="editPenerbit" class="form-label">Penerbit</label>
              <input type="text" class="form-control" id="editPenerbit" name="penerbit" required>
            </div>
            <div class="mb-3">
              <label for="editTahunTerbit" class="form-label">Tahun Terbit</label>
              <input type="text" class="form-control" id="editTahunTerbit" name="tahun_terbit" required>
            </div>
            <div class="modal-footer px-0 pb-0">
              <button type="submit" class="btn btn-primary">UPDATE</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CANCEL</button>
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

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var editButtons = document.querySelectorAll('.editBtn');
      
      editButtons.forEach(function (button) {
        button.addEventListener('click', function () {
          var id = this.getAttribute('data-id');
          var judul = this.getAttribute('data-judul');
          var pengarang = this.getAttribute('data-pengarang');
          var penerbit = this.getAttribute('data-penerbit');
          var tahun = this.getAttribute('data-tahun');

          // Set values into the modal's form
          document.getElementById('editIdBuku').value = id;
          document.getElementById('editJudulBuku').value = judul;
          document.getElementById('editPengarang').value = pengarang;
          document.getElementById('editPenerbit').value = penerbit;
          document.getElementById('editTahunTerbit').value = tahun;
        });
      });
    });
  </script>
</body>
</html>
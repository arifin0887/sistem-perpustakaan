<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Anggota</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Custom CSS -->
  <style>
    body {
      background-color: #d0d6e2;
    }
    
    .sidebar {
      height: 100vh;
      width: 200px;
      background-color: #343a40;
      color: white;
      padding: 15px;
    }
    
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      margin-bottom: 15px;
    }

    .sidebar a:hover {
      background-color: #495057;
      padding-left: 10px;
      border-radius: 5px;
    }

    .profile {
      text-align: center;
      margin-bottom: 30px;
    }

    .profile i {
      font-size: 80px;
      color: white; 
    }

    .profile h4 {
      color: white;
      margin-top: 10px;
    }

    .dashboard-cards .card {
      margin: 10px;
      padding: 15px;
      text-align: center;
      border: none;
      border-radius: 8px;
      color: white;
    }

    .card-blue {
      background-color: #007bff;
    }

    .card-orange {
      background-color: #fd7e14;
    }

    .card-green {
      background-color: #28a745;
    }

    .card-red {
      background-color: #dc3545;
    }

    .navbar {
      background-color: #28a745;
      color: white;
    }

    .navbar-brand {
      color: white;
    }

    .navbar-brand:hover {
      color: #d0d6e2;
    }

    footer {
      background-color: black;
      color: white;
      padding: 10px 0;
      position: absolute;
      bottom: 0;
      width: 100%;
      text-align: center;
    }
  </style>
</head>
<body>

  <div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3">
      <div class="profile">
        <i class="bi bi-person-circle"></i>
        <h4>Admin</h4>
      </div>
      <a href="index_admin.php" class="bi bi-speedometer2"> Dashboard</a>
      <a href="databuku.php" class="bi bi-table"> Kelola Data</a>
      <a href="sirkulasi_admin.php" class="bi bi-grid"> Sirkulasi</a>
      <a href="laporan.php" class="bi bi-people-circle"> Laporan</a>
      <a href="login.php" class="bi bi-box-arrow-right"> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1">
      <nav class="navbar navbar-light">
        <div class="container-fluid">
          <a class="navbar-brand" href="#">E-Library</a>
          <span class="navbar-text">
            Sistem Informasi Perpustakaan
          </span>
        </div>
      </nav>

      <!-- Table Section -->
      <div class="container mt-4">
        <h2 class="mb-4">Data Anggota</h2>
        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addBookModal">
          Tambah Data Anggota
        </button>
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Jenis Kelamin</th>
              <th>Jurusan</th>
              <th>Kelas</th>
              <th>No.Telepon</th>
              <th>Kelola</th>
            </tr>
            <?php
            include 'koneksi.php';
            $no = 1;
            $data = mysqli_query($koneksi,"select * from tbl_anggota");
            while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?php echo $no++;?></td>
                <td><?php echo $d['nama'];?></td>
                <td><?php echo $d['email'];?></td>
                <td><?php echo $d['jenis_kelamin'];?></td>
                <td><?php echo $d['jurusan'];?></td>
                <td><?php echo $d['kelas'];?></td>
                <td><?php echo $d['telepon'];?></td>
                <td>
                    <button type="button" class="btn btn-warning btn-sm editBtn" data-bs-toggle="modal" data-bs-target="#editModal" data-id="<?php echo $d['id']; ?>" data-nama="<?php echo $d['nama']; ?>" data-email="<?php echo $d['email']; ?>" data-jenis_kelamin="<?php echo $d['jenis_kelamin']; ?>" data-jurusan="<?php echo $d['jurusan']; ?>" data-kelas="<?php echo $d['kelas']; ?>" data-telepon="<?php echo $d['telepon']; ?>">
                     EDIT</button>
                    <a href="delete1.php?id=<?php echo $d['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">DELETE</a>
                </td>
            </tr>   
            <?php  
            }
            ?>
        </table>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>&copy; 2024 E-Library. All rights reserved.</p>
  </footer>

  <!-- Modal for Adding Book -->
  <div class="modal fade" id="addBookModal" tabindex="-1" aria-labelledby="addBookModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addBookModalLabel">Tambah Data Anggota</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form action="simpan1.php" method="POST">
                <div class="mb-2">
                    <label for="id" class="form-label">ID</label>
                    <input type="int" class="form-control" id="id" name="id" required>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="" disabled selected>Pilih Jenis Kelamin</option>
                        <option value="Laki-Laki">Laki-Laki</option>
                        <option value="Perempuan">Perempuan</option>
                   </select>
                </div>
                <div class="mb-3">
                    <label for="jurusan" class="form-label">Jurusan</label>
                    <select class="form-select" id="jurusan" name="jurusan" required>
                        <option value="" disabled selected>Pilih Jurusan</option>
                        <option value="AKL">Akutansi Keuangan Lembaga</option>
                        <option value="MPLB">Manajemen Perkantoran dan Layanan Bisnis</option>
                        <option value="PPLG">Pengembangan Perangkat Lunak Dan Gim</option>
                        <option value="PM">Pemasaran</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="kelas" class="form-label">Kelas</label>
                    <select class="form-select" id="kelas" name="kelas" required>
                        <option value="" disabled selected>Pilih Kelas</option>
                        <option value="10">Kelas 10</option>
                        <option value="11">Kelas 11</option>
                        <option value="12">Kelas 12</option>
                   </select>
                </div>
                <div class="mb-3">
                    <label for="telepon" class="form-label">No.Telepon</label>
                    <input type="text" class="form-control" id="telepon" name="telepon" required>
                </div>
                <button type="submit" class="btn btn-primary">TAMBAH</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CANCEL</button>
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
        <h5 class="modal-title" id="editModalLabel">Edit Data Anggota</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editForm" action="update1.php" method="POST">
          <input type="hidden" name="id" id="editId">
          <div class="mb-3">
            <label for="editJudulBuku" class="form-label">Nama</label>
            <input type="text" class="form-control" id="editNama" name="nama" required>
          </div>
          <div class="mb-3">
            <label for="editJudulBuku" class="form-label">Email</label>
            <input type="text" class="form-control" id="editEmail" name="email" required>
          </div>
          <div class="mb-3">
            <label for="editPengarang" class="form-label">Jenis Kelamin</label>
            <input type="text" class="form-control" id="editJenis_kelamin" name="jenis_kelamin" required>
          </div>
          <div class="mb-3">
            <label for="editPenerbit" class="form-label">Jurusan</label>
            <input type="text" class="form-control" id="editJurusan" name="jurusan" required>
          </div>
          <div class="mb-3">
            <label for="editTahunTerbit" class="form-label">Kelas</label>
            <input type="text" class="form-control" id="editKelas" name="kelas" required>
          </div>
          <div class="mb-3">
            <label for="editTahunTerbit" class="form-label">No.Telepon</label>
            <input type="text" class="form-control" id="editTelepon" name="telepon" required>
          </div>
          <button type="submit" class="btn btn-primary">UPDATE</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CANCEL</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
  var editButtons = document.querySelectorAll('.editBtn');
  
  editButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      var id = this.getAttribute('data-id');
      var nama = this.getAttribute('data-nama');
      var email = this.getAttribute('data-email'); 
      var jenis_kelamin = this.getAttribute('data-jenis_kelamin');
      var jurusan = this.getAttribute('data-jurusan');
      var kelas = this.getAttribute('data-kelas');
      var telepon = this.getAttribute('data-telepon');

      // Set values into the modal's form
      document.getElementById('editId').value = id; 
      document.getElementById('editNama').value = nama;
      document.getElementById('editEmail').value = email;
      document.getElementById('editJenis_kelamin').value = jenis_kelamin;
      document.getElementById('editJurusan').value = jurusan;
      document.getElementById('editKelas').value = kelas;
      document.getElementById('editTelepon').value = telepon;
    });
  });
});

</script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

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
        <h4>User</h4>
      </div>
      <a href="index_user.php" class="bi bi-speedometer2"> Dashboard</a>
      <a href="databuku_user.php" class="bi bi-table"> Kelola Data</a>
      <a href="sirkulasi.php" class="bi bi-grid"> Sirkulasi</a>
      <a href="#" class="bi bi-people-circle"> LogData</a>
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
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama</th>
              <th>Jenis Kelamin</th>
              <th>Jurusan</th>
              <th>Kelas</th>
              <th>No.Telepon</th>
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
                <td><?php echo $d['jenis_kelamin'];?></td>
                <td><?php echo $d['jurusan'];?></td>
                <td><?php echo $d['kelas'];?></td>
                <td><?php echo $d['telepon'];?></td>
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

</body>
</head>
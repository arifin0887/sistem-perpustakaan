<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Buku - E-Library</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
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

    /* Table styling */
    .table-container {
      background: #fff;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }

    table thead {
      background: #4154f1;
      color: white;
    }

    table tbody tr:hover {
      background: #f1f3f9;
      transition: 0.3s;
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

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="profile">
      <i class="bi bi-person-circle"></i>
      <h4>User</h4>
    </div>
    <a href="index_user.php" class="bi bi-speedometer2"> Dashboard</a>
    <a href="databuku_user.php" class="bi bi-book"> Buku</a>
    <a href="sirkulasi.php" class="bi bi-arrow-repeat"> Sirkulasi</a>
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

    <!-- Table Section -->
    <div class="container my-4">
      <div class="table-container">
        <h3 class="mb-4">📖 Data Buku</h3>
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
              </tr>
            </thead>
            <tbody>
              <?php
              include 'koneksi.php';
              $no = 1;
              $data = mysqli_query($koneksi,"SELECT * FROM tbl_buku");
              while($d = mysqli_fetch_array($data)){
              ?>
              <tr>
                <td><?php echo $no++;?></td>
                <td><?php echo $d['judul_buku'];?></td>
                <td><?php echo $d['pengarang'];?></td>
                <td><?php echo $d['penerbit'];?></td>
                <td><?php echo $d['tahun_terbit'];?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer>
      <p>&copy; 2024 E-Library. All rights reserved.</p>
    </footer>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

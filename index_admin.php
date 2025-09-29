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

    .dashboard-cards .card {
      border: none;
      border-radius: 16px;
      padding: 25px;
      text-align: center;
      color: #fff;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
      height: 100%; /* Ensure cards have equal height */
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .dashboard-cards .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.2);
    }

    .card-blue {
      background: linear-gradient(135deg, #36d1dc, #5b86e5);
    }

    .card-orange {
      background: linear-gradient(135deg, #f7971e, #ffd200);
    }

    .card-green {
      background: linear-gradient(135deg, #56ab2f, #a8e063);
    }

    .card-red {
      background: linear-gradient(135deg, #ff416c, #ff4b2b);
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
      <a href="laporan.php" class="bi bi-journal-text"> Laporan</a> <!-- Changed icon to a more fitting one -->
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

      <div class="container mt-4 flex-grow-1">
        <h3 class="mb-4">Dashboard Administrator</h3>
        
        <div class="row dashboard-cards g-4"> <!-- Added g-4 for consistent spacing -->
          <div class="col-md-3">
            <div class="card card-blue">
              <div>
                <h4>4</h4>
                <p>Buku</p>
              </div>
              <a href="databuku.php" class="text-white fw-bold">More info <i class="bi bi-arrow-right-circle"></i></a>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card card-orange">
              <div>
                <h4>4</h4>
                <p>Anggota</p>
              </div>
              <a href="dataanggota.php" class="text-white fw-bold">More info <i class="bi bi-arrow-right-circle"></i></a>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card card-green">
              <div>
                <h4>1</h4>
                <p>Sirkulasi yang berjalan</p>
              </div>
              <a href="#" class="text-white fw-bold">More info <i class="bi bi-arrow-right-circle"></i></a>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card card-red">
              <div>
                <h4>2</h4>
                <p>Laporan Sirkulasi</p>
              </div>
              <a href="#" class="text-white fw-bold">More info <i class="bi bi-arrow-right-circle"></i></a>
            </div>
          </div>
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
</body>
</html>
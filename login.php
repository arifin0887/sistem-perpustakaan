<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Perpustakaan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #4154f1 0%, #6dd5ed 100%); /* Warna sesuai dashboard */
      font-family: 'Segoe UI', Roboto, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }

    .login-container {
      background-color: #ffffff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      text-align: center;
      max-width: 400px;
      width: 90%;
      transition: all 0.3s ease-in-out;
    }

    .login-container:hover {
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
    }

    .login-container img {
      width: 100px;
      margin-bottom: 20px;
      border-radius: 50%;
      border: 3px solid #4154f1;
      padding: 5px;
      background-color: #fff;
    }

    .login-container h2 {
      margin-bottom: 25px;
      font-size: 1.8em;
      font-weight: 700;
      color: #4154f1;
    }

    .input-group {
      margin-bottom: 20px;
    }

    .input-group-text {
      background-color: #4154f1;
      color: #fff;
      border: 1px solid #4154f1;
      border-right: none;
      padding: 0.75rem 1rem;
      border-radius: 0.375rem 0 0 0.375rem;
    }

    .form-control {
      border: 1px solid #ccc;
      border-left: none;
      padding: 0.75rem 1rem;
      border-radius: 0 0.375rem 0.375rem 0;
    }

    .form-control:focus {
      border-color: #4154f1;
      box-shadow: 0 0 0 0.25rem rgba(65, 84, 241, 0.25);
      outline: none;
    }

    .btn-login {
      background-color: #4154f1;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 8px;
      font-size: 1.1em;
      font-weight: 600;
      width: 100%;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-login:hover {
      background-color: #3647b0;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .btn-login:active {
      transform: translateY(0);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    #message {
      font-size: 0.9em;
      color: #dc3545;
    }

    @media (max-width: 576px) {
      .login-container {
        padding: 30px 20px;
      }
      .login-container img {
        width: 80px;
      }
      .login-container h2 {
        font-size: 1.6em;
        margin-bottom: 20px;
      }
      .btn-login {
        padding: 10px 20px;
        font-size: 1em;
      }
    }
  </style>
</head>
<body>

  <div class="login-container">
    <img src="buku.jpg" alt="Logo Perpustakaan">
    <h2>E-Library Login</h2>

    <form id="loginForm" action="cek_login.php" method="POST">
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-person"></i></span>
        <input type="text" class="form-control" name="username" placeholder="Username" required>
      </div>

      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" class="form-control" name="password" placeholder="Password" required>
      </div>

      <button type="submit" class="btn btn-login">Masuk</button>
    </form>

    <div id="message" class="mt-3"></div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

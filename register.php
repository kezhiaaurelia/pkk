<?php
include 'config.php';

if (isset($_POST['register'])) {
  $username = trim($_POST['username']);
  $email    = trim($_POST['email']);
  $password = trim($_POST['password']); // masih tanpa hash biar konsisten sama login.php
  $role     = 'user';

  $query = "INSERT INTO tb_users (username, email, password, role) 
            VALUES ('$username', '$email', '$password', '$role')";

  if (mysqli_query($conn, $query)) {
    echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
  } else {
    echo "<script>alert('Registrasi gagal!');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar | Sweet Bites 🍓</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Fredoka', 'Poppins', sans-serif;
      background-color: #fff0f6;
      color: #444;
    }

    header {
      background: #fff;
      padding: 15px 40px;
      border-bottom: 2px solid #ffd6e7;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 8px rgba(255, 192, 203, 0.2);
    }

    header h1 {
      font-weight: 700;
      color: #ff8fab;
    }

    nav a {
      margin-left: 20px;
      text-decoration: none;
      color: #444;
      font-weight: 500;
      transition: color 0.2s;
    }

    nav a:hover {
      color: #ff8fab;
    }

    .register-container {
      min-height: 80vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(255, 170, 200, 0.3);
      border: 2px solid #ffd6e7;
      padding: 35px;
      width: 100%;
      max-width: 420px;
      text-align: center;
    }

    .card h3 {
      color: #ff8fab;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .form-label {
      font-weight: 500;
      color: #ff8fab;
    }

    .form-control {
      border-radius: 12px;
      border: 1.5px solid #ffd6e7;
      padding: 10px;
    }

    .btn-register {
      background: linear-gradient(135deg, #ffb3c6, #ff8fab);
      border: none;
      color: white;
      font-weight: 600;
      border-radius: 30px;
      padding: 10px 0;
      transition: all 0.3s ease;
    }

    .btn-register:hover {
      background: linear-gradient(135deg, #ff8fab, #ff6f91);
      box-shadow: 0 4px 12px rgba(255, 140, 170, 0.5);
    }

    a.text-decoration-none {
      color: #ff8fab;
      font-weight: 500;
    }

    a.text-decoration-none:hover {
      text-decoration: underline;
      color: #ff6f91;
    }

    footer {
      background: #ffccdc;
      color: #fff;
      text-align: center;
      padding: 20px;
      margin-top: 50px;
      border-top: 2px solid #ffaec9;
    }
  </style>
</head>
<body>

  <header>
    <h1>Sweet Bites 🍓</h1>
    <nav>
      <a href="index.php">Beranda</a>
      <a href="users/produk.php">Produk</a>
      <a href="login.php">Login</a>
      <a href="register.php">Daftar</a>
      <a href="users/cart.php"><i class="bi bi-cart4"></i></a>
    </nav>
  </header>

  <div class="register-container">
    <div class="card">
      <h3>Buat Akun Baru 🍰</h3>

      <form method="post">
        <div class="mb-3 text-start">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3 text-start">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3 text-start">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <div class="d-grid">
          <button type="submit" name="register" class="btn-register">Daftar Sekarang 💖</button>
        </div>
      </form>

      <div class="text-center mt-3">
        <small class="text-muted">Sudah punya akun? <a href="login.php" class="text-decoration-none">Login di sini</a></small>
      </div>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Sweet Bites | Dibuat dengan 💖 dan semangat manis.</p>
  </footer>

</body>
</html>

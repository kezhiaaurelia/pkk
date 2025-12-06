<?php
session_start();
include 'config.php';

// Kalau sudah login, langsung redirect
if (isset($_SESSION['id_user'])) {
  if ($_SESSION['role'] === 'admin') {
    header("Location: admin/dashboard2.php");
  } else {
    header("Location: users/index.php");
  }
  exit;
}

$error = "";

if (isset($_POST['login'])) {
  $identifier = trim($_POST['identifier']); // username atau email
  $password   = trim($_POST['password']);

  $query = "SELECT * FROM tb_users WHERE username=? OR email=?";
  $stmt = mysqli_prepare($conn, $query);
  mysqli_stmt_bind_param($stmt, "ss", $identifier, $identifier);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);

    if ($password === $user['password']) { // tanpa hash
      $_SESSION['id_user']  = $user['id'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['role']     = $user['role'];

      if ($user['role'] === 'admin') {
        header("Location: admin/dashboard2.php");
      } else {
        header("Location: users/index.php");
      }
      exit;
    } else {
      $error = "Password salah!";
    }
  } else {
    $error = "Username atau Email tidak ditemukan!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Sweet Bites 🍓</title>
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

    .login-container {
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
      max-width: 400px;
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

    .btn-login {
      background: linear-gradient(135deg, #ffb3c6, #ff8fab);
      border: none;
      color: white;
      font-weight: 600;
      border-radius: 30px;
      padding: 10px 0;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background: linear-gradient(135deg, #ff8fab, #ff6f91);
      box-shadow: 0 4px 12px rgba(255, 140, 170, 0.5);
    }

    footer {
      background: #ffccdc;
      color: #fff;
      text-align: center;
      padding: 20px;
      margin-top: 50px;
      border-top: 2px solid #ffaec9;
    }

    .alert {
      border-radius: 12px;
    }

    a.text-decoration-none {
      color: #ff8fab;
      font-weight: 500;
    }

    a.text-decoration-none:hover {
      text-decoration: underline;
      color: #ff6f91;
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

  <div class="login-container">
    <div class="card">
      <h3>Login ke Akunmu 🍰</h3>

      <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="mb-3 text-start">
          <label class="form-label">Username atau Email</label>
          <input type="text" name="identifier" class="form-control" required>
        </div>

        <div class="mb-3 text-start">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <div class="d-grid">
          <button type="submit" name="login" class="btn-login">Masuk 💕</button>
        </div>
      </form>

      <div class="text-center mt-3">
        <small class="text-muted">Belum punya akun? <a href="register.php" class="text-decoration-none">Daftar di sini</a></small><br>
        <small class="text-muted"><a href="users/forgot_pw.php" class="text-decoration-none">Lupa Password?</a></small>
      </div>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Sweet Bites | Dibuat dengan 💖 dan banyak pink.</p>
  </footer>

</body>
</html>

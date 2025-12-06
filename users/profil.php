<?php
session_start();
include '../config.php';

// cek login
if (!isset($_SESSION['id_user'])) {
  header("Location: ../login.php");
  exit;
}

$user_id = $_SESSION['id_user'];
$query = "SELECT * FROM tb_users WHERE id=?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
  session_destroy();
  header("Location: ../login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Saya 🍓 Sweet Bites</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family:'Fredoka','Poppins',sans-serif;
      background:#fff0f6;
      color:#444;
    }
    header {
      background:#fff;
      padding:15px 40px;
      border-bottom:2px solid #ffd6e7;
      box-shadow:0 2px 8px rgba(255,192,203,0.2);
      display:flex;
      justify-content:space-between;
      align-items:center;
    }
    header h1{font-weight:700;color:#ff8fab;}
    nav a{
      margin-left:20px;
      text-decoration:none;
      color:#444;
      font-weight:500;
      transition:.2s;
    }
    nav a:hover{color:#ff8fab;}
    .card{
      background:#fff;
      border:none;
      border-radius:20px;
      box-shadow:0 6px 20px rgba(255,170,200,0.25);
      padding:40px;
    }
    .btn-pink{
      background:#ffb3c6;
      border:none;
      color:#fff;
      border-radius:25px;
      padding:10px 24px;
      font-weight:600;
      box-shadow:0 4px 12px rgba(255,182,193,0.4);
    }
    .btn-pink:hover{
      background:#ff8fab;
      box-shadow:0 6px 16px rgba(255,140,170,0.5);
    }
    footer{
      background:#ffccdc;
      color:#fff;
      text-align:center;
      padding:20px;
      margin-top:60px;
      border-top:2px solid #ffaec9;
    }
  </style>
</head>
<body>

<header>
  <h1>Sweet Bites 🍓</h1>
  <nav>
    <a href="../index.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <a href="cart.php"><i class="bi bi-cart4"></i></a>
    <a href="profil.php" style="color:#ff8fab;"><i class="bi bi-person-fill"></i> <?=htmlspecialchars($user['username'])?></a>
    <a href="logout-profil.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </nav>
</header>

<div class="container my-5">
  <div class="card text-center">
    <i class="bi bi-person-circle mb-3" style="font-size:100px;color:#ff8fab;"></i>
    <h3 class="fw-bold mb-4">Profil Saya</h3>

    <p><i class="bi bi-person"></i> <strong>Username:</strong> <?=htmlspecialchars($user['username'])?></p>
    <p><i class="bi bi-envelope"></i> <strong>Email:</strong> <?=htmlspecialchars($user['email'])?></p>
    <p><i class="bi bi-geo-alt"></i> <strong>Alamat:</strong> <?=htmlspecialchars($user['alamat'] ?? '-')?></p>
    <p><i class="bi bi-telephone"></i> <strong>No HP:</strong> <?=htmlspecialchars($user['no_hp'] ?? '-')?></p>

    <div class="mt-4 d-flex justify-content-center flex-wrap gap-3">
      <a href="edit-profil.php" class="btn btn-pink"><i class="bi bi-pencil-square"></i> Edit Profil</a>
      <a href="history.php" class="btn btn-pink"><i class="bi bi-clock-history"></i> History Transaksi</a>
      <a href="logout-profil.php" class="btn btn-secondary" onclick="return confirm('Yakin ingin logout?');"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </div>
</div>

<footer>
  <p>&copy; 2025 Sweet Bites | Dibuat dengan 💖 dan banyak pink.</p>
</footer>

</body>
</html>

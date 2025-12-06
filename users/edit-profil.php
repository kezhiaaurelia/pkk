<?php
session_start();
include '../config.php';

// Cek login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id_user'];

// Ambil data user
$query = "SELECT * FROM tb_users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    // Update data ke database (tanpa email)
    $update = "UPDATE tb_users SET username=?, alamat=?, no_hp=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $update);
    mysqli_stmt_bind_param($stmt, "sssi", $username, $alamat, $no_hp, $id);
    mysqli_stmt_execute($stmt);

    $_SESSION['username'] = $username;

    header("Location: profil.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profil | Sweet Bites</title>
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

    .btn-primary {
      background-color: #a4133c;
      border: none;
    }
    .btn-primary:hover {
      background-color: #ffaec9;
    }
    .btn-secondary {
      background-color: #f8d7da;
      border: none;
      color: #a4133c;
    }
    .btn-secondary:hover {
      background-color: #f4a6b0;
      color: white;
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

<!-- Edit Profil -->
<div class="container mt-5">
  <div class="card shadow-lg p-4 rounded-4">
    <h3 class="text-center mb-4 text-danger fw-bold">Edit Profil</h3>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email (tidak bisa diubah)</label>
        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly>
      </div>
      <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control"><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($user['no_hp'] ?? '') ?>">
      </div>
      <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
      <a href="profil.php" class="btn btn-secondary w-100 mt-2">Batal</a>
    </form>
  </div>
</div>

<footer>
  <p>&copy; 2025 Sweet Bites. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include '../config.php';
session_start();

$id_produk = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = mysqli_query($conn, "SELECT * FROM tb_produk WHERE id = $id_produk");
$produk = mysqli_fetch_assoc($query);

// klo produk ga ditemukan
if (!$produk) {
  echo "<div class='container mt-5 text-center'><h3>Produk tidak ditemukan</h3></div>";
  exit;
}

$tambah_sukses = false;

// tombol tambah keranjang diklik
if (isset($_POST['tambah_keranjang'])) {
  $id = $_POST['id'];
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $foto = $_POST['foto'];
  $jumlah = $_POST['jumlah'];

  if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
  }

  $_SESSION['cart'][] = [
    'id' => $id,
    'nama' => $nama,
    'harga' => $harga,
    'foto' => $foto,
    'jumlah' => $jumlah
  ];

  $tambah_sukses = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($produk['nama']); ?> - Sweet Bites</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      font-family: 'Fredoka', 'Poppins', sans-serif;
      background: #fff0f6;
      color: #444;
      min-height: 100vh;
      overflow-y: auto;
    }

    header {
      background: #fff;
      padding: 15px 40px;
      border-bottom: 2px solid #ffd6e7;
      box-shadow: 0 2px 8px rgba(255,192,203,0.2);
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    header h1 {
      font-weight: 700;
      color: #ff8fab;
      margin: 0;
    }

    nav a {
      margin-left: 20px;
      text-decoration: none;
      color: #444;
      font-weight: 500;
      transition: 0.2s;
    }

    nav a:hover {
      color: #ff8fab;
    }

    .product-detail {
      padding: 60px 20px;
    }

    .product-detail img {
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(255, 170, 200, 0.25);
      width: 100%;
      max-width: 300px;
      height: auto;
      object-fit: cover;
    }

    .product-detail h2 {
      font-weight: 700;
      color: #ff8fab;
    }

    .price {
      font-size: 22px;
      color: #ff8fab;
      font-weight: 600;
      margin: 15px 0;
    }

    .btn-pink {
      background: #ffb3c6;
      border: none;
      color: #fff;
      border-radius: 25px;
      padding: 10px 24px;
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(255,182,193,0.4);
      transition: 0.3s;
    }

    .btn-pink:hover {
      background: #ff8fab;
      box-shadow: 0 6px 16px rgba(255,140,170,0.5);
    }

    .btn-outline-dark:hover {
      background: #ff8fab;
      border-color: #ff8fab;
      color: #fff;
    }

    footer {
      background: #ffccdc;
      color: #fff;
      text-align: center;
      padding: 20px;
      margin-top: 60px;
      border-top: 2px solid #ffaec9;
    }

    @media (max-width: 768px) {
      .product-detail {
        padding: 40px 15px;
      }

      .product-detail img {
        max-width: 250px;
        margin-bottom: 20px;
      }

      header {
        flex-direction: column;
        text-align: center;
      }

      nav a {
        margin: 8px;
      }
    }
  </style>
</head>
<body>

<header>
  <h1>Sweet Bites 🍓</h1>
  <nav>
    <a href="index.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <a href="cart.php"><i class="bi bi-cart4"></i></a>
    <a href="profil.php" style="color:#ff8fab;"><i class="bi bi-person-fill"></i></a>
    <a href="logout-profil.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </nav>
</header>

<!-- Detail Produk -->
<div class="container product-detail">
  <div class="row align-items-center justify-content-center g-5">
    <!-- Foto Produk -->
    <div class="col-md-5 text-center">
      <img src="../img/<?= htmlspecialchars($produk['foto']); ?>" 
           alt="<?= htmlspecialchars($produk['nama']); ?>" 
           class="img-fluid">
    </div>

    <!-- Info Produk -->
    <div class="col-md-6">
      <h2><?= htmlspecialchars($produk['nama']); ?></h2>
      <div class="price">Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></div>
      <p><?= nl2br(htmlspecialchars($produk['deskripsi'])); ?></p>

      <?php if ($produk['stok'] > 0): ?>
        <p class="text-success">Stok tersedia: <?= $produk['stok']; ?></p>
      <?php else: ?>
        <p class="text-danger fw-bold">Produk Sold Out</p>
      <?php endif; ?>

      <!-- Form tambah ke keranjang -->
      <?php if ($produk['stok'] > 0): ?>
      <form method="POST" class="mt-4">
        <input type="hidden" name="id" value="<?= $produk['id']; ?>">
        <input type="hidden" name="nama" value="<?= htmlspecialchars($produk['nama']); ?>">
        <input type="hidden" name="harga" value="<?= $produk['harga']; ?>">
        <input type="hidden" name="foto" value="<?= htmlspecialchars($produk['foto']); ?>">

        <div class="d-flex align-items-center mb-3">
          <label for="jumlah" class="form-label me-3 mb-0">Jumlah:</label>
          <input type="number" name="jumlah" id="jumlah" value="1" min="1" 
                 class="form-control text-center" style="width: 80px;">
        </div>

        <button type="submit" name="tambah_keranjang" class="btn btn-pink">
          <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
        </button>
      </form>
      <?php endif; ?>

      <?php if ($tambah_sukses): ?>
        <script>
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Produk berhasil ditambahkan ke keranjang',
            showConfirmButton: false,
            timer: 1500
          });
        </script>
        <div class="mt-3">
          <a href="cart.php" class="btn btn-outline-dark">Lihat Keranjang</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<footer>
  &copy; 2025 Sweet Bites. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

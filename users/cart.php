<?php
session_start();

// === Tambah produk ke keranjang ===
if (isset($_POST['add'])) {
  $id_produk = $_GET['id'];

  if (isset($_SESSION['cart'][$id_produk])) {
    $_SESSION['cart'][$id_produk]['jumlah'] += $_POST['jumlah'];
  } else {
    $_SESSION['cart'][$id_produk] = [
      'id'     => $id_produk,
      'nama'   => $_POST['hidden_nama'],
      'harga'  => $_POST['hidden_harga'],
      'foto'   => $_POST['hidden_foto'],
      'jumlah' => $_POST['jumlah']
    ];
  }
  echo "<script>window.location='cart.php'</script>";
}

// === Hapus produk dari keranjang ===
if (isset($_GET['hapus'])) {
  $hapus_id = $_GET['hapus'];
  foreach ($_SESSION['cart'] as $key => $item) {
    if ($item['id'] == $hapus_id) {
      unset($_SESSION['cart'][$key]);
      break;
    }
  }
  echo "<script>window.location='cart.php'</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Keranjang Belanja | Sweet Bites</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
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

<header>
  <h1>Sweet Bites 🍓</h1>
  <nav>
    <a href="../index.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <a href="cart.php"><i class="bi bi-cart4"></i></a>
    <a href="profil.php" style="color:#ff8fab;"><i class="bi bi-person-fill"></i></a>
    <a href="logout-profil.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </nav>
</header>

<!-- Konten -->
<div class="container my-5">
  <div class="card shadow-lg p-4 rounded-4">
    <h3 class="text-center mb-4"><i class="bi bi-basket"></i> Keranjang Belanja</h3>

    <?php if (!empty($_SESSION['cart'])): ?>
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center bg-white">
          <thead class="table-danger">
            <tr>
              <th>Gambar</th>
              <th>Nama Produk</th>
              <th>Harga</th>
              <th>Jumlah</th>
              <th>Total</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $total = 0;
            foreach ($_SESSION['cart'] as $item):
              $subtotal = $item['harga'] * $item['jumlah'];
              $total += $subtotal;
            ?>
              <tr>
                <td><img src="../img/<?= htmlspecialchars($item['foto']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>" class="rounded" width="80" height="80" style="object-fit:cover;"></td>
                <td><?= htmlspecialchars($item['nama']) ?></td>
                <td><?= 'Rp' . number_format($item['harga'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($item['jumlah']) ?></td>
                <td><?= 'Rp' . number_format($subtotal, 0, ',', '.') ?></td>
                <td>
                  <a href="cart.php?hapus=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
            <tr>
              <td colspan="4" class="text-end fw-bold">Grand Total</td>
              <td colspan="2" class="fw-bold text-danger"><?= 'Rp' . number_format($total, 0, ',', '.') ?></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="text-end mt-3">
        <form action="checkout.php" method="POST">
          <button type="submit" name="checkout" class="btn btn-danger px-4">
            <i class="bi bi-credit-card"></i> Checkout
          </button>
        </form>
      </div>

    <?php else: ?>
      <div class="alert alert-warning text-center">
        <i class="bi bi-info-circle"></i> Belum ada produk di keranjang.
      </div>
      <div class="text-center">
        <a href="produk.php" class="btn btn-danger"><i class="bi bi-cart-plus"></i> Belanja Sekarang</a>
      </div>
    <?php endif; ?>
  </div>
</div>

</body>
</html>

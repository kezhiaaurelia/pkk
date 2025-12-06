<?php
session_start();
include '../config.php';
$isLoggedIn = isset($_SESSION['id_user']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produk Kami | Sweet Bites 🍓</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins',
      sans-serif; 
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

    .produk-section {
      padding: 80px 20px; 
      text-align: center;
    }
    .produk-section h2 {
      color: #ff8fab; 
      font-weight: 700; 
      margin-bottom: 20px;
    }
    .produk-section p {
      color: #666; 
      margin-bottom: 60px;
    }
    .produk-card {
      background: #fff; 
      border-radius: 20px; 
      box-shadow: 0 8px 20px rgba(255, 170, 200, 0.25); 
      transition: all 0.3s ease; 
      padding: 20px; text-align: center;
    }
    .produk-card:hover {
      transform: translateY(-8px); 
      box-shadow: 0 12px 25px rgba(255, 140, 170, 0.3);
    }
    .produk-card img {
      width: 180px; 
      height: auto; 
      border-radius: 15px; 
      margin-bottom: 15px; 
      transition: transform 0.3s ease;
    }
    .produk-card:hover img {
      transform: scale(1.05);
    }
    .produk-card h5 {
      color: #ff8fab; 
      font-weight: 600;
    }
    .produk-card p {
      color: #666; 
      font-size: 14px;
    }
    .btn-pink {
      background: #ffb3c6; 
      color: white; 
      border: none; 
      border-radius: 25px; 
      padding: 10px 20px; 
      font-weight: 500; 
      transition: all 0.2s ease; 
      margin: 5px;
    }
    .btn-pink:hover {
      background: #ff8fab; 
      box-shadow: 0 6px 15px rgba(255, 140, 170, 0.4);
    }
    footer {
      background: #ffccdc; 
      color: #fff; 
      text-align: center; 
      padding: 20px; 
      margin-top: 80px; 
      border-top: 2px solid #ffaec9;
    }
    footer p {
      margin: 0;
    }
  </style>
</head>
<body>

<header>
  <h1>Sweet Bites 🍓</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="produk.php" class="active">Produk</a>
    <a href="cart.php"><i class="bi bi-cart4"></i></a>

    <?php if ($isLoggedIn): ?>
      <a href="profil.php"><i class="bi bi-person-fill"></i></a>
    <?php else: ?>
      <a href="../login.php"><i class="bi bi-person-fill"></i></a>
    <?php endif; ?>
  </nav>
</header>

<section class="produk-section">
  <h2>🍪 Produk Kami 🍫</h2>
  <p>Manis, lembut, dan penuh cinta di setiap gigitan~ 💖</p>

  <div class="container">
    <div class="row justify-content-center g-4">

      <?php
      $result = mysqli_query($conn, "SELECT * FROM tb_produk ORDER BY id DESC");
      if (mysqli_num_rows($result) > 0):
        while ($row = mysqli_fetch_assoc($result)):
      ?>
      <div class="col-md-4">
        <div class="produk-card">
          <img src="../img/<?= htmlspecialchars($row['foto']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>">
          <h5><?= htmlspecialchars($row['nama']) ?></h5>
          <p><?= htmlspecialchars($row['deskripsi']) ?></p>
          <div>
            <a href="detail_produk.php?id=<?= $row['id'] ?>" class="btn btn-pink">Detail</a>
          </div>
        </div>
      </div>
      <?php
        endwhile;
      else:
        echo "<p>Tidak ada produk tersedia saat ini.</p>";
      endif;
      ?>

    </div>
  </div>
</section>

<footer>
  <p>&copy; 2025 Sweet Bites | Dibuat dengan 💕 dan rasa manis yang nyata.</p>
</footer>

</body>
</html>

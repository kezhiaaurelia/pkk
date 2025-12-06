<?php
session_start();
include "../config.php";

// Cek login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// Ambil data transaksi user
$query = "
SELECT t.id_transaksi, t.tanggal, t.total_harga,
       GROUP_CONCAT(p.nama SEPARATOR ', ') AS produk
FROM tb_transaksi t
JOIN tb_detail d ON t.id_transaksi = d.id_transaksi
JOIN tb_produk p ON d.id_produk = p.id
WHERE t.id_user = ?
GROUP BY t.id_transaksi
ORDER BY t.tanggal DESC
";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// fungsi format rupiah
function rupiah($angka) {
    return 'Rp' . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi | Sweet Bites</title>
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
    <a href="index.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <a href="cart.php"><i class="bi bi-cart4"></i></a>
    <a href="profil.php" style="color:#ff8fab;"><i class="bi bi-person-fill"></i></a>
    <a href="logout-profil.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </nav>
</header>

<!-- Konten -->
<div class="container my-5">
    <div class="card shadow-lg p-4 rounded-4">
        <h3 class="text-center mb-4 text-dark"><i class="bi bi-clock-history"></i> Riwayat Transaksi</h3>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-danger">
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Total Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>#<?= htmlspecialchars($row['id_transaksi']) ?></td>
                                <td><?= date('d M Y, H:i', strtotime($row['tanggal'])) ?></td>
                                <td><?= htmlspecialchars($row['produk']) ?></td>
                                <td><?= rupiah($row['total_harga']) ?></td>
                                <td>
                                    <a href="invoice.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-file-earmark-text"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Belum ada transaksi.
            </div>
            <div class="text-center">
                <a href="produk.php" class="btn btn-danger"><i class="bi bi-cart-plus"></i> Belanja Sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

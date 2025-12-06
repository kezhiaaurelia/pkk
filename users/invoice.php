<?php
session_start();
include "../config.php";

if (!isset($_GET['id'])) {
    die("ID transaksi tidak diberikan.");
}

$id_transaksi = (int)$_GET['id'];

$q = mysqli_query($conn, "
    SELECT * FROM tb_transaksi WHERE id_transaksi = '$id_transaksi'
");
$transaksi = mysqli_fetch_assoc($q);

if (!$transaksi) {
    die("Transaksi tidak ditemukan.");
}

$detail = mysqli_query($conn, "
    SELECT p.nama, p.harga, p.foto, d.jumlah 
    FROM tb_detail d
    JOIN tb_produk p ON d.id_produk = p.id
    WHERE d.id_transaksi = '$id_transaksi'
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Invoice #<?= $transaksi['id_transaksi'] ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Segoe UI", sans-serif;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .invoice-header {
      text-align: center;
      margin-bottom: 20px;
    }
    .invoice-header h2 {
      color: #d62828;
      font-weight: bold;
    }
    .product-img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .table th {
      background-color: #d62828;
      color: white;
      text-align: center;
    }
    .table td {
      vertical-align: middle;
    }
    .btn-back {
      background-color: #d62828;
      color: white;
    }
    .btn-back:hover {
      background-color: #b71c1c;
      color: #fff;
    }
  </style>
</head>

<body>
<div class="container my-5">
  <div class="card p-4">
    <div class="invoice-header">
      <h2>Invoice #<?= $transaksi['id_transaksi'] ?></h2>
      <p><strong>Tanggal:</strong> <?= date("d M Y, H:i", strtotime($transaksi['tanggal'])) ?></p>
    </div>

    <div class="row mb-4">
      <div class="col-md-6">
        <h5>Data Pemesan</h5>
        <p><strong>Nama:</strong> <?= htmlspecialchars($transaksi['nama']) ?><br>
           <strong>Email:</strong> <?= htmlspecialchars($transaksi['email']) ?><br>
           <strong>No HP:</strong> <?= htmlspecialchars($transaksi['nohp']) ?><br>
           <strong>Alamat:</strong> <?= htmlspecialchars($transaksi['alamat']) ?><br>
           <strong>Metode Pembayaran:</strong> <?= htmlspecialchars($transaksi['metode']) ?></p>
      </div>
    </div>

    <table class="table table-bordered text-center align-middle">
      <thead>
        <tr>
          <th>Gambar</th>
          <th>Produk</th>
          <th>Harga</th>
          <th>Jumlah</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $total = 0;
        while ($row = mysqli_fetch_assoc($detail)):
            $subtotal = $row['harga'] * $row['jumlah'];
            $total += $subtotal;
        ?>
        <tr>
          <td>
            <?php if (!empty($row['foto']) && file_exists("../img/" . $row['foto'])): ?>
              <img src="../img/<?= htmlspecialchars($row['foto']); ?>" class="product-img">
            <?php else: ?>
              <img src="../assets/noimage.png" class="product-img" alt="No Image">
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($row['nama']) ?></td>
          <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
          <td><?= $row['jumlah'] ?></td>
          <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="4" class="text-end"><strong>Total</strong></td>
          <td><strong>Rp<?= number_format($total, 0, ',', '.') ?></strong></td>
        </tr>
      </tfoot>
    </table>

    <div class="text-center mt-4">
      <a href="history.php" class="btn btn-back">
        <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
      </a>
    </div>
  </div>
</div>
</body>
</html>

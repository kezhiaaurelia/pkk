<?php
session_start();
include "../config.php";

// Cek login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];

if (isset($_POST['proses_checkout'])) {
    if (!empty($cart)) {
        $id_user = $_SESSION['id_user'];
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
        $nohp = mysqli_real_escape_string($conn, $_POST['nohp']);
        $metode = mysqli_real_escape_string($conn, $_POST['metode']);
        $tanggal = date("Y-m-d H:i:s");

        $total_harga = 0;
        foreach ($cart as $item) {
            $total_harga += $item['harga'] * $item['jumlah'];
        }

        // Simpan transaksi
        $query_transaksi = "
            INSERT INTO tb_transaksi (id_user, nama, email, alamat, nohp, metode, total_harga, tanggal)
            VALUES ('$id_user', '$nama', '$email', '$alamat', '$nohp', '$metode', '$total_harga', '$tanggal')
        ";
        mysqli_query($conn, $query_transaksi) or die("Gagal simpan transaksi: " . mysqli_error($conn));

        $id_transaksi = mysqli_insert_id($conn);

        // Simpan detail produk
        foreach ($cart as $item) {
            $id_produk = $item['id_produk'] ?? $item['id'];
            $jumlah = $item['jumlah'] ?? 1;

            mysqli_query($conn, "
                INSERT INTO tb_detail (id_transaksi, id_produk, jumlah)
                VALUES ('$id_transaksi', '$id_produk', '$jumlah')
            ") or die("Gagal simpan detail: " . mysqli_error($conn));
        }

        unset($_SESSION['cart']);
        header("Location: invoice.php?id=$id_transaksi");
        exit();
    } else {
        echo "<script>alert('Keranjang masih kosong!'); window.location='cart.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
  <h2>Checkout</h2>

  <?php if (!empty($cart)): ?>
    <form method="post">
      <table class="table table-bordered text-center">
        <thead class="table-light">
          <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
        </thead>
        <tbody>
          <?php
          $total = 0;
          foreach ($cart as $item):
            $subtotal = $item['harga'] * $item['jumlah'];
            $total += $subtotal;
          ?>
            <tr>
              <td><?= htmlspecialchars($item['nama']); ?></td>
              <td>Rp<?= number_format($item['harga'], 0, ',', '.'); ?></td>
              <td><?= $item['jumlah']; ?></td>
              <td>Rp<?= number_format($subtotal, 0, ',', '.'); ?></td>
            </tr>
          <?php endforeach; ?>
          <tr>
            <td colspan="3" class="text-end"><strong>Total</strong></td>
            <td><strong>Rp<?= number_format($total, 0, ',', '.'); ?></strong></td>
          </tr>
        </tbody>
      </table>

      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="3" required></textarea>
      </div>
      <div class="mb-3">
        <label>No. HP</label>
        <input type="text" name="nohp" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Metode Pembayaran</label>
        <select name="metode" class="form-select" required>
          <option value="">-- Pilih --</option>
          <option value="Transfer Bank">Transfer Bank</option>
          <option value="COD">COD</option>
          <option value="E-Wallet">E-Wallet</option>
        </select>
      </div>

      <div class="text-end">
        <button type="submit" name="proses_checkout" class="btn btn-success">Proses Pesanan</button>
      </div>
    </form>
  <?php else: ?>
    <div class="alert alert-warning text-center">Keranjang kosong.</div>
  <?php endif; ?>
</div>
</body>
</html>

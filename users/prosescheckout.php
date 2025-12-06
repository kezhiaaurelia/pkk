<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();
include "config.php"; // pastikan ini file koneksi kamu

// Pastikan user login
if (!isset($_SESSION['id_pelanggan'])) {
    header("Location: login.php");
    exit();
}

// Default variabel
$nama = $alamat = $metode = "";
$total = 0;
$id_transaksi = null;

// Jalankan hanya jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $metode = $_POST['metode'];

    // Ambil isi keranjang
    $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
    if (empty($cart)) {
        echo "<script>alert('Keranjang kosong, tidak bisa checkout!'); window.location='cart.php';</script>";
        exit();
    }

    // Hitung total harga
    foreach ($cart as $item) {
        $total += $item['harga'] * $item['jumlah'];
    }

    $id_pelanggan = $_SESSION['id_pelanggan'];
    $tanggal = date("Y-m-d");

    // Gunakan koneksi dari $koneksi (ganti jika nama berbeda)
   $stmt = $conn->prepare("INSERT INTO tb_transaksi (id_pelanggan, tanggal, total_harga) VALUES (?, ?, ?)");
if (!$stmt) {
    die("Prepare failed: " . $koneksi->error);
}
$stmt->bind_param("isd", $id_pelanggan, $tanggal, $total);
if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}


        // Simpan detail transaksi
        foreach ($cart as $id_produk => $item) {
            $jumlah = $item['jumlah'];
            $stmtDetail = $koneksi->prepare("INSERT INTO tb_detail (id_transaksi, id_produk, jumlah) VALUES (?, ?, ?)");
            if ($stmtDetail) {
                $stmtDetail->bind_param("iii", $id_transaksi, $id_produk, $jumlah);
                $stmtDetail->execute();
            }
        }

        // Kosongkan keranjang
        unset($_SESSION['cart']);
    } else {
        echo "Gagal simpan transaksi: " . $stmt->error;
    }

?>

<?php
session_start();
include "config.php";

// cek apakah user sudah login (opsional)
$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = $_POST['identifier'];

    // simpan ke tabel reset_request
    if ($id_user) {
        // jika user login, simpan id_user
        $stmt = $conn->prepare("INSERT INTO reset_request (id_user, identifier, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $id_user, $identifier);
    } else {
        // jika belum login, id_user dikosongkan
        $stmt = $conn->prepare("INSERT INTO reset_request (identifier, created_at) VALUES (?, NOW())");
        $stmt->bind_param("s", $identifier);
    }

    $stmt->execute();
    $stmt->close();

    $_SESSION['msg'] = "Permintaan reset sudah dikirim. Silakan hubungi admin.";
    header("Location: forgot_pw.php");
    exit;
}
?>

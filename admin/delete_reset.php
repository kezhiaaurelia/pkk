<?php
include "../config.php";

if (!isset($_GET['id'])) {
    header("Location: reset_request.php");
    exit;
}

$id = $_GET['id'];

// Hapus data dari tabel reset_request
$stmt = $conn->prepare("DELETE FROM reset_request WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: reset_request.php");
exit;
?>

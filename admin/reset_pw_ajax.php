<?php
session_start();
include "../config.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['id_user'])) {
        echo json_encode(["success" => false, "message" => "User ID tidak ditemukan."]);
        exit;
    }

    $id_user = intval($_POST['id_user']);

    // Generate password baru random (8 karakter)
    $new_password = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 8);

    // Update password user (tanpa hash, sesuai permintaanmu)
    $query = "UPDATE users SET password=? WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $new_password, $id_user);

    if ($stmt->execute()) {
        // ✅ update request terbaru jadi done
        $conn->query("UPDATE reset_request SET status='done' WHERE id_user=$id_user ORDER BY created_at DESC LIMIT 1");

        echo json_encode([
            "success" => true,
            "new_password" => $new_password
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Gagal mereset password."
        ]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request."]);
}
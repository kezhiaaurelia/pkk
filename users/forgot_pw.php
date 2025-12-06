<?php
include "config.php"; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $id_user = $user['id'];
        $password_now = $user['password'];

        // cek apakah ada request reset terbaru
        $stmt2 = $conn->prepare("SELECT id, status FROM reset_request WHERE id_user=? ORDER BY created_at DESC LIMIT 1");
        $stmt2->bind_param("i", $id_user);
        $stmt2->execute();
        $result2 = $stmt2->get_result();

        if ($result2->num_rows > 0) {
            $req = $result2->fetch_assoc();

            if ($req['status'] === 'done') {
                // ✅ tampilkan password baru (setelah admin reset)
                $message = "<div class='alert alert-success'>
                              Password baru Anda: <b>".htmlspecialchars($password_now)."</b>
                            </div>";
            } else {
                // ⏳ masih pending
                $message = "<div class='alert alert-info'>
                              Permintaan reset sedang diproses admin. Silakan cek lagi nanti.
                            </div>";
            }
        } else {
            // 🚀 buat request baru (status pending)
            $stmt3 = $conn->prepare("INSERT INTO reset_request (id_user, identifier, created_at, status) VALUES (?, ?, NOW(), 'pending')");
            $stmt3->bind_param("is", $id_user, $email);

            if ($stmt3->execute()) {
                $message = "<div class='alert alert-info'>
                              Permintaan reset password berhasil dikirim. Silakan cek halaman ini lagi nanti setelah admin mereset.
                            </div>";
            } else {
                $message = "<div class='alert alert-danger'>Gagal menyimpan permintaan reset.</div>";
            }
        }
    } else {
        $message = "<div class='alert alert-warning'>Email tidak ditemukan.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Lupa Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 500px;">
  <div class="card shadow p-4">
    <h2 class="mb-3">🔐 Lupa Password</h2>
    <?= $message ?>
    <form method="POST">
      <div class="mb-3">
        <label for="email" class="form-label">Masukkan Email:</label>
        <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Kirim Permintaan Reset</button>
    </form>
  </div>
</div>
</body>
</html>
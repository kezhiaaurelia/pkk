<?php
session_start();
include "../config.php";

if (!isset($_SESSION['id_user'])) {
  header("Location: ../login.php");
  exit;
}

// Ambil semua data reset request + username
$result = $conn->query("
    SELECT r.id, r.id_user, r.identifier, r.created_at, r.status, u.username
    FROM reset_request r
    JOIN users u ON r.id_user = u.id
    ORDER BY r.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Permintaan Reset Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
  <div class="container my-5">
    <div class="card p-4 shadow-sm">
      <div class="d-flex align-items-center mb-4 gap-3">
        <a href="dashboard_admin.php" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left"></i>
        </a>
        <h2 class="mb-0">🔑 Reset Password Requests</h2>
      </div>
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center shadow-sm">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>User ID</th>
              <th>Username</th>
              <th>Email</th>
              <th>Requested At</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            if ($result->num_rows > 0):
              while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $row['id_user'] ?></td>
                  <td><?= htmlspecialchars($row['username']) ?></td>
                  <td><?= htmlspecialchars($row['identifier']) ?></td>
                  <td><?= $row['created_at'] ?></td>
                  <td>
                    <?php if ($row['status'] === 'done'): ?>
                      <span class="badge bg-success">Selesai</span>
                    <?php else: ?>
                      <span class="badge bg-warning text-dark">Pending</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($row['status'] === 'pending'): ?>
                      <button
                        class="btn btn-warning btn-sm"
                        onclick="resetPassword(<?= $row['id_user']; ?>, '<?= $row['username']; ?>')">
                        <i class="bi bi-key-fill"></i> Reset
                      </button>
                    <?php endif; ?>
                    <button
                      class="btn btn-danger btn-sm"
                      onclick="hapusRequest(<?= $row['id']; ?>)">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </td>
                </tr>
              <?php endwhile;
            else: ?>
              <tr>
                <td colspan="7" class="text-center">Tidak ada permintaan reset.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script>
    function resetPassword(userId, username) {
      Swal.fire({
        title: "Yakin?",
        text: "Password untuk user " + username + " akan direset otomatis",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, Reset",
        cancelButtonText: "Batal"
      }).then((result) => {
        if (result.isConfirmed) {
          fetch("reset_pw_ajax.php", {
              method: "POST",
              headers: {
                "Content-Type": "application/x-www-form-urlencoded"
              },
              body: "id_user=" + userId
            })
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                Swal.fire({
                  icon: "success",
                  title: "Password " + username + " berhasil direset!",
                  text: "User akan melihat password barunya di halaman Forgot Password."
                }).then(() => location.reload());
              } else {
                Swal.fire("Error", data.message, "error");
              }
            });
        }
      });
    }

    function hapusRequest(id) {
      Swal.fire({
        title: "Hapus Request?",
        text: "Permintaan reset ini akan dihapus permanen.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, Hapus",
        cancelButtonText: "Batal"
      }).then((result) => {
        if (result.isConfirmed) {
          fetch("reset_request_delete.php", {
              method: "POST",
              headers: {
                "Content-Type": "application/x-www-form-urlencoded"
              },
              body: "id=" + id
            })
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                Swal.fire("Berhasil", "Request berhasil dihapus.", "success").then(() => location.reload());
              } else {
                Swal.fire("Error", data.message, "error");
              }
            });
        }
      });
    }
  </script>
</body>

</html>
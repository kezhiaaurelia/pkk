<?php
include '../config.php';
session_start();

$editMode = false;
$editData = [
  'id' => '',
  'nama' => '',
  'harga' => '',
  'stok' => '',
  'deskripsi' => '',
  'foto' => ''
];

// --- Fungsi Upload Foto ---
function uploadFoto($file) {
  $namaFile = basename($file['name']);
  $tmpName = $file['tmp_name'];
  $targetDir = "../img/";

  move_uploaded_file($tmpName, $targetDir . $namaFile);
  return $namaFile;
}


// --- Tambah / Update Produk ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $aksi = $_POST['aksi'];
  $id = $_POST['id'] ?? '';
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $harga = mysqli_real_escape_string($conn, $_POST['harga']);
  $stok = mysqli_real_escape_string($conn, $_POST['stok']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

  if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $aksi = $_POST['aksi'];
  $id = $_POST['id'] ?? '';
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $harga = mysqli_real_escape_string($conn, $_POST['harga']);
  $stok = mysqli_real_escape_string($conn, $_POST['stok']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

  if ($aksi == 'tambah') {
    $foto = '';
    if (!empty($_FILES['foto']['name'])) {
      $foto = uploadFoto($_FILES['foto']);
    }

    $query = "INSERT INTO tb_produk (nama, harga, stok, foto, deskripsi)
              VALUES ('$nama', '$harga', '$stok', '$foto', '$deskripsi')";
    $result = mysqli_query($conn, $query);

    if (!$result) {
      die("Query gagal: " . mysqli_error($conn));
    }

    $_SESSION['pesan_sukses'] = "Produk berhasil ditambahkan!";
  }
}


  if ($aksi == 'update') {
    $fotoQuery = '';
    if (!empty($_FILES['foto']['name'])) {
      $fotoBaru = uploadFoto($_FILES['foto']);
      $fotoQuery = ", foto='$fotoBaru'";
    }

    $query = "UPDATE tb_produk SET nama='$nama', harga='$harga', stok='$stok', deskripsi='$deskripsi' $fotoQuery WHERE id=$id";
    mysqli_query($conn, $query);
    $_SESSION['pesan_sukses'] = "Produk berhasil diperbarui!";
  }

  header("Location: add_product.php");
  exit();
}

// --- Edit Produk ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'edit' && isset($_GET['id'])) {
  $editMode = true;
  $id = $_GET['id'];
  $result = mysqli_query($conn, "SELECT * FROM tb_produk WHERE id=$id");
  $editData = mysqli_fetch_assoc($result);
}

// --- Hapus Produk ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
  $id = $_GET['id'];
  mysqli_query($conn, "DELETE FROM tb_produk WHERE id=$id");
  $_SESSION['pesan_sukses'] = "Produk berhasil dihapus!";
  header("Location: add_product.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Produk - Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fff;
      color: #333;
    }

    header.navbar {
      background: #fff !important;
      border-bottom: 1px solid #eee;
    }

    header.navbar .navbar-brand {
      color: #d62828 !important;
      font-weight: bold;
    }

    .sidebar {
      background: #fff;
      border-right: 1px solid #eee;
      min-height: 100vh;
      padding-top: 20px;
    }

    .sidebar .nav-link {
      color: #333;
      font-weight: 500;
      margin: 5px 0;
    }

    .sidebar .nav-link.active {
      background-color: #f8d7da;
      color: #d62828;
      border-radius: 6px;
      font-weight: 600;
    }

    .table thead {
      background: #d62828;
      color: white;
    }

    .btn-primary {
      background-color: #d62828;
      border: none;
    }

    .btn-primary:hover {
      background-color: #b71c1c;
    }

    .btn-warning {
      background-color: #f77f00;
      border: none;
    }

    .btn-warning:hover {
      background-color: #d36400;
    }

    .btn-danger {
      background-color: #d62828;
      border: none;
    }

    .btn-danger:hover {
      background-color: #b71c1c;
    }
  </style>
</head>

<body>

  <header class="navbar navbar-light sticky-top flex-md-nowrap p-2">
    <a class="navbar-brand px-3" href="#">Admin Dashboard</a>
  </header>

  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar (TIDAK DIUBAH) -->
      <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
        <div class="position-sticky">
          <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link active" href="dashboard2.php"><i class="bi bi-house"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="orders.php"><i class="bi bi-box-seam"></i> Orders</a></li>
            <li class="nav-item"><a class="nav-link" href="add_product.php"><i class="bi bi-plus-square"></i> Add Product</a></li>
            <li class="nav-item"><a class="nav-link" href="customers.php"><i class="bi bi-people"></i> Customers</a></li>
            <li class="nav-item"><a class="nav-link" href="reports.php"><i class="bi bi-graph-up"></i> Reports</a></li>
            <li class="nav-item"><a class="nav-link" href="reset_request.php"><i class="bi bi-key"></i> Reset Request</a></li>
            <li class="nav-item">
              <a class="nav-link text-danger" href="logout_admin.php" id="logoutLink">
                <i class="bi bi-box-arrow-right"></i> Logout
              </a>
            </li>
          </ul>
        </div>
      </nav>

      <!-- MAIN CONTENT -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
        <h2><?= $editMode ? "Edit Produk" : "Tambah Produk" ?></h2>
        <form action="add_product.php" method="POST" enctype="multipart/form-data" class="mb-4">
          <input type="hidden" name="aksi" value="<?= $editMode ? 'update' : 'tambah' ?>">
          <input type="hidden" name="id" value="<?= $editData['id'] ?>">

          <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-control" name="nama" required value="<?= $editData['nama'] ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" class="form-control" name="harga" required value="<?= $editData['harga'] ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" class="form-control" name="stok" required value="<?= $editData['stok'] ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Foto</label>
            <input type="file" name="foto" class="form-control">
            <?php if (!empty($editData['foto'])): ?>
              <img src="../img/<?= $editData['foto'] ?>" width="120" class="mt-2 rounded">
            <?php endif; ?>
          </div>
          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea class="form-control" name="deskripsi" rows="3"><?= $editData['deskripsi'] ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary"><?= $editMode ? 'Update' : 'Tambah' ?></button>
          <?php if ($editMode): ?>
            <a href="add_product.php" class="btn btn-secondary">Batal</a>
          <?php endif; ?>
        </form>

        <h3>Daftar Produk</h3>
        <div class="table-responsive">
          <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Foto</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $result = mysqli_query($conn, "SELECT * FROM tb_produk ORDER BY id DESC");
              $no = 1;
              while ($data = mysqli_fetch_assoc($result)) {
              ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $data['nama'] ?></td>
                  <td>Rp <?= number_format($data['harga'], 0, ',', '.') ?></td>
                  <td><?= $data['stok'] ?></td>
                  <td><img src="../img/<?= $data['foto'] ?>" width="60"></td>
                  <td><?= $data['deskripsi'] ?></td>
                  <td>
                    <a href="add_product.php?aksi=edit&id=<?= $data['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <button class="btn btn-sm btn-danger" onclick="hapusProduk(<?= $data['id'] ?>)">Hapus</button>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </div>

  <script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function hapusProduk(id) {
      Swal.fire({
        title: 'Yakin hapus produk ini?',
        text: "Data yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "add_product.php?aksi=hapus&id=" + id;
        }
      });
    }

    <?php if (isset($_SESSION['pesan_sukses'])): ?>
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $_SESSION['pesan_sukses'] ?>',
        timer: 2000,
        showConfirmButton: false
      });
      <?php unset($_SESSION['pesan_sukses']); ?>
    <?php endif; ?>
  </script>
</body>
</html>

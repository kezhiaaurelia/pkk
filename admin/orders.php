<?php
session_start();
include '../config.php';

// Ambil semua transaksi
$query = "
    SELECT id_transaksi, id_user, total_harga, tanggal, 
           nama, email, alamat, nohp, metode
    FROM tb_transaksi
    ORDER BY tanggal DESC
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Transaksi Pelanggan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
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

        .sidebar .nav-link:hover {
            background-color: #f1f1f1;
            border-radius: 6px;
        }

        .content {
            padding: 30px;
        }

        .table {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .table thead {
            background-color: #d62828;
            color: #fff;
        }

        .btn-invoice {
            background-color: #f77f00;
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn-invoice:hover {
            background-color: #d62828;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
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

                        <!-- Include SweetAlert2 -->
                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                        <script>
                            document.getElementById('logoutLink').addEventListener('click', function(e) {
                                e.preventDefault(); // cegah redirect langsung
                                Swal.fire({
                                    title: 'Apakah Anda yakin ingin logout?',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonText: 'Ya, Logout',
                                    cancelButtonText: 'Batal',
                                    confirmButtonColor: '#d33', // merah
                                    cancelButtonColor: '#3085d6' // biru
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // Jika user klik "Ya", arahkan ke logout_admin.php
                                        window.location.href = 'logout_admin.php';
                                    }
                                });
                            });
                        </script>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 content">
                <h2 class="mb-4 fw-bold text-danger">Transaksi Pelanggan</h2>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle text-center">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>ID User</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Alamat</th>
                                <th>No HP</th>
                                <th>Metode</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                                <th>Invoice</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                                <tr>
                                    <td><?= $row['id_transaksi']; ?></td>
                                    <td><?= $row['id_user']; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= $row['email']; ?></td>
                                    <td><?= $row['alamat']; ?></td>
                                    <td><?= $row['nohp']; ?></td>
                                    <td><?= $row['metode']; ?></td>
                                    <td>Rp<?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                    <td><?= $row['tanggal']; ?></td>
                                    <td>
                                        <a href="../users/invoice.php?id=<?= $row['id_transaksi']; ?>" target="_blank" class="btn btn-primary">
                                            Lihat Invoice
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </main>

        </div>
    </div>

</body>

</html>
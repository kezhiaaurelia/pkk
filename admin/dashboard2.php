<?php
include 'config.php';

// === Ambil data statistik ===
$total_orders = $conn->query("SELECT COUNT(*) AS total FROM tb_transaksi")->fetch_assoc()['total'];
$total_customers = $conn->query("SELECT COUNT(nama) AS total FROM tb_transaksi")->fetch_assoc()['total'];
$total_products = $conn->query("SELECT COUNT(*) AS total FROM tb_produk")->fetch_assoc()['total'];

$recent_orders = $conn->query("
    SELECT id_transaksi, nama, total_harga, tanggal 
    FROM tb_transaksi 
    ORDER BY tanggal DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        header.navbar {
            background: #fff;
            border-bottom: 1px solid #eee;
            padding: 15px 40px;
            font-weight: bold;
            color: #d62828;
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

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background: #fff;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }

        .card-body h3 {
            font-weight: bold;
            color: #d62828;
        }

        .table thead {
            background: #f8f9fa;
        }

        .footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <header class="navbar sticky-top shadow-sm">
        <span>UMKM Admin Dashboard</span>
    </header>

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
            <main class="col-md-9 ms-sm-auto col-lg-10 px-4 py-4">
                <h2 class="mb-4 fw-bold">Dashboard Overview</h2>

                <!-- Cards Statistik -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card text-center mb-3">
                            <div class="card-header">Total Orders</div>
                            <div class="card-body">
                                <h3><?= $total_orders ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center mb-3">
                            <div class="card-header">Total Customers</div>
                            <div class="card-body">
                                <h3><?= $total_customers ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center mb-3">
                            <div class="card-header">Total Products</div>
                            <div class="card-body">
                                <h3><?= $total_products ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="card mb-4">
                    <div class="card-header">Recent Orders</div>
                    <div class="card-body">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Total Harga</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recent_orders->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['id_transaksi'] ?></td>
                                        <td><?= $row['nama'] ?></td>
                                        <td>Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                        <td><?= $row['tanggal'] ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <a href="orders.php" class="btn btn-danger btn-sm">Lihat Semua Pesanan</a>
                    </div>
                </div>

                <div class="footer">
                    &copy; 2025 UMKM Admin. All Rights Reserved.
                </div>
            </main>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
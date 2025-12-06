<?php
include '../config.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Customers - Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
                        <li class="nav-item"><a class="nav-link" href="dashboard2.php"><i class="bi bi-house"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="orders.php"><i class="bi bi-box-seam"></i> Orders</a></li>
                        <li class="nav-item"><a class="nav-link" href="add_product.php"><i class="bi bi-plus-square"></i> Add Product</a></li>
                        <li class="nav-item"><a class="nav-link active" href="customers.php"><i class="bi bi-people"></i> Customers</a></li>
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
                <h2 class="mb-4 fw-bold">Customers</h2>

                <div class="card">
                    <div class="card-header">Daftar Customer</div>
                    <div class="card-body">
                        <table class="table table-bordered align-middle bg-white">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>#</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No HP</th>
                                    <th>Alamat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT DISTINCT nama, email, nohp, alamat FROM tb_transaksi";
                                $result = mysqli_query($conn, $query);
                                $no = 1;

                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<tr>
                          <td class='text-center'>" . $no++ . "</td>
                          <td>" . htmlspecialchars($row['nama']) . "</td>
                          <td>" . htmlspecialchars($row['email']) . "</td>
                          <td>" . htmlspecialchars($row['nohp']) . "</td>
                          <td>" . htmlspecialchars($row['alamat']) . "</td>
                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>Belum ada customer</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="footer mt-4">
                    &copy; 2025 UMKM Admin. All Rights Reserved.
                </div>
            </main>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NYAMNYAM.CO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-orange: #FF8C00;
            --sidebar-bg: #212529;
        }

        body {
            background-color: #f4f7f6;
            font-family: 'Poppins', sans-serif;
        }

        /* Sidebar Styles */
        .sidebar {
            min-width: 250px;
            max-width: 250px;
            background: var(--sidebar-bg);
            min-height: 100vh;
            color: white;
            transition: all 0.3s;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.7);
            border-radius: 8px;
            margin: 5px 15px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--primary-orange);
            color: white;
        }

        /* Card Styles */
        .stat-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            background: rgba(255, 140, 0, 0.1);
            color: var(--primary-orange);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .table-card {
            border-radius: 15px;
            border: none;
        }

        .product-thumb {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <div class="d-flex">
        <nav class="sidebar d-none d-md-block">
            <div class="p-4 text-center">
                <h4 class="fw-bold text-orange" style="color: var(--primary-orange);">NYAMNYAM<span class="text-white">.CO</span></h4>
                <p class="small text-muted">Admin Panel</p>
            </div>
            <div class="nav flex-column">
                <a href="#" class="nav-link active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="#" class="nav-link"><i class="bi bi-box-seam me-2"></i> Kelola Produk</a>
                <a href="#" class="nav-link"><i class="bi bi-cart-check me-2"></i> Pesanan Baru <span class="badge bg-danger float-end">5</span></a>
                <a href="#" class="nav-link"><i class="bi bi-people me-2"></i> Pelanggan</a>
                <a href="#" class="nav-link"><i class="bi bi-graph-up-arrow me-2"></i> Laporan Keuangan</a>
                <hr class="mx-3">
                <a href="dashboard.php" class="nav-link"><i class="bi bi-shop me-2"></i> Lihat Toko</a>
                <a href="#" class="nav-link text-danger"><i class="bi bi-box-arrow-left me-2"></i> Keluar</a>
            </div>
        </nav>

        <div class="flex-grow-1 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold">Ringkasan Bisnis</h3>
                <div class="dropdown">
                    <button class="btn btn-white shadow-sm dropdown-toggle rounded-3" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-calendar3 me-2"></i> Hari Ini
                    </button>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card stat-card shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box me-3"><i class="bi bi-currency-dollar fs-4"></i></div>
                            <div>
                                <p class="text-muted small mb-0">Total Pendapatan</p>
                                <h5 class="fw-bold mb-0">Rp 1.250.000</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box me-3 text-primary" style="background: rgba(13,110,253,0.1);"><i class="bi bi-bag-check fs-4"></i></div>
                            <div>
                                <p class="text-muted small mb-0">Pesanan Selesai</p>
                                <h5 class="fw-bold mb-0">124 Order</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box me-3 text-success" style="background: rgba(25,135,84,0.1);"><i class="bi bi-box-seam fs-4"></i></div>
                            <div>
                                <p class="text-muted small mb-0">Produk Aktif</p>
                                <h5 class="fw-bold mb-0">48 Menu</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box me-3 text-warning" style="background: rgba(255,193,7,0.1);"><i class="bi bi-star fs-4"></i></div>
                            <div>
                                <p class="text-muted small mb-0">Rating Toko</p>
                                <h5 class="fw-bold mb-0">4.9 / 5.0</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card table-card shadow-sm">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                    <button class="btn btn-sm bg-orange">Lihat Semua</button>
                </div>
                <div class="table-responsive p-3">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID Order</th>
                                <th>Produk</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#NYM-001</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="dimsum.jpg" class="product-thumb me-2">
                                        <span>Dimsum Ayam (2x)</span>
                                    </div>
                                </td>
                                <td>Budi Santoso</td>
                                <td class="fw-bold">Rp 20.000</td>
                                <td><span class="badge bg-warning text-dark">Proses</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-success"><i class="bi bi-check-lg"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>#NYM-002</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="miejebew.jpg" class="product-thumb me-2">
                                        <span>Mie Jebew (1x)</span>
                                    </div>
                                </td>
                                <td>Siti Aminah</td>
                                <td class="fw-bold">Rp 10.000</td>
                                <td><span class="badge bg-success">Selesai</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-secondary" disabled><i class="bi bi-printer"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
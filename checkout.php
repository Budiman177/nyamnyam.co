<?php
// 1. MENGAKTIFKAN SESSION PHP (Harus di paling atas agar bisa membaca keranjang dari dashboard/trolley)
session_start();

// Mengambil data keranjang belanja yang aktif
$keranjang = isset($_SESSION['keranjang_belanja']) ? $_SESSION['keranjang_belanja'] : [];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - PasarKreatif</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }

        .text-orange {
            color: #FF8C00;
        }

        .bg-orange {
            background-color: #FF8C00;
            color: white;
        }

        .bg-orange:hover {
            background-color: #e67e00;
            color: white;
        }

        .card {
            border-radius: 15px;
        }

        .checkout-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* HOVER INTERAKTIF BUTTON KEMBALI KE KERANJANG */
        .btn-back-trolley {
            transition: all 0.2s ease;
        }

        .btn-back-trolley:hover {
            color: #222222 !important;
            text-decoration: underline !important;
        }
    </style>
</head>

<body>

    <div class="container py-4 px-md-5">
        <h2 class="fw-bold mb-4">Detail Pengiriman</h2>

        <div class="row g-4">
            <div class="col-lg-8 col-12">

                <div class="card border-0 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3"><span class="badge bg-orange rounded-circle me-2">1</span>Alamat Pengiriman</h5>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Nama Penerima</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Alamat Lengkap</label>
                        <textarea class="form-control" rows="3" placeholder="Jl. Nama Jalan, No. Rumah, Kecamatan..."></textarea>
                    </div>
                </div>

                <div class="card border-0 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3"><span class="badge bg-orange rounded-circle me-2">2</span>Metode Pembayaran</h5>
                    <div class="list-group">
                        <label class="list-group-item d-flex justify-content-between align-items-center p-3 style-radio border-secondary-subtle" style="background-color: #fffaf0; border-radius: 10px;">
                            <div class="d-flex align-items-center">
                                <input class="form-check-input me-3" type="radio" name="paymentMethod" value="COD" checked style="transform: scale(1.2); accent-color: #FF8C00;">
                                <div>
                                    <span class="fw-bold">COD (Bayar di Tempat)</span>
                                </div>
                            </div>
                            <span class="badge bg-orange px-2 py-1 small">Baru</span>
                        </label>
                    </div>
                </div>

            </div>

            <div class="col-lg-4 col-12">
                <div class="card border-0 shadow-sm p-4" style="background-color: #fffaf0; border: 1px solid #ffe4b5;">
                    <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>

                    <div class="checkout-items-list mb-4" style="max-height: 250px; overflow-y: auto;">
                        <?php
                        $total_checkout = 0;

                        if (count($keranjang) > 0) {
                            foreach ($keranjang as $item) {
                                // Menentukan harga satuan asli berdasarkan jenis makanan
                                $harga_satuan = 5000;
                                if ($item == 'Dimsum' || $item == 'Mie Jebew') {
                                    $harga_satuan = 10000;
                                } elseif ($item == 'Risol') {
                                    $harga_satuan = 3000;
                                }

                                $total_checkout += $harga_satuan;
                                $file_gambar = strtolower(str_replace(' ', '', $item)) . ".jpg";
                        ?>
                                <div class="d-flex align-items-center mb-3">
                                    <img src="<?php echo $file_gambar; ?>" class="checkout-img" alt="<?php echo $item; ?>" onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500'">
                                    <div class="ms-3">
                                        <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($item); ?></h6>
                                        <span class="text-muted small">1x - Rp <?php echo number_format($harga_satuan, 0, ',', '.'); ?></span>
                                    </div>
                                </div>
                        <?php
                            }
                        } else {
                            echo '<p class="text-muted text-center py-2">Tidak ada barang untuk dicheckout.</p>';
                        }
                        ?>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold">Rp <?php echo number_format($total_checkout, 0, ',', '.'); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Ongkos Kirim</span>
                        <span class="fw-bold text-success">Gratis</span>
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between mb-4">
                        <span class="h5 fw-bold">Total Pembayaran</span>
                        <span class="h5 fw-bold text-orange">Rp <?php echo number_format($total_checkout, 0, ',', '.'); ?></span>
                    </div>

                    <button class="btn bg-orange btn-lg w-100 fw-bold py-3 shadow-sm border-0 text-white" onclick="alert('Pesanan Berhasil Dibuat! Silakan tunggu kurir kami mengantar jajananmu.')">
                        BAYAR SEKARANG
                    </button>

                    <a href="trolley.php" class="btn btn-link w-100 text-decoration-none text-muted mt-2 btn-back-trolley">
                        <i class="bi bi-arrow-left"></i> Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
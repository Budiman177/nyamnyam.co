<?php
session_start();

// Logika menghapus item dari session keranjang
if (isset($_GET['hapus'])) {
    $produk_hapus = $_GET['hapus'];
    if (($key = array_search($produk_hapus, $_SESSION['keranjang_belanja'])) !== false) {
        unset($_SESSION['keranjang_belanja'][$key]);
        $_SESSION['keranjang_belanja'] = array_values($_SESSION['keranjang_belanja']);
    }
    header("Location: trolley.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PasarKreatif - Keranjang Belanja</title>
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

        .product-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
        }

        .summary-section {
            background-color: #fffaf0;
            border: 1px solid #ffe4b5;
        }

        /* HOVER INTERAKTIF LOGO SAMPAH */
        .btn-delete-item {
            color: #dc3545;
            transition: all 0.2s ease;
        }

        .btn-delete-item:hover {
            color: #a71d2a !important;
            transform: scale(1.15);
        }

        /* HOVER BUTTON TAMBAH JAJANAN LAGI */
        .btn-back-dashboard {
            transition: all 0.2s ease;
        }

        .btn-back-dashboard:hover {
            color: #333333 !important;
            text-decoration: underline !important;
        }
    </style>
</head>

<body>

    <div class="container py-4 px-md-5">
        <h2 class="fw-bold mb-4">Keranjang Belanja 🛒</h2>

        <div class="row g-4">

            <?php
            if (isset($_SESSION['keranjang_belanja']) && count($_SESSION['keranjang_belanja']) > 0) {
                $total_harga_awal = 0;
            ?>
                <div class="col-lg-8 col-12">
                    <?php
                    foreach ($_SESSION['keranjang_belanja'] as $index => $jajanan) {
                        $harga_item = 5000;
                        if ($jajanan == 'Dimsum' || $jajanan == 'Mie Jebew') {
                            $harga_item = 10000;
                        } elseif ($jajanan == 'Risol') {
                            $harga_item = 3000;
                        }

                        $total_harga_awal += $harga_item;
                        $nama_gambar = strtolower(str_replace(' ', '', $jajanan)) . ".jpg";
                    ?>
                        <div class="card border-0 shadow-sm p-3 mb-3 product-row" data-base-price="<?php echo $harga_item; ?>">
                            <div class="d-flex align-items-center">
                                <img src="<?php echo $nama_gambar; ?>" class="product-img" alt="<?php echo $jajanan; ?>" onerror="this.src='https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500'">

                                <div class="ms-3 flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($jajanan); ?></h5>
                                            <p class="text-muted mb-2">Rp <?php echo number_format($harga_item, 0, ',', '.'); ?></p>
                                        </div>
                                        <a href="trolley.php?hapus=<?php echo urlencode($jajanan); ?>" class="btn btn-sm btn-delete-item">
                                            <i class="bi bi-trash fs-5"></i>
                                        </a>
                                    </div>

                                    <div class="d-flex align-items-center">
                                        <div class="input-group" style="width: 120px;">
                                            <button class="btn btn-outline-secondary btn-sm" onclick="changeQty(this, -1)">-</button>
                                            <input type="text" class="form-control form-control-sm text-center border-secondary qty-input" value="1" readonly>
                                            <button class="btn btn-outline-secondary btn-sm" onclick="changeQty(this, 1)">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="card border-0 shadow-sm p-4 summary-section">
                        <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Harga</span>
                            <span class="fw-bold" id="displayTotalHarga">Rp <?php echo number_format($total_harga_awal, 0, ',', '.'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Biaya Layanan</span>
                            <span class="fw-bold text-success">Gratis</span>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between mb-4">
                            <span class="h5 fw-bold">Total Tagihan</span>
                            <span class="h5 fw-bold text-orange" id="displayTotalTagihan">Rp <?php echo number_format($total_harga_awal, 0, ',', '.'); ?></span>
                        </div>

                        <a href="checkout.php" class="btn bg-orange btn-lg w-100 fw-bold py-3 shadow-sm border-0 text-white">
                            Checkout Sekarang
                        </a>

                        <a href="dashboard.php" class="btn btn-link w-100 text-decoration-none text-muted mt-2 btn-back-dashboard">
                            <i class="bi bi-arrow-left"></i> Tambah Jajanan Lagi
                        </a>
                    </div>
                </div>

            <?php
            } else {
            ?>
                <div class="col-12 text-center py-5">
                    <div class="card border-0 shadow-sm p-5 bg-white mx-auto" style="max-width: 500px;">
                        <i class="bi bi-basket3 text-muted" style="font-size: 4rem;"></i>
                        <h3 class="fw-bold mt-3 mb-2">Trolly Kamu Masih Kosong</h3>
                        <p class="text-muted mb-4">Yuk balik ke beranda dan pesan jajanan favoritmu sekarang!</p>
                        <a href="dashboard.php" class="btn bg-orange px-4 py-2 rounded-pill fw-bold border-0 text-white">
                            <i class="bi bi-search me-1"></i> Cari Jajanan Favorit
                        </a>
                    </div>
                </div>
            <?php
            }
            ?>

        </div>
    </div>

    <script>
        function changeQty(button, change) {
            // Cari element input teks kuantitas terdekat dari tombol yang di-klik
            const row = button.closest('.product-row');
            const input = row.querySelector('.qty-input');
            let currentQty = parseInt(input.value);

            // Hitung kuantitas baru
            currentQty += change;

            // Batasi kuantitas minimal adalah 1 porsi makanan
            if (currentQty < 1) {
                currentQty = 1;
            }

            input.value = currentQty;

            // Panggil fungsi hitung ulang total seluruh belanjaan di layar
            recalculateCart();
        }

        function recalculateCart() {
            let grandTotal = 0;
            const products = document.querySelectorAll('.product-row');

            products.forEach(product => {
                const basePrice = parseInt(product.getAttribute('data-base-price'));
                const qty = parseInt(product.querySelector('.qty-input').value);
                grandTotal += (basePrice * qty);
            });

            // Format angka ke format mata uang Rupiah Indonesia (Rp xx.xxx)
            const formattedPrice = 'Rp ' + grandTotal.toLocaleString('id-ID');

            // Terapkan perubahan ke text ringkasan harga di bagian kanan layar
            document.getElementById('displayTotalHarga').innerText = formattedPrice;
            document.getElementById('displayTotalTagihan').innerText = formattedPrice;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
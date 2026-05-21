<?php
// MENGAKTIFKAN SESSION PHP (Harus ditaruh di paling atas sebelum tag HTML)
session_start();

// Logika menangkap data ketika tombol di Modal diklik
if (isset($_GET['action']) && isset($_GET['product'])) {
  $produk_dipilih = $_GET['product'];
  $aksi = $_GET['action'];

  // Jika belum ada keranjang di session, buat baru berupa array kosong
  if (!isset($_SESSION['keranjang_belanja'])) {
    $_SESSION['keranjang_belanja'] = [];
  }

  // Tambahkan produk ke dalam array jika belum ada
  if (!in_array($produk_dipilih, $_SESSION['keranjang_belanja'])) {
    $_SESSION['keranjang_belanja'][] = $produk_dipilih;
  }

  // Atur redirect halaman berdasarkan aksi tombol
  if ($aksi === 'checkout') {
    // Jika klik Checkout, langsung arahkan ke file trolley.php kelompokmu
    header("Location: trolley.php");
    exit();
  } else if ($aksi === 'cart') {
    // Jika cuma masukkan keranjang, beri notifikasi sukses dan tetap di halaman dashboard
    echo "<script>
                alert('Berhasil menambahkan " . htmlspecialchars($produk_dipilih) . " ke dalam keranjang!');
                window.location.href = 'dashboard.php';
              </script>";
    exit();
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PasarKreatif - Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary-orange: #F1641E;
      --soft-bg: #FDEBD0;
      --text-dark: #222222;
      --gray: #666;
      --white: #ffffff;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }

    body {
      background-color: var(--white);
      padding-bottom: 80px;
    }

    /* --- HEADER --- */
    header {
      padding: 10px 20px;
      display: flex;
      align-items: center;
      gap: 15px;
      position: sticky;
      top: 0;
      background: white;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .logo {
      font-size: 22px;
      font-weight: bold;
      color: var(--primary-orange);
      text-decoration: none;
      white-space: nowrap;
    }

    .search-container {
      flex: 1;
      display: flex;
      align-items: center;
      background: #f0f0f0;
      border-radius: 25px;
      padding: 5px 15px;
      border: 1px solid #ccc;
    }

    .search-container input {
      width: 100%;
      border: none;
      background: transparent;
      padding: 8px;
      outline: none;
    }

    .hamburger-btn {
      font-size: 22px;
      cursor: pointer;
      color: var(--text-dark);
      background: none;
      border: none;
    }

    /* --- PAGE CONTENT --- */
    .page {
      display: none;
      animation: fadeIn 0.3s;
    }

    .page.active {
      display: block;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    /* --- HERO (Area Cream) --- */
    .hero {
      background-color: var(--soft-bg);
      padding: 30px 20px;
      text-align: center;
    }

    .welcome-text {
      font-size: 20px;
      color: var(--text-dark);
      margin-bottom: 5px;
      font-weight: 600;
    }

    .hero h1 {
      font-size: 24px;
      margin-bottom: 8px;
      color: var(--text-dark);
    }

    .hero h3 {
      font-size: 16px;
      color: var(--gray);
      font-weight: normal;
    }

    /* --- CATEGORIES --- */
    .categories {
      display: flex;
      justify-content: center;
      gap: 25px;
      padding: 25px 0 0 0;
      overflow-x: auto;
      scrollbar-width: none;
    }

    .categories::-webkit-scrollbar {
      display: none;
    }

    .cat-item {
      text-align: center;
      cursor: pointer;
      min-width: 120px;
    }

    .cat-img {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      background: #ffffff;
      margin-bottom: 10px;
      object-fit: cover;
      border: 2px solid #ffffff;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .cat-item p {
      font-size: 14px;
      font-weight: 500;
      color: var(--text-dark);
    }

    /* --- PRODUCT GRID --- */
    .product-section {
      max-width: 1200px;
      margin: 0 auto;
      padding: 30px 20px;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 25px;
      justify-content: center;
    }

    .product-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      cursor: pointer;
    }

    .product-card img {
      width: 100%;
      max-width: 250px;
      aspect-ratio: 1/1;
      object-fit: cover;
      border-radius: 15px;
      background: #f9f9f9;
      transition: transform 0.2s;
    }

    .product-card img:hover {
      transform: scale(1.02);
    }

    .product-info {
      padding: 12px 5px;
    }

    .price {
      font-weight: bold;
      color: var(--text-dark);
      margin-top: 5px;
    }

    /* --- MODAL DIALOG --- */
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 4000;
    }

    .modal-content {
      background: white;
      padding: 25px;
      border-radius: 20px;
      width: 90%;
      max-width: 400px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      animation: scaleUp 0.3s ease-out;
    }

    @keyframes scaleUp {
      from {
        transform: scale(0.8);
        opacity: 0;
      }

      to {
        transform: scale(1);
        opacity: 1;
      }
    }

    .modal-content h3 {
      margin-bottom: 10px;
      color: var(--text-dark);
    }

    .modal-product-name {
      font-size: 18px;
      font-weight: bold;
      color: var(--primary-orange);
      margin-bottom: 20px;
    }

    .modal-buttons {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .modal-btn {
      padding: 12px;
      border: none;
      border-radius: 25px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      width: 100%;
      transition: background 0.2s;
    }

    .btn-cart {
      background-color: #f0f0f0;
      color: var(--text-dark);
      border: 1px solid #ccc;
    }

    .btn-cart:hover {
      background-color: #e5e5e5;
    }

    .btn-checkout {
      background-color: var(--primary-orange);
      color: white;
    }

    .btn-checkout:hover {
      background-color: #d85315;
    }

    .btn-cancel {
      background: none;
      color: var(--gray);
      font-weight: normal;
      font-size: 14px;
      margin-top: 5px;
    }

    /* --- BOTTOM NAV --- */
    .bottom-nav {
      position: fixed;
      bottom: 0;
      width: 100%;
      height: 70px;
      background: white;
      display: flex;
      justify-content: space-around;
      align-items: center;
      border-top: 1px solid #eee;
      z-index: 2000;
    }

    .nav-link {
      text-decoration: none;
      color: var(--gray);
      font-size: 12px;
      text-align: center;
      background: none;
      border: none;
      cursor: pointer;
      flex: 1;
      transition: all 0.2s ease;
    }

    .nav-link i {
      font-size: 22px;
      display: block;
      margin-bottom: 4px;
      transition: transform 0.2s ease;
    }

    .nav-link.active {
      color: var(--primary-orange);
    }

    .nav-link:hover {
      color: var(--primary-orange);
      transform: translateY(-3px);
    }

    .nav-link:hover i {
      transform: scale(1.1);
    }

    .nav-link:active {
      transform: translateY(0);
    }

    /* --- SIDEBAR MENU --- */
    .sidebar {
      position: fixed;
      top: 0;
      right: -250px;
      width: 250px;
      height: 100%;
      background: white;
      box-shadow: -2px 0 10px rgba(0, 0, 0, 0.1);
      transition: 0.3s;
      z-index: 3000;
      padding: 20px;
    }

    .sidebar.open {
      right: 0;
    }

    .sidebar-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      display: none;
      z-index: 2500;
    }
  </style>
</head>

<body>

  <div class="sidebar-overlay" id="overlay" onclick="toggleMenu()"></div>

  <div class="sidebar" id="sidebar">
    <h3 style="margin-bottom: 20px;">Menu</h3>
    <p style="padding: 10px 0; border-bottom: 1px solid #eee;">Kategori</p>
    <p style="padding: 10px 0; border-bottom: 1px solid #eee;">Promo Hari Ini</p>
    <p style="padding: 10px 0; border-bottom: 1px solid #eee;">Pusat Bantuan</p>
    <p style="padding: 10px 0; border-bottom: 1px solid #eee; color: red;">Keluar</p>
  </div>

  <header>
    <a href="#" class="logo">NYAMNYAM.CO</a>
    <form class="search-container" onsubmit="return handleSearch(event)">
      <input type="text" id="searchInput" placeholder="Cari barang kreatif...">
      <button type="submit" style="background:none; border:none; cursor:pointer;">
        <i class="fas fa-search"></i>
      </button>
    </form>
    <button class="hamburger-btn" onclick="toggleMenu()">
      <i class="fas fa-bars"></i>
    </button>
  </header>

  <div class="modal-overlay" id="productModal" onclick="closeModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
      <h3>Pilih Aksi Produk</h3>
      <div class="modal-product-name" id="modalProductName">Nama Produk</div>
      <div class="modal-buttons">
        <button class="modal-btn btn-cart" onclick="actionCart()">
          <i class="fas fa-cart-plus"></i> Masukkan Keranjang
        </button>
        <button class="modal-btn btn-checkout" onclick="actionCheckout()">
          <i class="fas fa-shopping-bag"></i> Checkout Sekarang
        </button>
        <button class="modal-btn btn-cancel" onclick="closeModal(null)">Kembali</button>
      </div>
    </div>
  </div>

  <main id="home" class="page active">
    <section class="hero">
      <div class="welcome-text" id="greetingText">Selamat Datang, Sobat Nyamnyam! 👋</div>

      <h1>Bikin harimu makin nyam-nyam dan berwarna!</h1>
      <h3>Camilan hangat siap temani waktu santaimu</h3>

      <div class="categories">
        <div class="cat-item">
          <img src="dimsum.jpg" class="cat-img">
          <p>Dimsum</p>
        </div>
        <div class="cat-item">
          <img src="miejebew.jpg" class="cat-img">
          <p>Mie Jebew</p>
        </div>
        <div class="cat-item">
          <img src="risol.jpg" class="cat-img">
          <p>Risol</p>
        </div>
        <div class="cat-item">
          <img src="maklor.jpg" class="cat-img">
          <p>Maklor</p>
        </div>
        <div class="cat-item">
          <img src="cimol.jpg" class="cat-img">
          <p>Cimol</p>
        </div>
        <div class="cat-item">
          <img src="basreng.jpg" class="cat-img">
          <p>Basreng</p>
        </div>
        <div class="cat-item">
          <img src="batagor.jpg" class="cat-img">
          <p>Batagor</p>
        </div>
      </div>
    </section>

    <div class="product-section">
      <h3 style="margin-bottom: 20px;">Menu pilihan buat nemenin santai</h3>
      <div class="product-grid">
        <div class="product-card" onclick="openProductModal('Dimsum')">
          <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500">
          <div class="product-info">
            <p>Dimsum</p>
            <p class="price">Rp 10.000</p>
          </div>
        </div>
        <div class="product-card" onclick="openProductModal('Mie Jebew')">
          <img src="https://images.unsplash.com/photo-1618220179428-22790b461013?w=500">
          <div class="product-info">
            <p>Mie Jebew</p>
            <p class="price">Rp 10.000</p>
          </div>
        </div>
        <div class="product-card" onclick="openProductModal('Risol')">
          <img src="https://images.unsplash.com/photo-1534073828943-f801091bb18c?w=500">
          <div class="product-info">
            <p>Risol</p>
            <p class="price">Rp 3.000</p>
          </div>
        </div>
        <div class="product-card" onclick="openProductModal('Cimol')">
          <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500">
          <div class="product-info">
            <p>Cimol</p>
            <p class="price">Rp 5.000</p>
          </div>
        </div>
        <div class="product-card" onclick="openProductModal('Maklor')">
          <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500">
          <div class="product-info">
            <p>Maklor</p>
            <p class="price">Rp 5.000</p>
          </div>
        </div>
      </div>
    </div>
  </main>

  <main id="trolly" class="page">
    <div style="padding: 50px; text-align: center;">
      <i class="fas fa-shopping-basket" style="font-size: 50px; color: #ccc;"></i>
      <h2>Trolly Kosong</h2>
      <p>Yuk, mulai belanja barang impianmu!</p>
    </div>
  </main>

  <main id="notifikasi" class="page">
    <div style="padding: 20px;">
      <h3>Notifikasi</h3>
      <p style="padding: 15px; background: #f9f9f9; margin-top: 10px; border-radius: 8px;">
        Pesanan Anda sedang dalam pengemasan.
      </p>
    </div>
  </main>

  <main id="akun" class="page">
    <div style="padding: 20px; text-align: center;">
      <div style="width: 80px; height: 80px; background: #ddd; border-radius: 50%; margin: 0 auto 10px;"></div>
      <h3>Profil Pengguna</h3>
      <p>user@example.com</p>
    </div>
  </main>

  <nav class="bottom-nav">
    <button class="nav-link active" onclick="openPage('home', this)">
      <i class="fas fa-home"></i>
      <span>Beranda</span>
    </button>
    <a href="trolley.php" class="nav-link text-decoration-none">
      <i class="fas fa-shopping-cart"></i>
      <span>Trolly</span>
    </a>
    <button class="nav-link" onclick="openPage('notifikasi', this)">
      <i class="fas fa-bell"></i>
      <span>Notifikasi</span>
    </button>
    <button class="nav-link" onclick="openPage('akun', this)">
      <i class="fas fa-user-circle"></i>
      <span>Akun</span>
    </button>
  </nav>

  <script>
    function setDynamicGreeting() {
      const hr = new Date().getHours();
      let greeting = "Selamat Datang";

      if (hr >= 5 && hr < 11) {
        greeting = "Selamat Pagi";
      } else if (hr >= 11 && hr < 15) {
        greeting = "Selamat Siang";
      } else if (hr >= 15 && hr < 18) {
        greeting = "Selamat Sore";
      } else {
        greeting = "Selamat Malam";
      }

      document.getElementById('greetingText').innerText = `👋 ${greeting}, Sobat Nyamnyam!`;
    }

    window.onload = function() {
      setDynamicGreeting();
    }

    let selectedProduct = "";

    function openProductModal(productName) {
      selectedProduct = productName;
      document.getElementById('modalProductName').innerText = productName;
      document.getElementById('productModal').style.display = 'flex';
    }

    function closeModal(event) {
      document.getElementById('productModal').style.display = 'none';
    }

    // FUNGSI PERBAIKAN: Mengirim data ke PHP Session lewat URL parameter
    function actionCart() {
      window.location.href = `dashboard.php?product=${encodeURIComponent(selectedProduct)}&action=cart`;
    }

    function actionCheckout() {
      window.location.href = `dashboard.php?product=${encodeURIComponent(selectedProduct)}&action=checkout`;
    }

    function openPage(pageId, element) {
      const pages = document.querySelectorAll('.page');
      pages.forEach(page => page.classList.remove('active'));
      document.getElementById(pageId).classList.add('active');

      const navLinks = document.querySelectorAll('.nav-link');
      navLinks.forEach(link => link.classList.remove('active'));
      element.classList.add('active');

      window.scrollTo(0, 0);
    }

    function toggleMenu() {
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('overlay');
      sidebar.classList.toggle('open');
      overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
    }

    function handleSearch(event) {
      event.preventDefault();
      const query = document.getElementById('searchInput').value;
      if (query) {
        alert('Mencari: ' + query);
      }
      return false;
    }
  </script>
</body>

</html>
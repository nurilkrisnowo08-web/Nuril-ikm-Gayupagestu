<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PT GAYU WICAKSONO</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #003366;
      --accent-color: #007bff;
      --bg-color: #ffffff;
      --text-color: #333333;
      --muted-color: #f5f5f5;
      --hover-color: #0056b3;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-color);
      color: var(--text-color);
      scroll-behavior: smooth;
    }

    .navbar {
      background-color: var(--primary-color);
      color: white;
      padding: 16px;
      display: flex;
      flex-direction: column;
      align-items: center;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 999;
    }

    .navbar-container {
      display: flex;
      justify-content: space-between;
      width: 100%;
      max-width: 1200px;
      flex-wrap: wrap;
      align-items: center;
    }

    .logo-area {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .logo {
      height: 60px;
    }

    .PT-name h1 {
      font-size: 22px;
      margin: 0;
      color: white;
    }

    .navbar-info {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 4px;
      text-align: right;
    }

    .navbar-info p {
      margin: 0;
      font-size: 13px;
      color: white;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .navbar-info p::before {
      content: '📍';
      font-size: 14px;
    }

    .navbar-info p:nth-child(2)::before {
      content: '📞';
    }

    .navbar-info p:nth-child(3)::before {
      content: '✉️';
    }

    .nav-menu {
      margin-top: 10px;
      display: flex;
      gap: 14px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .nav-menu a,
    .login-btn {
      background-color: var(--primary-color);
      border: 1px solid white;
      color: white;
      font-weight: 500;
      padding: 10px 16px;
      border-radius: 6px;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .nav-menu a:hover,
    .login-btn:hover {
      background-color: var(--hover-color);
      transform: translateY(-2px);
    }

    .hero {
      position: relative;
      width: 100%;
      height: 80vh;
      overflow: hidden;
    }

    .hero-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: brightness(0.6);
    }

    .hero-overlay {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: white;
      text-align: center;
    }

    .hero-overlay h2 {
      font-size: 36px;
      margin-bottom: 10px;
    }

    .hero-overlay p {
      font-size: 18px;
    }

    .product-section {
      padding: 40px 20px;
      background-color: var(--muted-color);
    }

    .product-section h2 {
      text-align: center;
      margin-bottom: 30px;
      color: var(--primary-color);
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      max-width: 1200px;
      margin: auto;
    }

    .product-card {
      background-color: white;
      border-radius: 10px;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    .product-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .product-card .card-body {
      padding: 15px;
    }

    .product-card h4 {
      margin: 0;
      font-size: 16px;
      color: var(--primary-color);
    }

    .product-card p {
      font-size: 14px;
      margin: 5px 0 0;
      color: #666;
    }

    /* Postingan Section */
    .postingan-section {
      padding: 40px 20px;
      max-width: 900px;
      margin: 40px auto;
    }

    .postingan-section h2 {
      text-align: center;
      margin-bottom: 30px;
      color: var(--primary-color);
      font-weight: 700;
      font-size: 28px;
    }

    .postingan-list {
      display: flex;
      flex-direction: column;
      gap: 30px;
    }

    .postingan-item {
      background-color: white;
      border-radius: 12px;
      padding: 25px 30px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: box-shadow 0.3s ease;
    }

    .postingan-item:hover {
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .postingan-item h3 {
      margin: 0 0 10px 0;
      font-size: 22px;
      color: var(--primary-color);
    }

    .postingan-item p {
      margin: 0 0 15px 0;
      font-size: 16px;
      color: #444;
      line-height: 1.5;
    }

    .postingan-item time {
      font-size: 14px;
      color: #999;
      font-style: italic;
    }

    @media (max-width: 768px) {
      .navbar-container {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .navbar-info {
        align-items: center;
        text-align: center;
      }

      .nav-menu {
        flex-direction: column;
        gap: 8px;
      }

      .hero-overlay h2 {
        font-size: 28px;
      }
    }
  </style>
</head>
<body>
  <?php 
  include 'koneksi.php';

  // ambil data produk terbaru (limit 10)
  $query = "SELECT * FROM produk ORDER BY IDProduk DESC LIMIT 10";
  $result = mysqli_query($conn, $query);
  ?>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="navbar-container">
      <div class="logo-area">
        <img src="img/GAYU.png" alt="Logo" class="logo" />
        <div class="PT-name">
          <h1>PT GAYU WICAKSONO</h1>
        </div>
      </div>
      <div class="navbar-info">
        <p>JL. Kramat Kwitang I No. 11, Kel.Kwitang Jakarta Pusat</p>
        <p>0237-388282</p>
        <p>PTGayuWicaksono@gmail.com</p>
      </div>
    </div>
    <div class="nav-menu">
      <a href="#">Beranda</a>
      <a href="#produk">Produk</a>
      <a href="#postingan">Postingan</a>
      <a href="Login.php" class="login-btn">Login</a>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <img src="img/Wall.jpg" alt="Gambar" class="hero-img" />
    <div class="hero-overlay">
      <h2>PT GAYU WICAKSONO</h2>
      <p>Selamat datang di website resmi PT Gayu Wicaksono</p>
    </div>
  </section>

  <!-- PRODUK SECTION -->
  <section id="produk" class="product-section">
    <h2>Produk Terbaru</h2>
    <?php
include 'koneksi.php';

// Query ambil produk (IDProduk, Nama_Produk, Satuan_Harga)
$query = "SELECT * FROM produk ORDER BY IDProduk DESC LIMIT 10";
$result = mysqli_query($conn, $query);

// Array mapping gambar manual, key = IDProduk
$gambarProduk = [
  12001 => 'img/produk/gradenza.jpg',
  12002 => 'img/produk/nakaz.jpg',
  12003 => 'img/produk/wall.jpg',
  12004 => 'img/produk/mejakerja.png',
  12005 => 'img/produk/meja.jpg',
  // tambah sesuai IDProduk di database kamu
];
?>

<div class="product-grid">
  <?php
  if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
      $id = $row['IDProduk'];

      // Tentukan gambar berdasar mapping
      if (isset($gambarProduk[$id]) && file_exists($gambarProduk[$id])) {
        $gambar = $gambarProduk[$id];
      } else {
        $gambar = 'img/produk/default.jpg'; // fallback gambar
      }

      $harga = number_format($row['Satuan_Harga'], 0, ',', '.');
      ?>
      <div class="product-card">
        <img src="<?php echo htmlspecialchars($gambar); ?>" alt="<?php echo htmlspecialchars($row['Nama_Produk']); ?>" />
        <div class="card-body">
          <h4><?php echo htmlspecialchars($row['Nama_Produk']); ?></h4>
          <p>Rp <?php echo $harga; ?></p>
        </div>
      </div>
      <?php
    }
  } else {
    echo "<p style='text-align:center; width: 100%;'>Tidak ada produk tersedia.</p>";
  }
  ?>
</div>

  </section>

  <!-- POSTINGAN SECTION -->
  <section id="postingan" class="postingan-section">
    <h2>Postingan Terbaru</h2>

    <div class="postingan-list">
      <article class="postingan-item">
        <h3>Inovasi Produk Baru PT Gayu Wicaksono</h3>
        <p>Kami dengan bangga memperkenalkan lini produk terbaru kami yang menggabungkan desain modern dan kualitas terbaik untuk kebutuhan Anda.</p>
        <time datetime="2025-05-25">25 Mei 2025</time>
      </article>

      <article class="postingan-item">
        <h3>Peningkatan Layanan Pelanggan</h3>
        <p>PT Gayu Wicaksono terus berkomitmen meningkatkan pelayanan agar pelanggan mendapatkan pengalaman terbaik saat bertransaksi dengan kami.</p>
        <time datetime="2025-05-15">15 Mei 2025</time>
      </article>

      <article class="postingan-item">
        <h3>Partisipasi di Pameran Industri 2025</h3>
        <p>Kami akan hadir di Pameran Industri Kebumen 2025, menampilkan produk unggulan dan solusi inovatif untuk kebutuhan industri Anda.</p>
        <time datetime="2025-05-01">1 Mei 2025</time>
      </article>
    </div>
  </section>

</body>
</html>

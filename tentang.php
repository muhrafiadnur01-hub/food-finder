<?php
// Masukkan file koneksi
include 'config.php';

session_start();

$logged_in = isset($_SESSION['nama_pengguna']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak</title>
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="tentang.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
      <div class="nav-container">
        <div class="logo">FoodFinder</div>
          <div class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="index.php">Rekomendasi</a>
            <a href="#">Tentang</a>
            <a href="kontak.php">Kontak</a>
            <?php if ($logged_in): ?>
            <!-- Jika sudah login -->
            <button class="nav-btn"><?php echo htmlspecialchars($_SESSION['nama_pengguna']); ?></button>
            <a href="logout.php" class="logout-btn">Logout</a>
            <a href="upload-toko.php">Upload Toko</a>
            <?php else: ?>
            <!-- Jika belum login -->
            <button class="nav-btn" onclick="window.location.href='login.php'">Login</button>
            <?php endif; ?>

          </div>
        </div>
    </nav>

    <!-- kelas section  -->
    <section class="hero">
            <img src="tentang.png" alt="Orang dengan makanan" class="hero-image">
        </section>
        <section class="about">
          <section class="brand">
            <h2>FoodFinder</h2>
            <img src="logo.jpg" alt="Logo FoodFinder">
          </section>

            <p>
                Platform digital yang memberikan pengalaman baru bagi pelanggan dalam menemukan tempat makan terbaik di sekitarmu. FoodFinder ini didukung oleh ekosistem digital terintegrasi yang memudahkan pengguna menemukan tempat makanan terbaik.
            </p>
        </section>

    <!-- footer -->

    <footer class="footer">
      <div class="footer-container">
        <div class="footer-section">
          <h4>Tentang FoodFinder</h4>
          <p>
            Temukan rekomendasi tempat makan terbaik berdasarkan rating dan
            ulasan pengguna.
          </p>
        </div>
        <div class="footer-section">
          <h4>Kategori</h4>
          <ul>
            <li>Restoran</li>
            <li>Cafe</li>
            <li>Street Food</li>
            <li>Fast Food</li>
          </ul>
        </div>
        <div class="footer-section">
          <h4>Bantuan</h4>
          <ul>
            <li>Cara Penggunaan</li>
            <li>FAQ</li>
            <li>Hubungi Kami</li>
            <li>Kebijakan Privasi</li>
          </ul>
        </div>
        <div class="footer-section">
          <h4>Ikuti Kami</h4>
          <div class="social-links">
            <a href="#"><i class="fab fa-facebook"></i> Facebook</a>
            <a href="#"><i class="fab fa-twitter"></i> Twitter</a>
            <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
          </div>
        </div>
      </div>
    </footer>
</body>
</html>
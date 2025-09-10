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
    <title>Hubungi Kami - FoodFinder</title>
    <link rel="stylesheet" href="kontak.css">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
      <div class="nav-container">
        <div class="logo">FoodFinder</div>
          <div class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="index.php">Rekomendasi</a>
            <a href="tentang.php">Tentang</a>
            <a href="#">Kontak</a>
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

    <!-- Header hanya berupa gambar -->
    <header class="hero"></header>

    <!-- Section Kontak -->
    <section class="contact-section">
        <div class="contact-card">
            <i class="fas fa-envelope"></i>
            <h3>Email</h3>
            <p>FoodFinder@gmail.com</p>
        </div>
        <div class="contact-card">
            <i class="fab fa-whatsapp"></i>
            <h3>Whatsapp</h3>
            <p>(+62) 821 8740 9206</p>
        </div>
        <div class="contact-card">
            <i class="fas fa-phone"></i>
            <h3>Telepon</h3>
            <p>(+62) 821 8740 9285</p>
        </div>
    </section>

    <!-- footer  -->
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

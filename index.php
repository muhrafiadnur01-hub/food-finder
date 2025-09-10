<?php
// Masukkan file koneksi
include 'config.php';

session_start();

$logged_in = isset($_SESSION['nama_pengguna']);
// Inisialisasi query pencarian
$search_query = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);  // Menghindari SQL injection
    $search_query = "WHERE nama LIKE '%$search%'";
}
// Query untuk mengambil data warung berdasarkan pencarian
$query = "SELECT * FROM warung $search_query";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FoodFinder - Rekomendasi Tempat Makan</title>
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
      rel="stylesheet"
    />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar">
      <div class="nav-container">
        <div class="logo">FoodFinder</div>
          <div class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="Rekomendasi.php">Rekomendasi</a>
            <a href="tentang.php">Tentang</a>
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

    <!-- Hero Section -->
    <div class="hero">
      <div class="hero-content">
        <h1>Temukan Tempat Makan Terbaik di Sekitarmu</h1>
          <form method="GET" action="">
            <div class="search-container">
              <i class="fas fa-search search-icon"></i>
              <input
                type="text"
                class="search-input"
                placeholder="Cari restoran, masakan, atau lokasi..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                name="search"
              />
            </div>
          </form>
      </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
      <div class="filter-container">
        <button class="filter-btn active">
          <i class="fas fa-filter"></i> Filter
        </button>
        <button
          class="filter-btn"
          onclick="window.location.href='rating_tertinggi.php'">Rating Tertinggi
        </button>
        <div class="filter-dropdown dropdown">
          <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            Kategori
          </button>
          <ul class="dropdown-menu dropdown-menu">
            <li><a class="dropdown-item active" href="seafood.php">Seafood</a></li>
            <li><a class="dropdown-item" href="makanan-khas.php">Makanan Khas</a></li>
            <li><a class="dropdown-item" href="hidangan-nasi.php">Hidangan Nasi</a></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Restaurant List -->
    <section class="restaurant-section">
      <h2 class="section-title">Home</h2>
      <div class="restaurant-grid">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
              $id_warung = $row['id'];
              $query_rating = "SELECT AVG(rating) AS rata_rata_rating FROM ulasan WHERE id_warung = $id_warung";
              $result_rating = mysqli_query($conn, $query_rating);
              $rata_rata_rating = 0;

              if ($result_rating && mysqli_num_rows($result_rating) > 0) {
                $row_rating = mysqli_fetch_assoc($result_rating);
                $rata_rata_rating = $row_rating['rata_rata_rating'] ?? 0;
              }

                $qry = "SELECT * FROM ulasan WHERE id_warung = $id_warung";
                $result_ulasan = mysqli_query($conn, $qry);
                $jumlah_ulasan = mysqli_num_rows($result_ulasan);
          ?>
        <!-- Restaurant Card 1 -->
        <div class="restaurant-card">
                <img src="<?php echo 'img/' . $row['gambar'];?>">
          <div class="restaurant-info">
            <div class="restaurant-header">
              <h3
                class="restaurant-name"
                onclick="window.location.href='warung-nasi-goreng-pak-ali.php?id=<?php echo $row['id']; ?>'"
              >
              <?php echo $row['nama'];?>
              </h3>
              <div class="rating"><i class="fas fa-star"></i><?php echo number_format($rata_rata_rating, 1) ?: '0.0'; ?></div>
            </div>
            <div class="restaurant-meta">Indonesia • $$ • <?php echo $jumlah_ulasan?></div>
            <div class="restaurant-details">
              <div class="detail-item">
                <i class="fas fa-map-marker-alt"></i>
                <span><?php echo $row['lokasi'];?></span>
              </div>
              <div class="detail-item">
                <i class="far fa-clock"></i>
                <span><?php echo $row['waktu_buka'];?></span>
                <span>-<?php echo $row['waktu_tutup'];?></span>
              </div>
              <div class="detail-item">
                <i class="fas fa-phone"></i>
                <span><?php echo $row['nomor_telepon'];?></span>
              </div>
            </div>
          </div>
          
        </div>
        <?php
            }
        } else {
            echo "<p>Tidak ada data ditemukan.</p>";
        }
        ?>
      </div>
    </section>

    <!-- Footer -->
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

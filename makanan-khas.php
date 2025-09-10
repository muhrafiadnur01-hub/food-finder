<?php
// Masukkan file koneksi
include 'config.php';

session_start();

$logged_in = isset($_SESSION['nama_pengguna']);

// Ambil parameter kategori_id dari URL, default ke 1 (Seafood) jika tidak ada parameter
$kategori_id = isset($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : 2;

// Query hanya untuk mengambil warung berdasarkan kategori
$query = "SELECT * FROM warung WHERE kategori_id = $kategori_id";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FoodFinder - Kategori Warung</title>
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
            <div class="search-container">
            <i class="fas fa-search search-icon"></i>
            <input
                type="text"
                class="search-input"
                placeholder="Cari restoran, masakan, atau lokasi..."
            />
            </div>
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
        <h2 class="section-title">Makanan Khas</h2>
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
            <!-- Restaurant Card -->
            <div class="restaurant-card">
                <img src="<?php echo 'img/' . $row['gambar']; ?>">
                <div class="restaurant-info">
                    <div class="restaurant-header">
                        <h3
                            class="restaurant-name"
                            onclick="window.location.href='warung-nasi-goreng-pak-ali.php?id=<?php echo $row['id']; ?>'"
                        >
                            <?php echo $row['nama']; ?>
                        </h3>
                        <div class="rating"><i class="fas fa-star"></i><?php echo number_format($rata_rata_rating, 1) ?: '0.0'; ?></div>
                    </div>
                    <div class="restaurant-meta">Indonesia • $$ • <?php echo $jumlah_ulasan; ?> ulasan</div>
                    <div class="restaurant-details">
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?php echo $row['lokasi']; ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="far fa-clock"></i>
                            <span><?php echo $row['waktu_buka']; ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-phone"></i>
                            <span><?php echo $row['nomor_telepon']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<p>Tidak ada data ditemukan untuk kategori ini.</p>";
            }
            ?>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

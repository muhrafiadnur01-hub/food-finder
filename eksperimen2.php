<?php
// Masukkan file koneksi
include 'config.php';

session_start();

$logged_in = isset($_SESSION['nama_pengguna']);

$rata_rata_rating = 0;
$error = '';
$success = '';

$id_warung = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Jika ID tidak valid, tampilkan pesan error
if ($id_warung <= 0) {
    die("ID warung tidak valid.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $ulasan = mysqli_real_escape_string($conn, $_POST['ulasan']);
    $nama_pengguna = isset($_SESSION['nama_pengguna']) ? $_SESSION['nama_pengguna'] : 'Anonym';

    // Validasi input
    if (empty($rating) || empty($ulasan)) {
        $error = "Semua bidang wajib diisi!";
    } else {
        // Masukkan ulasan ke database
        $query_insert = "INSERT INTO ulasan (id_warung, rating, ulasan, nama_pengguna, tanggal) 
                         VALUES ('$id_warung', '$rating', '$ulasan', '$nama_pengguna', NOW())";
        if (mysqli_query($conn, $query_insert)) {
            header("location: warung-nasi-goreng-pak-ali.php?id=$id_warung");
            exit;
        } else {
            $error = "Terjadi kesalahan saat menambahkan ulasan.";
        }
    }
}

// Query untuk mengambil informasi warung
$query = "SELECT nama, deskripsi, lokasi, waktu_buka, nomor_telepon, pelayanan, pengiriman FROM warung WHERE id = $id_warung";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) <= 0) {
    die("Data warung tidak ditemukan.");
}

// Query untuk menghitung rata-rata rating
$query_rating = "SELECT AVG(rating) AS rata_rata_rating FROM ulasan WHERE id_warung = $id_warung";
$result_rating = mysqli_query($conn, $query_rating);

if ($result_rating && mysqli_num_rows($result_rating) > 0) {
    $row_rating = mysqli_fetch_assoc($result_rating);
    $rata_rata_rating = $row_rating['rata_rata_rating'] ?? 0;
}

$qry = "SELECT * FROM ulasan WHERE id_warung = $id_warung";
$result_ulasan = mysqli_query($conn, $qry);
$jumlah_ulasan = mysqli_num_rows($result_ulasan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Warung Nasi Goreng Pak Ali - FoodFinder</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="warung-nasi-goreng-pak-ali.css" />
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
                    <button class="nav-btn"><?php echo htmlspecialchars($_SESSION['nama_pengguna']); ?></button>
                    <a href="logout.php" class="logout-btn">Logout</a>
                    <a href="upload-toko.php">Upload Toko</a>
                <?php else: ?>
                    <button class="nav-btn" onclick="window.location.href='login.php'">Login</button>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Restaurant Header -->
        <div class="restaurant-header">
            <div class="restaurant-title">
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <h1><?php echo $row['nama']; ?></h1>
                        <div class="restaurant-meta">
                            Indonesia • $$ • <i class="fas fa-map-marker-alt"></i> <?php echo $row['lokasi']; ?>
                        </div>
                    </div>
                    <div class="rating-box">
                        <div class="rating-large"><?php echo number_format($rata_rata_rating, 1) ?: '0.0'; ?></div>
                        <div class="star-rating">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= floor($rata_rata_rating)
                                    ? '<i class="fas fa-star"></i>'
                                    : '<i class="far fa-star"></i>';
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Description Section -->
                <section class="section">
                    <h2>Tentang Warung</h2>
                    <p><?php echo $row['deskripsi']; ?></p>

                    <div class="details-grid">
                        <div class="detail-item">
                            <i class="far fa-clock"></i>
                            <span><?php echo $row['waktu_buka']; ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-phone"></i>
                            <span><?php echo $row['nomor_telepon']; ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-utensils"></i>
                            <span><?php echo $row['pelayanan']; ?></span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-motorcycle"></i>
                            <span><?php echo $row['pengiriman']; ?></span>
                        </div>
                    </div>
                </section>

                <!-- Reviews Section -->
                <section class="section">
                    <h2>Ulasan (<?php echo $jumlah_ulasan; ?>)</h2>

                    <!-- Formulir untuk Input Ulasan -->
                    <div class="review-form">
                        <h3>Tulis Ulasan Anda</h3>
                        <?php if ($error) echo "<p style='color: red;'>$error</p>"; ?>
                        <?php if ($success) echo "<p style='color: green;'>$success</p>"; ?>
                        <form method="POST" action="warung-nasi-goreng-pak-ali.php?id=<?php echo $id_warung; ?>">
                            <div class="form-group">
                                <label for="rating">Rating Anda:</label>
                                <div class="star-rating">
                                    <input type="radio" id="star5" name="rating" value="5" required><label for="star5" class="star">&#9733;</label>
                                    <input type="radio" id="star4" name="rating" value="4"><label for="star4" class="star">&#9733;</label>
                                    <input type="radio" id="star3" name="rating" value="3"><label for="star3" class="star">&#9733;</label>
                                    <input type="radio" id="star2" name="rating" value="2"><label for="star2" class="star">&#9733;</label>
                                    <input type="radio" id="star1" name="rating" value="1"><label for="star1" class="star">&#9733;</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="ulasan">Ulasan Anda:</label>
                                <textarea id="ulasan" name="ulasan" rows="4" placeholder="Bagikan pengalaman Anda..." required></textarea>
                            </div>
                            <button type="submit" class="submit-btn">Kirim Ulasan</button>
                        </form>
                    </div>

                    <!-- Daftar Ulasan -->
                    <div class="review-list">
                        <?php
                        // Ambil ulasan dari database
                        $query_reviews = "SELECT * FROM ulasan WHERE id_warung = $id_warung ORDER BY tanggal DESC";
                        $result_reviews = mysqli_query($conn, $query_reviews);

                        if ($result_reviews && mysqli_num_rows($result_reviews) > 0):
                            while ($review = mysqli_fetch_assoc($result_reviews)):
                                echo "<div class='review-item'>";
                                echo "<div class='review-header'>";
                                echo "<span class='reviewer-name'>" . htmlspecialchars($review['nama_pengguna']) . "</span>";
                                echo "<span class='review-date'>" . date('d M Y', strtotime($review['tanggal'])) . "</span>";
                                echo "</div>";
                                echo "<div class='review-rating'>";
                                for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= $review['rating']
                                        ? '<i class="fas fa-star"></i>'
                                        : '<i class="far fa-star"></i>';
                                }
                                echo "</div>";
                                echo "<p class='review-text'>" . htmlspecialchars($review['ulasan']) . "</p>";
                                echo "</div>";
                            endwhile;
                        else:
                            echo "<p>Belum ada ulasan.</p>";
                        endif;
                        ?>
                    </div>
                </section>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
</body>
</html>

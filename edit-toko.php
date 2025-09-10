<?php
// Masukkan file koneksi
include 'config.php';

$message = "";

// Pastikan ID ada dalam URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid. <a href='index.php'>Kembali</a>");
}

$id = intval($_GET['id']);

// Ambil data toko berdasarkan ID
$query = "SELECT * FROM warung WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) < 1) {
    die("Data tidak ditemukan. <a href='index.php'>Kembali</a>");
}

$row = mysqli_fetch_assoc($result);

// Proses update data jika form dikirimkan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $waktu_buka = mysqli_real_escape_string($conn, $_POST['waktu_buka']);
    $waktu_tutup = mysqli_real_escape_string($conn, $_POST['waktu_tutup']);
    $nomor_telepon = mysqli_real_escape_string($conn, $_POST['nomor_telepon']);
    $pelayanan = mysqli_real_escape_string($conn, $_POST['pelayanan']);
    $pengiriman = mysqli_real_escape_string($conn, $_POST['pengiriman']);
    $kategori_id = intval($_POST['kategori_id']);

    // Cek apakah ada file gambar baru yang diunggah
    if (!empty($_FILES['gambar']['name'])) {
        $target_dir = "img/";
        $gambar_name = basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validasi file gambar
        if ($_FILES["gambar"]["size"] > 2000000) {
            echo "Ukuran file terlalu besar.";
        } elseif (!in_array($imageFileType, ['jpg', 'jpeg', 'png'])) {
            echo "Hanya file JPG, JPEG, dan PNG yang diperbolehkan.";
        } else {
            // Hapus gambar lama jika ada
            if (!empty($row['gambar']) && file_exists("img/" . $row['gambar'])) {
                unlink("img/" . $row['gambar']);
            }
            move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
            $gambar = $gambar_name;
        }
    } else {
        $gambar = $row['gambar']; // Jika tidak ada gambar baru, gunakan yang lama
    }

    // Update data toko
    $update_query = "UPDATE warung SET 
        nama = '$nama',
        lokasi = '$lokasi',
        waktu_buka = '$waktu_buka',
        waktu_tutup = '$waktu_tutup',
        nomor_telepon = '$nomor_telepon',
        pelayanan = '$pelayanan',
        pengiriman = '$pengiriman',
        kategori_id = $kategori_id,
        gambar = '$gambar'
        WHERE id = $id";

    if (mysqli_query($conn, $update_query)) {
        $message = "<p>Data berhasil diperbarui. <a href='eksperimen1.php'>Kembali</a></p>";
    } else {
        $message = "<p>Gagal memperbarui data: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Toko</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="container">
        <h1>Edit Data Toko</h1>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Toko:</label>
                <input type="text" name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>" required>
            </div>
            <div class="form-group">
                <label>Gambar:</label>
                <input type="file" name="gambar">
                <p>Gambar saat ini: <img src="img/<?php echo htmlspecialchars($row['gambar']); ?>" alt="Gambar Toko" width="100"></p>
            </div>
            <div class="form-group">
                <label>Lokasi:</label>
                <input type="text" name="lokasi" value="<?php echo htmlspecialchars($row['lokasi']); ?>" required>
            </div>
            <div class="form-group">
                <label>Waktu Buka:</label>
                <input type="time" name="waktu_buka" value="<?php echo htmlspecialchars($row['waktu_buka']); ?>" required>
            </div>
            <div class="form-group">
                <label>Waktu Tutup:</label>
                <input type="time" name="waktu_tutup" value="<?php echo htmlspecialchars($row['waktu_tutup']); ?>" required>
            </div>
            <div class="form-group">
                <label>Nomor Telepon:</label>
                <input type="tel" name="nomor_telepon" value="<?php echo htmlspecialchars($row['nomor_telepon']); ?>" required>
            </div>
            <div class="form-group">
                <label>Pelayanan:</label>
                <input type="text" name="pelayanan" value="<?php echo htmlspecialchars($row['pelayanan']); ?>" required>
            </div>
            <div class="form-group">
                <label>Pengiriman:</label>
                <input type="text" name="pengiriman" value="<?php echo htmlspecialchars($row['pengiriman']); ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori:</label>
                <select name="kategori_id" required>
                    <option value="1" <?php if ($row['kategori_id'] == 1) echo 'selected'; ?>>Seafood</option>
                    <option value="2" <?php if ($row['kategori_id'] == 2) echo 'selected'; ?>>Makanan Khas</option>
                    <option value="3" <?php if ($row['kategori_id'] == 3) echo 'selected'; ?>>Hidangan Nasi</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit">Simpan Perubahan</button>
            </div>

            <!-- Tempat untuk pesan notifikasi -->
            <div class="form-group">
                <?php echo $message; ?>
            </div>
        </form>
    </div>
</body>
</html>

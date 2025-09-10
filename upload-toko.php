<?php
// Konfigurasi koneksi ke database
include 'config.php';

// Variabel untuk menyimpan pesan notifikasi
$message = "";


session_start();

// Periksa apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    // Jika belum login, redirect ke halaman login-admin.php
    header('Location: login.php');
    exit();
}

// Proses penyimpanan data jika form dikirimkan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $waktu_buka = mysqli_real_escape_string($conn, $_POST['waktu_buka']);
    $waktu_tutup = mysqli_real_escape_string($conn, $_POST['waktu_tutup']);
    $nomor_telepon = mysqli_real_escape_string($conn, $_POST['nomor_telepon']);
    $pelayanan = mysqli_real_escape_string($conn, $_POST['pelayanan']);
    $pengiriman = mysqli_real_escape_string($conn, $_POST['pengiriman']);
    $kategori_id = intval($_POST['kategori_id']);

    // Upload file gambar
    $target_dir = "img/"; // Folder tempat menyimpan gambar
    $gambar_name = basename($_FILES["gambar"]["name"]);
    $target_file = $target_dir . $gambar_name;
    $uploadOk = 1;

    // Validasi file gambar
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $check = getimagesize($_FILES["gambar"]["tmp_name"]);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        $message = "<p class='error'>File yang diupload bukan gambar.</p>";
        $uploadOk = 0;
    }

    if ($_FILES["gambar"]["size"] > 2000000) {
        $message = "<p class='error'>Ukuran file terlalu besar.</p>";
        $uploadOk = 0;
    }

    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png'])) {
        $message = "<p class='error'>Hanya file JPG, JPEG, dan PNG yang diperbolehkan.</p>";
        $uploadOk = 0;
    }

    // Upload dan simpan data ke database jika validasi berhasil
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $query = "INSERT INTO warung 
                (nama, gambar, deskripsi, lokasi, waktu_buka, waktu_tutup, nomor_telepon, pelayanan, pengiriman, kategori_id) 
                VALUES 
                ('$nama', '$gambar_name', '$deskripsi', '$lokasi', '$waktu_buka','$waktu_tutup', '$nomor_telepon', '$pelayanan', '$pengiriman', $kategori_id)";
            
            if (mysqli_query($conn, $query)) {
                $message = "<p class='success'>Data berhasil disimpan. <a href='index.php'>Kembali</a></p>";
            } else {
                $message = "<p class='error'>Terjadi kesalahan: " . mysqli_error($conn) . "</p>";
            }
        } else {
            $message = "<p class='error'>Terjadi kesalahan saat mengupload file.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Input Data Warung</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="container">
        <h1>Input Data Warung</h1>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama">Nama Warung:</label>
                <input type="text" id="nama" name="nama" required>
            </div>

            <div class="form-group">
                <label for="gambar">Gambar:</label>
                <input type="file" id="gambar" name="gambar" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi:</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi:</label>
                <input type="text" id="lokasi" name="lokasi" required>
            </div>

            <div class="form-group">
                <label for="waktu_buka">Waktu Buka:</label>
                <input type="time" id="waktu_buka" name="waktu_buka" required>
            </div>

            <div class="form-group">
                <label for="waktu_tutup">Waktu Tutup:</label>
                <input type="time" id="waktu_tutup" name="waktu_tutup" required>
            </div>

            <div class="form-group">
                <label for="nomor_telepon">Nomor Telepon:</label>
                <input type="tel" id="nomor_telepon" name="nomor_telepon" required>
            </div>

            <div class="form-group">
                <label for="pelayanan">Pelayanan:</label>
                <input type="text" id="pelayanan" name="pelayanan" required>
            </div>

            <div class="form-group">
                <label for="pengiriman">Pengiriman:</label>
                <input type="text" id="pengiriman" name="pengiriman" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori:</label>
                <select name="kategori_id" id="kategori" required>
                    <option value="1">Seafood</option>
                    <option value="2">Makanan Khas</option>
                    <option value="3">Hidangan Nasi</option>
                </select>
            </div>

            <div class="form-group">
                <button type="submit">Upload Warung</button>
            </div>

            <!-- Tempat untuk pesan notifikasi -->
            <div class="form-group">
                <?php echo $message; ?>
            </div>
        </form>
    </div>
</body>
</html>

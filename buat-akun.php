<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFinder - Daftar</title>
    <link rel="stylesheet" href="buat-akun.css">
</head>
<body>
    <div class="container">
        <div class="register-section">
            <a href="index.php" class="back-link">Kembali</a>
            <h1 class="title">FoodFinder</h1>
            <h2>Buat Akun Anda</h2>
            <?php
            $message ="";
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                include 'config.php'; // Pastikan file ini berisi koneksi ke database

              

                $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
                $nama_pengguna = mysqli_real_escape_string($conn, $_POST['nama_pengguna']);
                $email = mysqli_real_escape_string($conn, $_POST['email']);
                $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Enkripsi password

                $sql = "INSERT INTO user (nama_lengkap, nama_pengguna, email, password) 
                        VALUES ('$nama_lengkap', '$nama_pengguna', '$email', '$password')";

                if (mysqli_query($conn, $sql)) {
                    $message = "<p class='success'>Akun berhasil dibuat. <a href='login.php'>Masuk di sini</a></p>";
                } else {
                    $message = "<p class='error'>Gagal mendaftar: " . mysqli_error($conn) . "</p>";
                }

                mysqli_close($conn);
            }
            ?>
            <form action="" method="POST">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap anda" required>
                <label>Nama Pengguna</label>
                <input type="text" name="nama_pengguna" placeholder="Masukkan nama pengguna anda" required>
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email anda" required>
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password anda" required>
                <button type="submit">Daftar</button>
            </form>
            <div class="form-group">
                <?php echo $message; ?>
            </div>
            <p class="login-link">
                Sudah memiliki akun? <a href="login.php">Masuk disini</a>
            </p>
        </div>
        <div class="image-section">
            <img src="nasi-goreng.jpg" alt="Nasi goreng dengan telur mata sapi">
        </div>
    </div>
</body>
</html>

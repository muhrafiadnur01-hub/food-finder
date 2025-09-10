<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFinder - Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
        <div class="login-section">
            <a href="index.php" class="back-link">Kembali</a>
            <h1 class="title">FoodFinder</h1>
            <h2>Log in</h2>
            <?php
            session_start(); // Memulai sesi untuk login
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                include 'config.php'; // Koneksi ke database

                $email = mysqli_real_escape_string($conn, $_POST['email']);
                $password = $_POST['password'];

                // Cari pengguna berdasarkan email
                $query = "SELECT * FROM user WHERE email = '$email'";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    $user = mysqli_fetch_assoc($result);

                    // Verifikasi password
                    if (password_verify($password, $user['password'])) {
                        // Simpan informasi login ke sesi
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['nama_pengguna'] = $user['nama_pengguna'];

                        // Redirect berdasarkan level
                        
                            header('Location: index.php');
                        
                    } else {
                        echo "<p class='error-message'>Password salah.</p>";
                    }
                } else {
                    echo "<p class='error-message'>Email tidak ditemukan.</p>";
                }

                mysqli_close($conn);
            }
            ?>
            <form action="" method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <p class="register-link">
                Belum memiliki akun? <a href="buat-akun.php">Daftar disini</a>
            </p>
        </div>
        <div class="image-section">
            <img src="nasi-goreng.jpg" alt="Nasi goreng with fried egg">
        </div>
    </div>
</body>
</html>

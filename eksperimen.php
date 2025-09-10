<?php
// Masukkan file koneksi
include 'config.php';

// Query hanya untuk mengambil nama dan gambar
$query = "SELECT nama, deskripsi, gambar FROM warung ";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Warung</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .warung {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            width: 200px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .warung img {
            max-width: 100%;
            border-radius: 8px;
        }
        .warung h2 {
            font-size: 18px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h1>Daftar Warung</h1>
    <div class="container">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="warung">
                    <h2>Ini adalah namanya : <?php echo $row['nama'];?></h2>
                    <h6>Ini adalah deskripsinya: <?php echo $row['deskripsi']?><h6>
                    <img src="<?php echo 'img/' . $row['gambar'];?>">
                </div>
            <?php
            }
        } else {
            echo "<p>Tidak ada data ditemukan.</p>";
        }
        ?>
    </div>
</body>
</html>
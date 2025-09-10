<?php
include 'config.php';

session_start();  // Pastikan session dimulai
if (!isset($_SESSION['id'])) {
    // Jika tidak ada sesi id, arahkan ke halaman login
    header("Location: login-admin.php");
    exit;
}
// Halaman edit toko dapat dilanjutkan di bawah ini

// Ambil data warung dari database
$query = "SELECT id, nama FROM warung";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="eksperimen1.css">
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
      rel="stylesheet"
    />
    <title>Daftar Warung</title>
</head>
<body>
    <div class="logout">
        <a href="logout-admin.php">Logout</a>
    </div>
    <h1 class="judul">FoodFinder</h1>
    <h1 class="daftar-warung">Daftar Warung</h1>
    <table border="0">
        <thead>
            <tr>
                <th>Nama Warung</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
            // Looping data warung
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td>
                        <a href="edit-toko.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                        <a href="hapus-warung.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>
</html>

<?php
// Sertakan file konfigurasi database
include 'config.php';

// Periksa apakah parameter id ada di URL
if (isset($_GET['id'])) {
    // Validasi dan sanitasi input id
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    if ($id) {
        // Mulai transaksi untuk menjaga konsistensi data
        mysqli_begin_transaction($conn);

        try {
            // Hapus data terkait di tabel ulasan (jika relasi ada)
            $delete_reviews_query = "DELETE FROM ulasan WHERE id_warung = ?";
            $stmt = mysqli_prepare($conn, $delete_reviews_query);
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);

            // Hapus data di tabel warung
            $delete_warung_query = "DELETE FROM warung WHERE id = ?";
            $stmt = mysqli_prepare($conn, $delete_warung_query);
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);

            // Komit transaksi jika semua berhasil
            mysqli_commit($conn);

            // Redirect kembali ke halaman daftar warung
            header('Location: eksperimen1.php');
            exit();
        } catch (Exception $e) {
            // Rollback transaksi jika terjadi kesalahan
            mysqli_rollback($conn);

            // Tampilkan pesan error
            echo "Error: " . $e->getMessage();
        }
    } else {
        // Jika id tidak valid, redirect ke halaman daftar warung
        header('Location: eksperimen1.php');
        exit();
    }
} else {
    // Jika parameter id tidak ada, redirect ke halaman daftar warung
    header('Location: eksperimen1.php');
    exit();
}
?>

<?php
session_start(); // Memulai sesi
session_unset(); // Menghapus semua variabel sesi
session_destroy(); // Menghancurkan sesi
header('Location: eksperimen1.php'); // Redirect ke halaman login
exit();
?>

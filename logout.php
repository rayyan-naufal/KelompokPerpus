<?php
session_start(); // Memulai sesi (wajib sebelum menghapus sesi)
session_destroy(); // Menghapus semua data sesi (logout)
header("Location: login.php"); // Mengalihkan kembali ke halaman login
exit;
?>

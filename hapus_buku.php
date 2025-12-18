<?php
session_start();
// Cek Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'includes/koneksi.php';

// Pastikan ID dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Query Hapus Buku
    $query = "DELETE FROM buku WHERE id_buku = $id";
    
    if ($koneksi->query($query) === TRUE) {
        // Redirect jika sukses
        header("Location: buku.php");
        exit; // Keep this exit for proper redirection
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error; // Changed error message
    }
} else {
    header("Location: buku.php");
    exit;
}
?>

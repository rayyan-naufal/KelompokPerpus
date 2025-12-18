<?php
session_start();
// Cek otoritas login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'includes/koneksi.php';

// Pastikan ada parameter ID yang dikirim
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Query hapus data berdasarkan ID
    $query = "DELETE FROM anggota WHERE id_anggota = $id";
    
    if ($koneksi->query($query) === TRUE) {
        // Jika berhasil, redirect kembali ke anggota.php
        header("Location: anggota.php");
        exit;
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }
} else {
    // Jika tidak ada ID, kembalikan ke halaman utama
    header("Location: anggota.php");
    exit;
}
?>

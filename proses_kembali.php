<?php
session_start();
// Cek Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'includes/koneksi.php';

// Pastikan parameter ID, Denda ada di URL
if (isset($_GET['id']) && isset($_GET['denda'])) {
    $id_pinjam = $_GET['id'];
    $denda = $_GET['denda'];
    $tgl_kembali_real = date('Y-m-d'); // Tanggal hari ini

    // 1. Ambil ID Buku dari transaksi untuk update stok nanti
    $sql_cek = "SELECT id_buku FROM peminjaman WHERE id_pinjam = $id_pinjam";
    $result = $koneksi->query($sql_cek);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id_buku = $row['id_buku'];

        // 2. Update status transaksi menjadi 'Kembali'
        // Simpan tanggal dikembalikan dan denda akhir
        $sql_update = "UPDATE peminjaman SET 
                        status = 'Kembali', 
                        tgl_dikembalikan = '$tgl_kembali_real',
                        denda = $denda
                       WHERE id_pinjam = $id_pinjam";
        
        if ($koneksi->query($sql_update) === TRUE) {
            // 3. Kembalikan stok buku (+1) karena buku sudah balik
            $koneksi->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = $id_buku");

            header("Location: transaksi.php"); // Sukses, kembali ke list
            exit;
        } else {
            echo "Error: " . $koneksi->error;
        }
    } else {
        // Jika id_pinjam tidak ditemukan
        header("Location: transaksi.php");
        exit;
    }
} else {
    header("Location: transaksi.php");
    exit;
}
?>

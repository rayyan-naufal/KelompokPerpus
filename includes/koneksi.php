<?php
// --- Konfigurasi Database ---
// Nama host server database (biasanya localhost)
$host = "localhost"; 
// Username database (default XAMPP adalah root)
$user = "root"; 
// Password database (default XAMPP kosong)
$pass = ""; 
// Nama database yang akan digunakan
$db   = "perpustakaan";

// --- Membuat Koneksi ---
// Menggunakan MySQLi untuk menghubungkan PHP dengan MySQL
$koneksi = new mysqli($host, $user, $pass, $db);

// --- Cek Koneksi ---
// Jika terjadi error saat koneksi, tampilkan pesan error dan hentikan script
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>

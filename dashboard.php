<?php
session_start(); // Memulai sesi
// Cek apakah user sudah login, jika belum kembalikan ke login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'includes/koneksi.php'; // Hubungkan database
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css?v=1765975162">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="header-banner">
        <h1>Dashboard</h1>
        <p>Selamat Datang, <strong><?php echo $_SESSION['username']; ?></strong>! Kelola perpustakaan dengan mudah.</p>
    </div>

    <div class="dashboard-cards">
        
        <!-- Card Anggota -->
        <a href="anggota.php" style="text-decoration: none; color: inherit;">
        <div class="d-card" style="border-left-color: #4e73df;">
            <div class="d-card-icon" style="color: #4e73df;">👥</div>
            <div class="d-card-info">
                <h3>Anggota</h3>
                <?php
                $sql = "SELECT count(*) as total FROM anggota";
                $res = $koneksi->query($sql)->fetch_assoc();
                echo "<h2>".$res['total']."</h2>";
                ?>
            </div>
        </div>
        </a>

        <!-- Card Buku -->
        <a href="buku.php" style="text-decoration: none; color: inherit;">
        <div class="d-card" style="border-left-color: #1cc88a;">
            <div class="d-card-icon" style="color: #1cc88a;">📚</div>
            <div class="d-card-info">
                <h3>Total Buku</h3>
                <?php
                $sql = "SELECT count(*) as total FROM buku";
                $res = $koneksi->query($sql)->fetch_assoc();
                echo "<h2>".$res['total']."</h2>";
                ?>
            </div>
        </div>
        </a>

        <!-- Card Peminjaman -->
        <a href="transaksi.php" style="text-decoration: none; color: inherit;">
        <div class="d-card" style="border-left-color: #f6c23e;">
            <div class="d-card-icon" style="color: #f6c23e;">🔄</div>
            <div class="d-card-info">
                <h3>Dipinjam</h3>
                <?php
                $sql = "SELECT count(*) as total FROM peminjaman WHERE status = 'Dipinjam'";
                $res = $koneksi->query($sql)->fetch_assoc();
                echo "<h2>".$res['total']."</h2>";
                ?>
            </div>
        </div>
        </a>

    </div>
</div>

</body>
</html>

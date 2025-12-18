<?php
// Mendapatkan nama file saat ini untuk menentukan menu aktif
$page = basename($_SERVER['PHP_SELF']);
?>

<!-- Sidebar Navigasi -->
<!-- File ini berisi menu navigasi yang muncul di sebelah kiri halaman -->
<div class="sidebar">
    <!-- Header Sidebar: Logo & Judul -->
    <div class="sidebar-header">
        <div class="logo-icon">📚</div>
        <div class="logo-text">PerpusKita</div>
    </div>

    <!-- Menu Navigasi -->
    <!-- Logika PHP: Menentukan class 'active' agar menu yang sedang dibuka terlihat menyala -->
    <ul class="sidebar-menu">
        <li>
            <a href="dashboard.php" class="<?php echo ($page == 'dashboard.php') ? 'active' : ''; ?>">
                <span class="icon">🏠</span> Dashboard
            </a>
        </li>
        <li>
            <a href="anggota.php" class="<?php echo ($page == 'anggota.php') ? 'active' : ''; ?>">
                <span class="icon">👥</span> Data Anggota
            </a>
        </li>
        <li>
            <a href="buku.php" class="<?php echo ($page == 'buku.php') ? 'active' : ''; ?>">
                <span class="icon">📖</span> Data Buku
            </a>
        </li>
        <li>
            <a href="transaksi.php" class="<?php echo ($page == 'transaksi.php') ? 'active' : ''; ?>">
                <span class="icon">🔄</span> Transaksi
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout">
            <span class="icon">🚪</span> Logout
        </a>
    </div>
</div>

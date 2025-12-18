<?php
session_start();
// Cek Login: Pastikan user sudah login sebelum mengakses halaman ini
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'includes/koneksi.php'; // Koneksi ke database
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css?v=1765975162">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    
    <!-- Banner Header -->
    <div class="header-banner">
        <h1>Data Anggota</h1>
        <p>Kelola data anggota perpustakaan yang terdaftar.</p>
    </div>

    <!-- Toolbar: Search + Add Button -->
    <div class="toolbar">
        <form action="anggota.php" method="GET" class="search-container">
            <input type="text" name="cari" class="search-input" placeholder="Cari Nama, Email, atau Alamat..." value="<?php if(isset($_GET['cari'])){ echo $_GET['cari']; } ?>">
            <button type="submit" class="btn-search-icon"><i class="fas fa-search"></i></button>
        </form>
        
        <a href="tambah.php" class="btn-main-add"><i class="fas fa-plus"></i> Tambah Anggota</a>
    </div>

    <!-- Table Card -->
    <div class="content-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th style="width: 150px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Logika Pencarian
                if(isset($_GET['cari'])){
                    $cari = $koneksi->real_escape_string($_GET['cari']);
                    // Query pencarian berdasarkan Nama atau Email
                    $query = "SELECT * FROM anggota WHERE nama LIKE '%$cari%' OR email LIKE '%$cari%' ORDER BY id_anggota DESC";
                }else{
                    // Query default: Tampilkan semua data anggota
                    $query = "SELECT * FROM anggota ORDER BY id_anggota DESC";
                }
                
                $result = $koneksi->query($query);
                if ($result->num_rows > 0) {
                    $no = 1;
                    while ($row = $result->fetch_assoc()) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['no_hp']; ?></td>
                        <td><?php echo $row['alamat']; ?></td>
                        <td style="text-align: center;">
                            <a href="edit.php?id=<?php echo $row['id_anggota']; ?>" class="btn-action btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                            <button onclick="confirmDelete(<?php echo $row['id_anggota']; ?>)" class="btn-action btn-delete" title="Hapus"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center; padding: 40px;'>
                            <img src='https://cdn-icons-png.flaticon.com/512/4076/4076432.png' width='60' style='margin-bottom:10px; opacity:0.5;'><br>
                            Data tidak ditemukan.
                          </td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin hapus data ini?',
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'hapus.php?id=' + id;
            }
        })
    }
</script>
</body>
</html>

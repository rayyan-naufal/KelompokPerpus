<?php
session_start();
// Cek Login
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
    <title>Data Buku - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    
    <!-- Banner Header -->
    <div class="header-banner">
        <h1>Data Buku</h1>
        <p>Kelola koleksi buku, stok, dan penerbit.</p>
    </div>

    <!-- Toolbar: Search + Add Button -->
    <div class="toolbar">
        <form action="buku.php" method="GET" class="search-container">
            <input type="text" name="cari" class="search-input" placeholder="Cari Judul, Pengarang, Penerbit..." value="<?php if(isset($_GET['cari'])){ echo $_GET['cari']; } ?>">
            <button type="submit" class="btn-search-icon"><i class="fas fa-search"></i></button>
        </form>
        
        <a href="tambah_buku.php" class="btn-main-add"><i class="fas fa-plus"></i> Tambah Buku</a>
    </div>

    <!-- Table Card -->
    <div class="content-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Total</th>
                    <th>Tersedia</th>
                    <th style="width: 150px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Logika Pencarian Buku
                if(isset($_GET['cari'])){
                    $cari = $koneksi->real_escape_string($_GET['cari']);
                    // Cari berdasarkan Judul, Pengarang, atau Penerbit
                    $query = "SELECT * FROM buku WHERE judul LIKE '%$cari%' OR pengarang LIKE '%$cari%' OR penerbit LIKE '%$cari%' ORDER BY id_buku DESC";
                }else{
                    // Default query: Tampilkan semua buku
                    $query = "SELECT * FROM buku ORDER BY id_buku DESC";
                }
                
                $result = $koneksi->query($query);

                if ($result->num_rows > 0) {
                    $no = 1;
                    while ($row = $result->fetch_assoc()) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['judul']; ?></td>
                        <td><?php echo $row['pengarang']; ?></td>
                        <td><?php echo $row['penerbit']; ?></td>
                        <td><?php echo $row['tahun_terbit']; ?></td>
                        <td><span class="badge" style="background:#e2e6ea; color:#333;"><?php echo $row['stok_total']; ?></span></td>
                        <td><span class="badge badge-success"><?php echo $row['stok']; ?></span></td>
                        <td style="text-align: center;">
                            <a href="edit_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn-action btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                            <button onclick="confirmDelete(<?php echo $row['id_buku']; ?>)" class="btn-action btn-delete" title="Hapus"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align:center; padding: 40px;'>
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
            title: 'Yakin hapus buku ini?',
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'hapus_buku.php?id=' + id;
            }
        })
    }
</script>
</body>
</html>

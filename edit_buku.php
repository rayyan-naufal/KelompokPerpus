<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'includes/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM buku WHERE id_buku = $id";
    $result = $koneksi->query($query);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        echo "Data tidak ditemukan!";
        exit;
    }
} else {
    header("Location: buku.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Buku - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="header-banner">
        <h1>Edit Buku</h1>
        <p>Perbarui detail informasi buku.</p>
    </div>

    <div class="content-card" style="max-width: 600px;">
        <form action="edit_buku.php?id=<?php echo $data['id_buku']; ?>" method="POST">
            <input type="hidden" name="id_buku" value="<?php echo $data['id_buku']; ?>">

            <div class="form-group">
                <label for="judul">Judul Buku:</label>
                <input type="text" id="judul" name="judul" value="<?php echo isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : $data['judul']; ?>" required>
            </div>

            <div class="form-group">
                <label for="pengarang">Pengarang:</label>
                <input type="text" id="pengarang" name="pengarang" value="<?php echo isset($_POST['pengarang']) ? htmlspecialchars($_POST['pengarang']) : $data['pengarang']; ?>" required>
            </div>

            <div class="form-group">
                <label for="penerbit">Penerbit:</label>
                <input type="text" id="penerbit" name="penerbit" value="<?php echo isset($_POST['penerbit']) ? htmlspecialchars($_POST['penerbit']) : $data['penerbit']; ?>" required>
            </div>

            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit:</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" value="<?php echo isset($_POST['tahun_terbit']) ? htmlspecialchars($_POST['tahun_terbit']) : $data['tahun_terbit']; ?>" required min="1900" max="<?php echo date('Y'); ?>">
            </div>

            <div class="form-group" style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <label for="stok_total">Stok Total (Inventaris):</label>
                    <input type="number" id="stok_total" name="stok_total" value="<?php echo isset($_POST['stok_total']) ? htmlspecialchars($_POST['stok_total']) : $data['stok_total']; ?>" required min="0">
                </div>
                <div style="flex: 1;">
                    <label for="stok">Stok Tersedia (Saat Ini):</label>
                    <input type="number" id="stok" name="stok" value="<?php echo isset($_POST['stok']) ? htmlspecialchars($_POST['stok']) : $data['stok']; ?>" required min="0">
                </div>
            </div>
            
            <div class="alert-info" style="background:#e2e6ea; padding:10px; border-radius:5px; margin-bottom:20px; font-size:0.9rem;">
                <strong>Catatan:</strong> "Stok Total" adalah jumlah fisik buku yang dimiliki. "Stok Tersedia" adalah jumlah di rak yang bias dipinjam.
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-main-add" style="border:none; cursor:pointer; font-size:1rem; width:auto; padding: 10px 30px;">
                    Update Buku
                </button>
                <a href="buku.php" style="margin-left: 15px; text-decoration: none; color: #666;">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_buku      = $_POST['id_buku'];
    $judul        = trim($_POST['judul']);
    $pengarang    = trim($_POST['pengarang']);
    $penerbit     = trim($_POST['penerbit']);
    $tahun_terbit = $_POST['tahun_terbit'];
    $stok         = $_POST['stok'];
    $stok_total   = $_POST['stok_total'];

    $errors = [];

    // Validasi Tahun Terbit
    if ($tahun_terbit < 1900 || $tahun_terbit > date('Y')) {
        $errors[] = "Tahun terbit harus antara 1900 dan tahun sekarang (" . date('Y') . ")!";
    }

    // Validasi Stok
    if ($stok < 0 || $stok_total < 0) {
        $errors[] = "Stok buku tidak boleh negatif!";
    }
    
    // Validasi Logis
    if ($stok > $stok_total) {
        $errors[] = "Stok Tersedia tidak boleh lebih besar dari Stok Total!";
    }

    if (empty($errors)) {
        // Update data buku
        $query = "UPDATE buku SET 
                    judul = '$judul', 
                    pengarang = '$pengarang', 
                    penerbit = '$penerbit', 
                    tahun_terbit = '$tahun_terbit',
                    stok = '$stok',
                    stok_total = '$stok_total'
                  WHERE id_buku = $id_buku";

        if ($koneksi->query($query) === TRUE) {
            echo "<script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data buku berhasil diperbarui.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = 'buku.php';
                    }
                });
            </script>";
        } else {
            echo "<script>
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan sistem: " . $koneksi->error . "',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            </script>";
        }
    } else {
        $error_msg = implode("<br>", $errors);
        echo "<script>
            Swal.fire({
                title: 'Validasi Gagal!',
                html: '$error_msg',
                icon: 'warning',
                confirmButtonText: 'Perbaiki'
            });
        </script>";
    }
}
?>

</body>
</html>

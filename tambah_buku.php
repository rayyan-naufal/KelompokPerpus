<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'includes/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="header-banner">
        <h1>Tambah Buku</h1>
        <p>Masukkan data buku baru ke perpustakaan.</p>
    </div>

    <div class="content-card" style="max-width: 600px;">
        <form action="tambah_buku.php" method="POST">
            <div class="form-group">
                <label for="judul">Judul Buku:</label>
                <input type="text" id="judul" name="judul" required placeholder="Contoh: Belajar PHP Dasar" value="<?php echo isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="pengarang">Pengarang:</label>
                <input type="text" id="pengarang" name="pengarang" required placeholder="Nama Pengarang" value="<?php echo isset($_POST['pengarang']) ? htmlspecialchars($_POST['pengarang']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="penerbit">Penerbit:</label>
                <input type="text" id="penerbit" name="penerbit" required placeholder="Nama Penerbit" value="<?php echo isset($_POST['penerbit']) ? htmlspecialchars($_POST['penerbit']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit:</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" required placeholder="2024" min="1900" max="<?php echo date('Y'); ?>" value="<?php echo isset($_POST['tahun_terbit']) ? htmlspecialchars($_POST['tahun_terbit']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="stok">Jumlah Stok Total:</label>
                <input type="number" id="stok" name="stok" required placeholder="Jumlah Stok Awal" min="0" value="<?php echo isset($_POST['stok']) ? htmlspecialchars($_POST['stok']) : ''; ?>">
                <small style="color:#666;">*Stok Tersedia akan otomatis disamakan dengan Stok Total.</small>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-main-add" style="border:none; cursor:pointer; font-size:1rem; width:auto; padding: 10px 30px;">
                    Simpan Buku
                </button>
                <a href="buku.php" style="margin-left: 15px; text-decoration: none; color: #666;">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil input form
    $judul = trim($_POST['judul']);
    $pengarang = trim($_POST['pengarang']);
    $penerbit = trim($_POST['penerbit']);
    $tahun_terbit = trim($_POST['tahun_terbit']);
    $stok = (int) $_POST['stok']; // Konversi ke integer

    $errors = [];

    // Validasi Tahun
    if ($tahun_terbit < 1900 || $tahun_terbit > date('Y')) {
        $errors[] = "Tahun terbit tidak valid (1900 - " . date('Y') . ")!";
    }

    // Validasi Stok
    if ($stok < 0) {
        $errors[] = "Stok buku tidak boleh negatif!";
    }

    if (empty($errors)) {
        // Insert ke stok (tersedia) DAN stok_total (inventaris)
        // Logika: Saat buku baru ditambahkan, stok tersedia = stok total
        $query = "INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, stok, stok_total) 
                  VALUES ('$judul', '$pengarang', '$penerbit', '$tahun_terbit', '$stok', '$stok')";

        if ($koneksi->query($query) === TRUE) {
            echo "<script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Buku baru berhasil ditambahkan.',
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

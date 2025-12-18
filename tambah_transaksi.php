<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'includes/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data form
    $id_anggota = $_POST['id_anggota'];
    $id_buku = $_POST['id_buku'];
    // Tanggal Pinjam = Hari ini
    $tgl_pinjam = date('Y-m-d');
    // Tanggal Kembali = Hari ini + 7 hari (1 minggu)
    $tgl_kembali = date('Y-m-d', strtotime('+7 days'));

    // Cek Stok Buku: Pastikan > 0 sebelum dipinjam
    $cek_stok = $koneksi->query("SELECT stok FROM buku WHERE id_buku = $id_buku");
    $data_buku = $cek_stok->fetch_assoc();

    if ($data_buku['stok'] > 0) {
        // 1. Simpan Transaksi Peminjaman
        $query = "INSERT INTO peminjaman (id_anggota, id_buku, tgl_pinjam, tgl_kembali, status) 
                  VALUES ('$id_anggota', '$id_buku', '$tgl_pinjam', '$tgl_kembali', 'Dipinjam')";

        if ($koneksi->query($query) === TRUE) {
            // 2. Kurangi Stok Buku (-1) karena sedang dipinjam
            $koneksi->query("UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku");

            echo "<script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Peminjaman berhasil dicatat.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = 'transaksi.php';
                    }
                });
            </script>";
        } else {
            // Error Database
             echo "<script>
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Error Sistem: " . $koneksi->error . "',
                    icon: 'error'
                });
            </script>";
        }
    } else {
        // Jika stok kosong (0)
        echo "<script>
            Swal.fire({
                title: 'Gagal!',
                text: 'Stok buku habis!',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pinjam Buku - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css?v=1765975162">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="header-banner" style="background: linear-gradient(135deg, #e67e22, #f1c40f);">
        <h1>Pinjam Buku</h1>
        <p>Catat peminjaman buku untuk anggota.</p>
    </div>

    <div class="content-card" style="max-width: 600px;">
        <form action="tambah_transaksi.php" method="POST">
            <div class="form-group">
                <label for="id_anggota">Nama Peminjam:</label>
                <select name="id_anggota" id="id_anggota" required>
                    <option value="">-- Pilih Anggota --</option>
                    <?php
                    $anggota = $koneksi->query("SELECT * FROM anggota ORDER BY nama ASC");
                    while ($a = $anggota->fetch_assoc()) {
                        echo "<option value='".$a['id_anggota']."'>".$a['nama']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_buku">Pilih Buku:</label>
                <select name="id_buku" id="id_buku" required>
                    <option value="">-- Pilih Buku --</option>
                    <?php
                    $buku = $koneksi->query("SELECT * FROM buku WHERE stok > 0 ORDER BY judul ASC");
                    while ($b = $buku->fetch_assoc()) {
                        echo "<option value='".$b['id_buku']."'>".$b['judul']." (Stok: ".$b['stok'].")</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="tgl_pinjam">Tanggal Pinjam:</label>
                <input type="date" id="tgl_pinjam" name="tgl_pinjam" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label for="tgl_kembali">Tanggal Kembali (Rencana):</label>
                <input type="date" id="tgl_kembali" name="tgl_kembali" required>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-main-add" style="border:none; cursor:pointer; font-size:1rem; width:auto; padding: 10px 30px; background-color: #e67e22;">
                    Simpan Transaksi
                </button>
                <a href="transaksi.php" style="margin-left: 15px; text-decoration: none; color: #666;">Batal</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>

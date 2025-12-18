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
    <title>Tambah Anggota - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="header-banner">
        <h1>Tambah Anggota Baru</h1>
        <p>Isi formulir di bawah untuk mendaftarkan anggota baru.</p>
    </div>

    <div class="content-card" style="max-width: 600px;">
        <form action="tambah.php" method="POST">
            <div class="form-group">
                <label for="nama">Nama Lengkap:</label>
                <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap" value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required placeholder="contoh@email.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="no_hp">No HP:</label>
                <input type="text" id="no_hp" name="no_hp" required placeholder="08xxxxxxxxxx" value="<?php echo isset($_POST['no_hp']) ? htmlspecialchars($_POST['no_hp']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <textarea id="alamat" name="alamat" rows="3" required placeholder="Alamat lengkap"><?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : ''; ?></textarea>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-main-add" style="border:none; cursor:pointer; font-size:1rem; width:auto; padding: 10px 30px;">
                    Simpan Data
                </button>
                <a href="anggota.php" style="margin-left: 15px; text-decoration: none; color: #666;">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form dan bersihkan input (trim)
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);

    $errors = []; // Array untuk menampung pesan error

    // Validasi Email: Cek format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid!";
    }

    // Validasi Duplikasi: Cek apakah email sudah terdaftar
    $check_email = "SELECT id_anggota FROM anggota WHERE email = '$email'";
    if ($koneksi->query($check_email)->num_rows > 0) {
        $errors[] = "Email sudah digunakan!";
    }

    // Validasi No HP: Harus angka dan minimal 10 digit
    if (!preg_match("/^[0-9]{10,15}$/", $no_hp)) {
        $errors[] = "Nomor HP harus berupa angka dan minimal 10 digit!";
    }

    // Jika tidak ada error, simpan ke database
    if (empty($errors)) {
        $query = "INSERT INTO anggota (nama, email, no_hp, alamat) VALUES ('$nama', '$email', '$no_hp', '$alamat')";

        if ($koneksi->query($query) === TRUE) {
            // Tampilkan notifikasi sukses dengan SweetAlert
            echo "<script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Anggota baru telah ditambahkan.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = 'anggota.php'; // Redirect ke halaman list anggota
                    }
                });
            </script>";
        } else {
            // Tampilkan notifikasi error sistem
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
        // Tampilkan pesan validasi error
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

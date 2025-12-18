<?php
session_start();
// Cek Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'includes/koneksi.php';

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Ambil data anggota berdasarkan ID untuk ditampilkan di form
    $query = "SELECT * FROM anggota WHERE id_anggota = $id";
    $result = $koneksi->query($query);
    
    // Jika data ditemukan
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        echo "Data tidak ditemukan!";
        exit;
    }
} else {
    header("Location: anggota.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="header-banner">
        <h1>Edit Anggota</h1>
        <p>Perbarui informasi anggota.</p>
    </div>

    <div class="content-card" style="max-width: 600px;">
        <form action="edit.php?id=<?php echo $data['id_anggota']; ?>" method="POST">
            <input type="hidden" name="id_anggota" value="<?php echo $data['id_anggota']; ?>">

            <div class="form-group">
                <label for="nama">Nama Lengkap:</label>
                <input type="text" id="nama" name="nama" value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : $data['nama']; ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : $data['email']; ?>" required>
            </div>

            <div class="form-group">
                <label for="no_hp">No HP:</label>
                <input type="text" id="no_hp" name="no_hp" value="<?php echo isset($_POST['no_hp']) ? htmlspecialchars($_POST['no_hp']) : $data['no_hp']; ?>" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <textarea id="alamat" name="alamat" rows="3" required><?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : $data['alamat']; ?></textarea>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-main-add" style="border:none; cursor:pointer; font-size:1rem; width:auto; padding: 10px 30px;">
                    Simpan Perubahan
                </button>
                <a href="anggota.php" style="margin-left: 15px; text-decoration: none; color: #666;">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_anggota = $_POST['id_anggota'];
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);

    $errors = [];

    // Validasi Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid!";
    }

    // Cek Duplikasi Email (kecuali milik sendiri)
    $check_email = "SELECT id_anggota FROM anggota WHERE email = '$email' AND id_anggota != $id_anggota";
    if ($koneksi->query($check_email)->num_rows > 0) {
        $errors[] = "Email sudah digunakan oleh anggota lain!";
    }

    // Validasi No HP
    if (!preg_match("/^[0-9]{10,15}$/", $no_hp)) {
        $errors[] = "Nomor HP harus berupa angka dan minimal 10 digit!";
    }

    if (empty($errors)) {
        $query = "UPDATE anggota SET nama='$nama', email='$email', no_hp='$no_hp', alamat='$alamat' WHERE id_anggota=$id_anggota";

        if ($koneksi->query($query) === TRUE) {
            echo "<script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data anggota berhasil diperbarui.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = 'anggota.php';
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

<?php
session_start(); // Memulai sesi untuk menyimpan data login user
include 'includes/koneksi.php'; // Menghubungkan ke database

// Cek apakah user sudah login. Jika ya, langsung alihkan ke dashboard.
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

// Logika saat tombol Login ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query untuk mencari user berdasarkan username
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $koneksi->query($sql);

    // Jika username ditemukan
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verifikasi password (menggunakan password_verify untuk keamanan)
        if (password_verify($password, $row['password'])) {
            // Jika password benar, simpan username ke sesi
            $_SESSION['username'] = $username;
            $_SESSION['status']   = "login"; // This line was in the original and not in the instruction, so I'm keeping it.
            // Alihkan ke halaman dashboard
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password salah!"; // Pesan jika password salah
        }
    } else {
        $error = "Username tidak ditemukan!"; // Pesan jika username tidak ada
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css?v=1765975162">
</head>
<body class="bg-auth">

<div class="auth-container">
    <h2>Login Aplikasi</h2>
    <?php 
    if(isset($_GET['pesan']) && $_GET['pesan'] == 'registered') {
        echo "<p class='success'>Pendaftaran berhasil! Silakan login.</p>";
    }
    if(isset($error)) {
        echo "<p class='error'>$error</p>";
    }
    ?>

    <form action="login.php" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn-block">Masuk</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar disini</a></p>
</div>

</body>
</html>

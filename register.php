<?php
include 'includes/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Cek username duplikat
    $cek_user = "SELECT * FROM users WHERE username = '$username'";
    $result   = $koneksi->query($cek_user);

    if ($result->num_rows > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        // Insert user baru
        $query = "INSERT INTO users (username, password) VALUES ('$username', '$hashed_password')";
        if ($koneksi->query($query) === TRUE) {
            header("Location: login.php?pesan=registered");
            exit;
        } else {
            $error = "Gagal mendaftar: " . $koneksi->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun Baru</title>
    <link rel="stylesheet" href="assets/css/style.css?v=1765975162">
</head>
<body class="bg-auth">

<div class="auth-container">
    <h2>Registrasi</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    
    <form action="register.php" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn-block">Daftar Sekarang</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login disini</a></p>
</div>

</body>
</html>

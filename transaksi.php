<?php
session_start();
// Cek Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'includes/koneksi.php'; // Hubungkan database
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Peminjaman - Sistem Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/style.css?v=1765975162">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    
    <!-- Banner Header -->
    <div class="header-banner">
        <h1>Data Transaksi</h1>
        <p>Kelola peminjaman dan pengembalian buku anggota.</p>
    </div>

    <!-- Toolbar: Button Only (No Search for now, or add later) -->
    <div class="toolbar" style="justify-content: flex-end;">
        <a href="tambah_transaksi.php" class="btn-main-add"><i class="fas fa-plus"></i> Pinjam Buku</a>
    </div>

    <!-- Table Card -->
    <div class="content-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Query: Menampilkan semua transaksi dengan Join tabel anggota dan buku
                // Join dibutuhkan untuk mengambil Nama Anggota dan Judul Buku
                $query = "SELECT peminjaman.*, anggota.nama, buku.judul 
                          FROM peminjaman 
                          JOIN anggota ON peminjaman.id_anggota = anggota.id_anggota 
                          JOIN buku ON peminjaman.id_buku = buku.id_buku 
                          ORDER BY id_pinjam DESC";
                
                $result = $koneksi->query($query);

                if ($result->num_rows > 0) {
                    $no = 1;
                    while ($row = $result->fetch_assoc()) {
                        $denda = 0;
                        // Hitung denda jika status 'Dipinjam' dan melewati tanggal kembali
                        if ($row['status'] == 'Dipinjam') {
                            $tgl_kembali = new DateTime($row['tgl_kembali']);
                            $tgl_sekarang = new DateTime();
                            // Jika telat, hitung selisih hari * 1000
                            if ($tgl_sekarang > $tgl_kembali) {
                                $denda = $tgl_sekarang->diff($tgl_kembali)->days * 1000;
                            }
                        } else {
                            // Jika sudah kembali, ambil denda yang tersimpan di DB
                            $denda = $row['denda'];
                        }
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['judul']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tgl_pinjam'])); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tgl_kembali'])); ?></td>
                        <td>
                            <?php if ($row['status'] == 'Dipinjam') { ?>
                                <span class="badge badge-danger">Dipinjam</span>
                            <?php } else { ?>
                                <span class="badge badge-success">Kembali</span>
                            <?php } ?>
                        </td>
                        <td style="text-align: center;">
                            <?php if ($row['status'] == 'Dipinjam') { ?>
                                <a href="proses_kembali.php?id=<?php echo $row['id_pinjam']; ?>&denda=0" 
                                   class="btn-action" 
                                   style="background: linear-gradient(135deg, #3498db, #2980b9);"
                                   title="Kembalikan Buku"
                                   onclick="return confirm('Proses pengembalian buku ini?');">
                                   <i class="fas fa-undo"></i>
                                </a>
                            <?php } else { ?>
                                <span style="color: #ccc;"><i class="fas fa-check-circle" style="color: #2ecc71;"></i></span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align:center; padding: 40px;'>Belum ada transaksi.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

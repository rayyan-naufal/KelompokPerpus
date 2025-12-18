# DOCUMENTATION: SISTEM INFORMASI PERPUSTAKAAN (PERPUSKITA)

---

## 1. PENDAHULUAN
**PerpusKita** adalah aplikasi berbasis web yang dirancang untuk mempermudah pengelolaan data perpustakaan. Sistem ini mencakup manajemen data anggota, manajemen stok buku, serta pencatatan transaksi peminjaman dan pengembalian buku secara otomatis.

Aplikasi ini dibangun menggunakan teknologi web standar (PHP Native, MySQL, CSS) dengan antarmuka yang modern dan responsif.

---

## 2. SPESIFIKASI TEKNIS
*   **Bahasa Pemrograman**: PHP (Native)
*   **Database**: MySQL
*   **Frontend**: HTML5, CSS3 (Custom + Flexbox/Grid), JavaScript
*   **Library Tambahan**: 
    *   *SweetAlert2* (Notifikasi Pop-up)
    *   *FontAwesome 5* (Ikon Antarmuka)
*   **Server Lokal**: XAMPP (Apache + MySQL)

---

## 3. STRUKTUR DATABASE
Nama Database: `perpustakaan`

### A. Tabel `users` (Admin)
Digunakan untuk autentikasi admin.
*   `id` (INT, PK, Auto Increment)
*   `username` (VARCHAR)
*   `password` (VARCHAR) - *Password di-hash*

### B. Tabel `anggota`
Menyimpan data anggota perpustakaan.
*   `id_anggota` (INT, PK, Auto Increment)
*   `nama` (VARCHAR)
*   `email` (VARCHAR)
*   `no_hp` (VARCHAR)
*   `alamat` (TEXT)

### C. Tabel `buku`
Menyimpan inventaris buku.
*   `id_buku` (INT, PK, Auto Increment)
*   `judul` (VARCHAR)
*   `pengarang` (VARCHAR)
*   `penerbit` (VARCHAR)
*   `tahun_terbit` (YEAR)
*   `stok_total` (INT) - *Stok Fisik Inventaris*
*   `stok` (INT) - *Stok Tersedia saat ini*

### D. Tabel `peminjaman` (Transaksi)
Mencatat riwayat sirkulasi buku.
*   `id_pinjam` (INT, PK, Auto Increment)
*   `id_anggota` (INT, FK)
*   `id_buku` (INT, FK)
*   `tgl_pinjam` (DATE)
*   `tgl_kembali` (DATE) - *Batas pengembalian*
*   `tgl_dikembalikan` (DATE, NULL) - *Tanggal aktual kembali*
*   `status` (ENUM: 'Dipinjam', 'Kembali')
*   `denda` (INT)

---

## 4. FITUR UTAMA DALAM APLIKASI
### A. Dashboard Utama
*   Menampilkan ringkasan statistik (Total Anggota, Total Buku, Buku Dipinjam).
*   Navigasi cepat ke modul lain melalui kartu statistik.

### B. Manajemen Anggota
*   **Tambah Anggota**: Form validasi email dan nomor HP.
*   **Edit Anggota**: Memperbarui data personal.
*   **Hapus Anggota**: Konfirmasi aman agar data tidak terhapus tidak sengaja.
*   **Pencarian**: Filter anggota berdasarkan Nama atau Email.

### C. Manajemen Buku (Sistem Stok Ganda)
*   Mengelola Judul, Pengarang, Penerbit.
*   **Stok Total vs Tersedia**:
    *   *Stok Total*: Jumlah buku yang dimiliki perpustakaan.
    *   *Stok Tersedia*: Jumlah buku yang ada di rak (belum dipinjam).
    *   Sistem otomatis mengurangi *Stok Tersedia* saat dipinjam, dan menambah saat dikembalikan.

### D. Transaksi Peminjaman
*   **Peminjaman**: Memilih Anggota dan Buku dari dropdown. Stok buku otomatis berkurang.
*   **Pengembalian**: Tombol "Kembalikan" yang mudah diakses. Menghitung tanggal kembali dan secara otomatis mengembalikan stok buku.
*   **Indikator Status**: Badge "Dipinjam" (Merah) dan "Kembali" (Hijau).

---

## 5. STRUKTUR FILE (PENTING)
Untuk kerapihan kode (*Clean Code*), file dikelompokkan sebagai berikut:

*   **`root/`**: Berisi file halaman utama (`login.php`, `dashboard.php`, `anggota.php`, `transaksi.php`).
*   **`assets/css/`**: Berisi file gaya (`style.css`).
*   **`includes/`**: Berisi file parsial yang digunakan berulang (`koneksi.php`, `sidebar.php`).

---

## 6. CARA MENGGUNAKAN (UNTUK DOKUMENTASI)
1.  Buka browser dan akses `localhost/KelompokPerpus`.
2.  Login menggunakan akun Admin.
3.  Lakukan manajemen data sesuai menu di Sidebar sebelah kiri.
4.  Gunakan fitur **Cari** untuk menemukan data dengan cepat.
5.  Klik **Logout** untuk keluar dari sistem dengan aman.

---
*Dokumentasi ini dibuat otomatis pada: Tanggal <?php echo date('d-m-Y'); ?>*

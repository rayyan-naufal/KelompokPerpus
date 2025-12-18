# PENJELASAN KODE PROGRAM (PERPUSKITA)

Dokumen ini berisi penjelasan detail mengenai setiap file kode yang ada dalam sistem informasi perpustakaan ini.

---

## 1. FOLDER: `includes/` (Komponen Pendukung)

### `includes/koneksi.php`
**Fungsi:** Mengatur hubungan antara aplikasi PHP dengan database MySQL.
*   **Variabel Utama:** `$host`, `$user`, `$pass`, `$dbNAME`.
*   **Logika:** Menggunakan object `mysqli` untuk koneksi. Jika gagal, script akan dimatikan (`die`) dan menampilkan pesan error. File ini wajib di-*include* di setiap halaman yang butuh akses data.

### `includes/sidebar.php`
**Fungsi:** Menampilkan menu navigasi di sebelah kiri (Sidebar).
*   **Fitur:**
    *   Mendeteksi halaman yang sedang aktif menggunakan `basename($_SERVER['PHP_SELF'])`.
    *   Memberikan class `active` pada menu yang sesuai agar warnanya berbeda (highlight).

---

## 2. FOLDER: `assets/css/` (Tampilan)

### `assets/css/style.css`
**Fungsi:** Mengatur seluruh tampilan visual aplikasi.
*   **Bagian Penting:**
    *   `:root`: Menyimpan variabel warna (seperti `--primary-color`) agar mudah diganti temanya.
    *   `.sidebar`: Mengatur posisi menu agar tetap dikiri (`fixed`).
    *   `.main-content`: Mengatur area isi konten agar tidak tertutup sidebar.
    *   `.btn-action`: Membuat tombol Edit/Hapus menjadi bulat dan berikon.

---

## 3. FILE UTAMA (ROOT)

### A. Autentikasi & Dashboard

#### `login.php`
**Fungsi:** Halaman masuk untuk admin.
*   **Logika:**
    1.  Menerima input `username` dan `password`.
    2.  Mencari user di database.
    3.  Memverifikasi password (yang terenkripsi) menggunakan `password_verify()`.
    4.  Jika sukses, membuat **Session** (`$_SESSION['username']`) dan alihkan ke dashboard.

#### `register.php` (Opsional/Sekali Pakai)
**Fungsi:** Mendaftarkan akun admin baru.
*   **Logika:** Mengenkripsi password dengan `password_hash()` sebelum disimpan ke database demi keamanan.

#### `logout.php`
**Fungsi:** Keluar dari sistem.
*   **Logika:** Menjalankan `session_destroy()` untuk menghapus jejak login, lalu melempar user kembali ke `login.php`.

#### `dashboard.php`
**Fungsi:** Halaman utama setelah login.
*   **Fitur:** Menampilkan "Kartu Statistik" (Jumlah User, Buku, Transaksi) dengan melakukan query `COUNT(*)` ke masing-masing tabel.

---

### B. Modul Anggota

#### `anggota.php`
**Fungsi:** Menampilkan daftar semua anggota perpustakaan.
*   **Logika:**
    *   Jika ada input pencarian (`$_GET['cari']`), query akan difilter menggunakan `WHERE nama LIKE ...`.
    *   Jika tidak, tampilkan semua data.
    *   Tombol Hapus menggunakan *SweetAlert* untuk konfirmasi.

#### `tambah.php`
**Fungsi:** Form untuk menambah anggota baru.
*   **Validasi:** Mengecek format email, duplikasi email, dan format nomor HP sebelum disimpan.

#### `edit.php`
**Fungsi:** Form untuk mengubah data anggota.
*   **Logika:** Mengambil data lama berdasarkan ID, menampilkannya di form (value), lalu mengupdate database saat disubmit.

#### `hapus.php`
**Fungsi:** Script penghapus data (tanpa tampilan).
*   **Logika:** Menerima ID dari URL, menghapus baris di tabel `anggota`, lalu redirect kembali ke `anggota.php`.

---

### C. Modul Buku

#### `buku.php`
**Fungsi:** Menampilkan katalog buku dan stoknya.
*   **Fitur Khusus:** Menampilkan dua jenis stok:
    *   *Total*: Stok fisik inventaris.
    *   *Tersedia*: Stok real-time di rak (Total - Dipinjam).

#### `tambah_buku.php`
**Fungsi:** Input buku baru.
*   **Logika:** Saat buku pertama kali ditambah, `stok_total` dan `stok` (tersedia) diisi dengan angka yang sama.

#### `edit_buku.php`
**Fungsi:** Edit info buku atau stok.
*   **Validasi:** Memastikan jumlah `stok` (tersedia) tidak boleh melebihi `stok_total` (fisik).

#### `hapus_buku.php`
**Fungsi:** Menghapus buku dari sistem.

---

### D. Modul Transaksi

#### `transaksi.php`
**Fungsi:** Monitoring siapa yang sedang meminjam buku.
*   **Logika Denda:**
    *   Menghitung selisih hari antara "Hari Ini" dan "Tanggal Kembali".
    *   Jika terlambat, hitung denda (misal: Rp 1.000/hari) secara otomatis untuk ditampilkan.

#### `tambah_transaksi.php` (Peminjaman)
**Fungsi:** Mencatat peminjaman baru.
*   **Proses Penting:**
    1.  Cek apakah stok buku > 0.
    2.  Insert data ke tabel `peminjaman`.
    3.  **Update Otomatis:** Mengurangi stok buku (`stok - 1`) di tabel `buku`.

#### `proses_kembali.php` (Pengembalian)
**Fungsi:** Memproses buku yang dikembalikan.
*   **Proses Penting:**
    1.  Update status menjadi 'Kembali'.
    2.  Isi tanggal dikembalikan hari ini.
    3.  **Update Otomatis:** Menambah stok buku (`stok + 1`) kembali ke rak.

---
*Dokumen ini dibuat otomatis untuk keperluan dokumentasi tugas.*

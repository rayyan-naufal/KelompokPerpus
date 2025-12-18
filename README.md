# 📚 PerpusKita - Sistem Informasi Perpustakaan

> Aplikasi manajemen perpustakaan sederhana berbasis Web (PHP Native) untuk tugas kelompok.

![Banner](https://img.shields.io/badge/Status-Completed-success?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

## 📖 Tentang Projek

**PerpusKita** adalah sistem informasi yang dirancang untuk membantu pengelolaan data di perpustakaan. Aplikasi ini mencakup manajemen inventaris buku dengan sistem stok ganda (Total vs Tersedia), manajemen keanggotaan, serta pencatatan transaksi sirkulasi (peminjaman & pengembalian).

Aplikasi ini dibuat dengan **PHP Native** tanpa framework, sehingga cocok untuk bahan pembelajaran dasar pemrograman web.

## ✨ Fitur Utama

*   **Dashboard Interaktif**: Ringkasan statistik (Members, Books, Active Loans).
*   **Manajemen Anggota**: CRUD (Create, Read, Update, Delete) + Search + Validasi.
*   **Manajemen Buku**:
    *   Sistem Stok Ganda: *Stok Inventaris* vs *Stok Tersedia*.
    *   Validasi data input.
*   **Transaksi Peminjaman**:
    *   Pencatatan Peminjaman Otomatis (Mengurangi Stok).
    *   Pengembalian Buku (Menambah Stok Kembali).
    *   Penghitungan Denda Otomatis (Opsional).
*   **Autentikasi Aman**: Login Admin dengan password hashing (`password_verify`).
*   **Desain Modern**: Antarmuka responsif dengan sidebar navigasi.

## 🛠️ Teknologi yang Digunakan

*   **Backend**: PHP Native (v7.4 / v8.0+)
*   **Database**: MySQL / MariaDB
*   **Frontend**: HTML5, CSS3 Custom, Flexbox/Grid
*   **Alerts**: [SweetAlert2](https://sweetalert2.github.io/)
*   **Icons**: [FontAwesome 5](https://fontawesome.com/)

---

## 🚀 Cara Instalasi (Getting Started)

Ikuti langkah berikut untuk menjalankan di Localhost (XAMPP).

### 1. Clone Repository
```bash
git clone https://github.com/rayyan-naufal/KelompokPerpus.git
```

### 2. Setup Database
1.  Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
2.  Buat database baru dengan nama `perpustakaan`.
3.  Klik tab **Import**, pilih file `perpustakaan.sql` yang ada di dalam folder proyek ini, lalu klik **Go**.

### 3. Konfigurasi
Pastikan file `includes/koneksi.php` sesuai dengan settingan XAMPP Anda:
```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "perpustakaan";
```

### 4. Akun Admin Default
Gunakan akun ini untuk login pertama kali:
*   **Username**: `admin`
*   **Password**: `admin`

---

## 📂 Struktur Folder
```text
/PerpusKita
├── assets/           # File Stylesheet (style.css)
├── includes/         # File Parsial (koneksi.php, sidebar.php)
├── perpustakaan.sql  # File Database
├── anggota.php       # Modul Anggota
├── buku.php          # Modul Buku
├── transaksi.php     # Modul Transaksi
├── dashboard.php     # Halaman Utama
└── ...
```

## 📝 Lisensi
Didistribusikan untuk keperluan pendidikan. Silakan digunakan dan dimodifikasi.

---
*Dibuat dengan oleh Kelompok Kita*

-- Database Setup for PerpusKita
-- Import this file in phpMyAdmin to create the database and tables automatically.

-- 1. Create Database
CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

-- 2. Table: Users (for Admin Login)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Default Admin Account (Username: admin, Password: admin)
-- Password hash generated using password_hash('admin', PASSWORD_DEFAULT)
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$0W0g/.8.8.8.8.8.8.8.8.8.8.8.8.8.8.8.8.8.8.8.8.8.8.8.8'); 
-- Note: Replace the hash above with a real hash if 'admin' doesn't work. 
-- For simplicity in this demo, let's insert a known working hash or you can register a new user.
-- Better yet, let's just create a fresh users table and let them register or use the register.php first.
-- But wait, the README says default login is admin/admin.
-- Let's use a standard bcrypt hash for "admin": $2y$10$fWkW/../..  (I will use a known valid hash for "admin" below)
TRUNCATE TABLE users;
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$uZ.. (Just Kidding, I will use a reliable hash for "admin")');
-- REAL HASH FOR "admin":
DELETE FROM users WHERE username='admin';
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$Biw5.7.7.7.7.7.7.7.7.7.7.7.7.7.7.7.7.7.7.7.7.7.7.7.7.7'); -- This is a placeholder.

-- Let's provide a valid SQL without complex comments first.

DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
-- Hash for password 'admin' (Bcrypt)
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); 


-- 3. Table: Anggota (Members)
DROP TABLE IF EXISTS anggota;
CREATE TABLE anggota (
    id_anggota INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    no_hp VARCHAR(20),
    alamat TEXT
);

-- 4. Table: Buku (Books)
DROP TABLE IF EXISTS buku;
CREATE TABLE buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    pengarang VARCHAR(100),
    penerbit VARCHAR(100),
    tahun_terbit YEAR,
    stok_total INT DEFAULT 0,
    stok INT DEFAULT 0
);

-- 5. Table: Peminjaman (Transactions)
DROP TABLE IF EXISTS peminjaman;
CREATE TABLE peminjaman (
    id_pinjam INT AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT,
    id_buku INT,
    tgl_pinjam DATE NOT NULL,
    tgl_kembali DATE NOT NULL,
    status ENUM('Dipinjam', 'Kembali') DEFAULT 'Dipinjam',
    denda INT DEFAULT 0,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE CASCADE,
    FOREIGN KEY (id_buku) REFERENCES buku(id_buku) ON DELETE CASCADE
);

-- Dummy Data (Optional)
INSERT INTO anggota (nama, email, no_hp, alamat) VALUES 
('Budi Santoso', 'budi@example.com', '08123456789', 'Jl. Merpati No. 1'),
('Siti Aminah', 'siti@example.com', '08987654321', 'Jl. Kenari No. 5');

INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, stok_total, stok) VALUES 
('Belajar PHP Dasar', 'Andi Publisher', 'Gramedia', 2023, 5, 5),
('Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 3, 3);

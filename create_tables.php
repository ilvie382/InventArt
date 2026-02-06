<?php
require 'config/database.php';

// SQL untuk membuat tabel users
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// SQL untuk membuat tabel kategori
$sql_kategori = "CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// SQL untuk membuat tabel alat
$sql_alat = "CREATE TABLE IF NOT EXISTS alat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    kategori_id INT,
    stok INT DEFAULT 0,
    status ENUM('Tersedia', 'Dipinjam', 'Rusak') DEFAULT 'Tersedia',
    deskripsi TEXT,
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
)";

// SQL untuk membuat tabel peminjaman
$sql_peminjaman = "CREATE TABLE IF NOT EXISTS peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    alat_id INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE,
    status ENUM('Pending', 'Disetujui', 'Ditolak', 'Dipinjam', 'Dikembalikan') DEFAULT 'Pending',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (alat_id) REFERENCES alat(id) ON DELETE CASCADE
)";

// SQL untuk membuat tabel pengembalian
$sql_pengembalian = "CREATE TABLE IF NOT EXISTS pengembalian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    peminjaman_id INT NOT NULL,
    tanggal_pengembalian DATE NOT NULL,
    kondisi ENUM('Baik', 'Rusak ringan', 'Rusak berat') DEFAULT 'Baik',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (peminjaman_id) REFERENCES peminjaman(id) ON DELETE CASCADE
)";

// SQL untuk membuat tabel cart
$sql_cart = "CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    alat_id INT NOT NULL,
    jumlah INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (alat_id) REFERENCES alat(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, alat_id)
)";

// Eksekusi query untuk membuat tabel
$queries = [
    'users' => $sql_users,
    'kategori' => $sql_kategori,
    'alat' => $sql_alat,
    'peminjaman' => $sql_peminjaman,
    'pengembalian' => $sql_pengembalian,
    'cart' => $sql_cart
];

$success = true;
foreach ($queries as $table => $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Tabel $table berhasil dibuat.<br>";
    } else {
        echo "Error membuat tabel $table: " . $conn->error . "<br>";
        $success = false;
    }
}

if ($success) {
    echo "Semua tabel berhasil dibuat!";
} else {
    echo "Ada kesalahan dalam pembuatan tabel.";
}

$conn->close();
?>

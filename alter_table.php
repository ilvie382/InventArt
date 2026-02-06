<?php
require 'config/database.php';

// Remove 'Dikembalikan' from peminjaman status enum
$sql_status_peminjaman = "ALTER TABLE peminjaman MODIFY COLUMN status ENUM('Pending', 'Disetujui', 'Ditolak', 'Dipinjam') DEFAULT 'Pending'";

if ($conn->query($sql_status_peminjaman) === TRUE) {
    echo "Table peminjaman altered successfully to remove 'Menunggu Verifikasi Admin' from status enum.<br>";
} else {
    echo "Error altering table for peminjaman status: " . $conn->error . "<br>";
}

// Tambahkan kolom status ke tabel pengembalian
$sql_status_pengembalian = "ALTER TABLE pengembalian ADD COLUMN IF NOT EXISTS status ENUM('Menunggu Verifikasi Admin', 'Disetujui', 'Ditolak') DEFAULT 'Menunggu Verifikasi Admin'";

if ($conn->query($sql_status_pengembalian) === TRUE) {
    echo "Table pengembalian altered successfully for status column.<br>";
} else {
    echo "Error altering table for pengembalian status: " . $conn->error . "<br>";
}

$conn->close();
?>

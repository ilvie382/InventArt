<?php
require 'config/database.php';

$alter_queries = [
    "ALTER TABLE pengembalian ADD COLUMN IF NOT EXISTS status ENUM('Menunggu Verifikasi', 'Menunggu Verifikasi Admin', 'Disetujui', 'Ditolak') DEFAULT 'Menunggu Verifikasi'",
    "ALTER TABLE pengembalian ADD COLUMN IF NOT EXISTS kondisi ENUM('Baik', 'Rusak Ringan', 'Rusak Berat') DEFAULT 'Baik'",
    "ALTER TABLE pengembalian ADD COLUMN IF NOT EXISTS denda INT DEFAULT 0",
    "ALTER TABLE pengembalian ADD COLUMN IF NOT EXISTS catatan_admin TEXT",
    "ALTER TABLE pengembalian ADD COLUMN IF NOT EXISTS foto_bukti VARCHAR(255)",

];

foreach ($alter_queries as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Column added successfully: " . substr($sql, strpos($sql, 'ADD COLUMN') + 11) . "\n";
    } else {
        echo "Error adding column: " . $conn->error . "\n";
    }
}

$conn->close();
?>

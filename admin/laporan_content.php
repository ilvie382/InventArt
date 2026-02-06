<?php
// Jika perlu proteksi login
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header("Location: login.php");
//     exit;
// }
?>

<div class="dashboard-header">
    <h1>Laporan</h1>
    <p>Cetak atau ekspor data peminjaman, pengembalian, stok, dll</p>
</div>

<div class="cards">
    <div class="card">
        <h3>PDF</h3>
        <button class="aksi-btn">Export PDF</button>
    </div>

    <div class="card">
        <h3>Excel</h3>
        <button class="aksi-btn">Export Excel</button>
    </div>
</div>
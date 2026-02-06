<?php
// Tentukan halaman aktif berdasarkan nama file
$currentPage = basename($_SERVER['PHP_SELF']);
function isActive($page) {
    global $currentPage;
    return $currentPage === $page ? 'active' : '';
}
?>

<style>
.sidebar {
    width: 260px;
    background-color: #fff;
    box-shadow: 2px 0 15px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
    padding: 30px 20px;
    position: fixed;
    height: 100vh;
    transition: all 0.3s ease;
    z-index: 100;
}

.sidebar .logo {
    font-weight: 700;
    font-size: 1.6rem;
    color: #6C63FF;
    text-align: center;
    margin-bottom: 40px;
}

.sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar ul li {
    margin-bottom: 20px;
}

.sidebar ul li a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 10px;
    font-weight: 500;
    color: #1e1e1e;
    text-decoration: none;
    transition: all 0.3s ease;
}

.sidebar ul li a:hover,
.sidebar ul li a.active {
    background-color: #6C63FF;
    color: #fff;
    box-shadow: 0 4px 12px rgba(108,99,255,0.25);
}

@media (max-width: 900px) {
    .sidebar {
        width: 70px;
        padding: 25px 10px;
    }

    .sidebar .logo {
        font-size: 1.2rem;
    }

    .sidebar ul li a span {
        display: none;
    }
}
</style>


<aside class="sidebar">
    <div class="logo">InventArt</div>
    <ul>
        <li>
            <a href="dashboard.php" class="<?= isActive('dashboard.php') ?>">
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="alat.php" class="<?= isActive('alat.php') ?>">
                <span>Kelola Alat</span>
            </a>
        </li>

        <li>
            <a href="status_barang.php" class="<?= isActive('status_barang.php') ?>">
                <span>Status Barang</span>
            </a>
        </li>

        <li>
            <a href="peminjaman.php" class="<?= isActive('peminjaman.php') ?>">
                <span>Peminjaman</span>
            </a>
        </li>

        <li>
            <a href="pengembalian.php" class="<?= isActive('pengembalian.php') ?>">
                <span>Pengembalian</span>
            </a>
        </li>

        <li>
            <a href="pengguna.php" class="<?= isActive('pengguna.php') ?>">
                <span>Pengguna</span>
            </a>
        </li>

        <li>
            <a href="laporan.php" class="<?= isActive('laporan.php') ?>">
                <span>Laporan</span>
            </a>
        </li>

        <li>
            <a href="../auth/logout.php">
                <span>Logout</span>
            </a>
        </li>
    </ul>
</aside>

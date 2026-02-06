<?php
// navbar.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil path aktif (mirip request()->is())
$currentPage = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// CSRF token untuk logout
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<style>
    nav.user-nav {
        background: rgba(255, 255, 255, 0.9);
        padding: 20px 80px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    nav.user-nav .logo {
        font-weight: 700;
        font-size: 1.5rem;
        color: #6C63FF;
    }

    nav.user-nav ul {
        display: flex;
        list-style: none;
        gap: 30px;
        margin: 0;
        padding: 0;
    }

    nav.user-nav ul li a {
        font-weight: 500;
        color: #1E1E1E;
        text-decoration: none;
        position: relative;
        padding-bottom: 5px;
    }

    nav.user-nav ul li a:hover,
    nav.user-nav ul li a.active {
        color: #6C63FF;
    }

    nav.user-nav ul li a::after {
        content: "";
        position: absolute;
        width: 0%;
        height: 2px;
        background: #6C63FF;
        bottom: 0;
        left: 0;
        transition: width 0.3s ease;
    }

    nav.user-nav ul li a:hover::after,
    nav.user-nav ul li a.active::after {
        width: 100%;
    }

    .logout-btn {
        background: #6C63FF;
        color: #fff;
        border: none;
        padding: 8px 22px;
        border-radius: 25px;
        font-weight: 600;
        cursor: pointer;
    }

    .logout-btn:hover {
        background: #5b56e8;
    }
</style>

<nav class="user-nav">
    <div class="logo">InventArt</div>

    <ul>
        <li><a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="koleksi.php" class="<?= $currentPage === 'koleksi.php' ? 'active' : '' ?>">Koleksi Alat</a></li>
        <li><a href="alat-saya.php" class="<?= $currentPage === 'alat-saya.php' ? 'active' : '' ?>">Keranjang Alat</a></li>
        <li><a href="daftarpinjam.php" class="<?= $currentPage === 'daftarpinjam.php' ? 'active' : '' ?>">Pinjaman Saya</a></li>
        <li><a href="pengembalian.php" class="<?= $currentPage === 'pengembalian.php' ? 'active' : '' ?>">Pengembalian</a></li>
        <li><a href="riwayat.php" class="<?= $currentPage === 'riwayat.php' ? 'active' : '' ?>">Riwayat</a></li>
        <li><a href="profil.php" class="<?= $currentPage === 'profil.php' ? 'active' : '' ?>">Profil</a></li>
    </ul>

    <div class="user-actions">
        <form method="POST" action="../auth/logout.php">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <button type="submit" class="logout-btn">Keluar</button>
        </form>
    </div>
</nav>

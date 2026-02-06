<?php
// koleksi.php
include '../config/session.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Koleksi | InventArt</title>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        background: #f9f9ff;
        color: #1E1E1E;
    }

    .koleksi-section {
        padding: 40px 100px;
        min-height: 100vh;
    }

    .koleksi-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .koleksi-header h2 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .koleksi-header p {
        color: #666;
    }

    .filter-bar {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }

    .filter-bar input,
    .filter-bar select {
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
    }

    .koleksi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        justify-items: center;
    }

    @media (max-width: 992px) {
        .koleksi-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 576px) {
        .koleksi-grid { grid-template-columns: 1fr; }
        .koleksi-section { padding: 40px 25px; }
    }

    .koleksi-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        width: 100%;
        max-width: 280px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        opacity: 0;
        animation: fadeUp 0.6s ease forwards;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .koleksi-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 8px 25px rgba(108, 99, 255, 0.15);
    }

    .koleksi-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }

    .koleksi-info {
        padding: 20px;
        flex-grow: 1;
    }

    .koleksi-info h3 {
        font-size: 1.1rem;
        margin-bottom: 8px;
    }

    .koleksi-info p {
        font-size: 0.9rem;
        color: #666;
        margin-bottom: 16px;
    }

    .koleksi-buttons {
        display: flex;
        gap: 10px;
    }

    .koleksi-buttons button {
        flex: 1;
        padding: 10px 0;
        border: none;
        border-radius: 25px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-pinjam {
        background: #6C63FF;
        color: white;
    }

    .btn-pinjam:hover {
        background: #5a56e6;
    }

    .btn-pinjam.disabled {
        background: #ccc;
        color: #666;
        cursor: not-allowed;
    }

    .btn-pinjam.disabled:hover {
        background: #ccc;
    }

    .btn-detail {
        background: #f0f0f5;
    }

    .btn-detail:hover {
        background: #e6e4ff;
        color: #6C63FF;
    }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="koleksi-section">
    <div class="koleksi-header">
        <h2>Koleksi Alat Seni</h2>
        <p>Temukan berbagai alat kreatif yang dapat kamu pinjam ✨</p>
    </div>

    <div class="filter-bar">
        <input type="text" id="searchInput" placeholder="Cari nama alat...">
        <select id="kategoriFilter">
            <option value="all">Semua Kategori</option>
            <option value="musik">Alat Musik</option>
            <option value="lukis">Alat Lukis</option>
            <option value="fotografi">Fotografi</option>
            <option value="kostum">Kostum Seni</option>
        </select>
    </div>

    <div class="koleksi-grid" id="koleksiGrid">
        <?php
        require '../config/database.php';

        // Query untuk mendapatkan data alat dengan kategori
        $sql_alat = "SELECT a.id, a.nama, a.stok, a.status, a.gambar, k.nama as kategori_nama
                     FROM alat a
                     LEFT JOIN kategori k ON a.kategori_id = k.id
                     WHERE a.status = 'Tersedia'
                     ORDER BY a.created_at DESC";
        $result_alat = $conn->query($sql_alat);

        if ($result_alat->num_rows > 0) {
            while ($alat = $result_alat->fetch_assoc()) {
                $gambar = $alat['gambar'] ? '../documents/images/' . $alat['gambar'] : 'https://picsum.photos/300/200?random=' . $alat['id'];
                ?>
                <div class="koleksi-card"
                     data-nama="<?= htmlspecialchars($alat['nama']) ?>"
                     data-kategori="<?php
                         $kat = strtolower($alat['kategori_nama']);
                         if ($kat == 'alat musik') echo 'musik';
                         elseif ($kat == 'alat lukis') echo 'lukis';
                         elseif ($kat == 'fotografi') echo 'fotografi';
                         elseif ($kat == 'Kostum Seni') echo 'kostum';
                         else echo $kat;
                     ?>">
                    <img src="<?= htmlspecialchars($gambar) ?>">
                    <div class="koleksi-info">
                        <h3><?= htmlspecialchars($alat['nama']) ?></h3>
                        <p>Kategori: <?= htmlspecialchars($alat['kategori_nama']) ?></p>
                        <p>Stok: <?= htmlspecialchars($alat['stok']) ?></p>
                        <div class="koleksi-buttons">
                            <?php if ($alat['stok'] > 0): ?>
                                <button class="btn-pinjam" data-id="<?= $alat['id'] ?>">Pinjam</button>
                            <?php else: ?>
                                <button class="btn-pinjam disabled" data-id="<?= $alat['id'] ?>" disabled>Stok Habis</button>
                            <?php endif; ?>
                            <button class="btn-detail">Detail</button>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>Tidak ada alat tersedia saat ini.</p>";
        }
        ?>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
    const searchInput = document.getElementById('searchInput');
    const kategoriFilter = document.getElementById('kategoriFilter');
    const cards = document.querySelectorAll('.koleksi-card');

    function filterKoleksi() {
        const keyword = searchInput.value.toLowerCase();
        const kategori = kategoriFilter.value;

        cards.forEach(card => {
            const nama = card.dataset.nama.toLowerCase();
            const kat = card.dataset.kategori.toLowerCase();
            const tampil = nama.includes(keyword) &&
                (kategori === 'all' || kat === kategori);
            card.style.display = tampil ? 'flex' : 'none';
        });
    }

    searchInput.addEventListener('input', filterKoleksi);
    kategoriFilter.addEventListener('change', filterKoleksi);

    window.addEventListener('load', () => {
        cards.forEach((card, i) => {
            setTimeout(() => card.style.opacity = '1', i * 80);
        });
    });

    // Handle pinjam button clicks
    document.querySelectorAll('.btn-pinjam:not(.disabled)').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            fetch('add_to_cart.php?id=' + encodeURIComponent(id), {
                credentials: 'include',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert(data.message);
                    } else if (data.status === 'info') {
                        alert(data.message);
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Error adding to cart');
                });
        });
    });
</script>

</body>
</html>

<?php
include '../config/session.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InventArt | Peminjaman Alat Seni</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            color: #1E1E1E;
            background-color: #fff;
            line-height: 1.7;
        }

        h1, h2, h3 {
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.5px;
        }

        h1 { font-size: 3rem; font-weight: 700; }
        h2 { font-size: 2.4rem; font-weight: 600; }
        h3 { font-size: 1.25rem; font-weight: 600; }

        p { color: #555; }

        a { text-decoration: none; }

        .btn {
            background-color: #6C63FF;
            color: white;
            border-radius: 40px;
            padding: 14px 36px;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(108,99,255,0.25);
        }

        .btn:hover {
            background-color: #554FE8;
            transform: translateY(-3px);
        }

        section { padding: 100px 80px; }

        /* HERO */
        #hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 10%;
            min-height: 90vh;
            background: linear-gradient(135deg, #ffffff 0%, #f4f1ff 35%, #e7e3ff 100%);
            position: relative;
        }

        .hero-content { max-width: 550px; }

        #hero h1 span { color: #6C63FF; }

        .hero-illustration img {
            width: 500px;
            max-width: 100%;
        }

        /* KATEGORI */
        #kategori { background-color: #F8F7FF; text-align: center; }

        .kategori-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 30px;
            max-width: 1100px;
            margin: auto;
        }

        .kategori-card {
            background: white;
            border-radius: 20px;
            padding: 40px 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        /* ABOUT */
        #about {
            display: flex;
            gap: 50px;
            max-width: 1200px;
            margin: auto;
            align-items: center;
        }

        #about img {
            width: 400px;
            max-width: 100%;
        }

        /* POPULAR */
        #popular { background-color: #F8F7FF; text-align: center; }

        .alat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 30px;
            max-width: 1100px;
            margin: auto;
        }

        .alat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .alat-card img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            section { padding: 60px 25px; }
            #hero { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

<?php include '../user/navbar.php'; ?>

<!-- HERO -->
<section id="hero" data-aos="fade-up">
    <div class="hero-content">
        <h1>Temukan & Pinjam <span>Alat Seni</span> dengan Mudah</h1>
        <p>Platform peminjaman alat seni untuk mendukung kreativitas tanpa batas.</p>
        <a href="#kategori" class="btn">Jelajahi Alat Seni</a>
    </div>

    <div class="hero-illustration">
        <img src="../documents/images/landing.png" alt="Ilustrasi Seni">
    </div>
</section>

<!-- KATEGORI -->
<section id="kategori">
    <h2 data-aos="fade-up">Kategori Alat yang Dapat Dipinjam</h2>
    <div class="kategori-grid">
        <div class="kategori-card">🎨 <h3>Alat Lukis</h3><p>Kuas dan kanvas</p></div>
        <div class="kategori-card">🎶 <h3>Alat Musik</h3><p>Gitar & keyboard</p></div>
        <div class="kategori-card">📸 <h3>Fotografi</h3><p>Kamera & tripod</p></div>
        <div class="kategori-card">🎭 <h3>Kostum Seni</h3><p>Properti pentas</p></div>
    </div>
</section>

<!-- ABOUT -->
<section id="about">
    <div>
        <h2>Tentang <span style="color:#6C63FF;">InventArt</span></h2>
        <p>InventArt adalah sistem peminjaman alat seni untuk mahasiswa dan komunitas kreatif.</p>
    </div>
    <img src="../documents/images/tes1.png" alt="Tentang InventArt">
</section>

<!-- POPULAR -->
<section id="popular">
    <h2>Beberapa Alat Populer</h2>
    <div class="alat-grid">
        <div class="alat-card"><img src="../documents/images/gitar.jpg"><h3>Gitar Akustik</h3></div>
        <div class="alat-card"><img src="../documents/images/kamera.png"><h3>Kamera DSLR</h3></div>
        <div class="alat-card"><img src="../documents/images/standlukis.jpg"><h3>Stand Lukis</h3></div>
        <div class="alat-card"><img src="../documents/images/kostumputri.png"><h3>Kostum Putri</h3></div>
    </div>

    <a href="koleksi.php" class="btn" style="margin-top:50px;">Lihat Semua Alat</a>
</section>

<?php include '../user/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({ duration: 800, once: true });</script>

</body>
</html>

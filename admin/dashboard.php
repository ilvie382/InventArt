<?php
require '../config/database.php';

// ====== DATA STATISTIK DARI DATABASE ======

// Total Barang (dari tabel alat)
$sql_totalBarang = "SELECT COUNT(*) as total FROM alat";
$result_totalBarang = $conn->query($sql_totalBarang);
$totalBarang = $result_totalBarang->fetch_assoc()['total'];

// Total User (dari tabel users dengan role 'user')
$sql_totalUser = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$result_totalUser = $conn->query($sql_totalUser);
$totalUser = $result_totalUser->fetch_assoc()['total'];

// Barang Dipinjam (dari tabel peminjaman dengan status 'Dipinjam')
$sql_barangDipinjam = "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'Dipinjam'";
$result_barangDipinjam = $conn->query($sql_barangDipinjam);
$barangDipinjam = $result_barangDipinjam->fetch_assoc()['total'];

// Data grafik peminjaman bulanan dari database
$sql_grafik = "SELECT MONTH(tanggal_pinjam) as bulan, YEAR(tanggal_pinjam) as tahun, COUNT(*) as jumlah
               FROM peminjaman
               WHERE YEAR(tanggal_pinjam) = YEAR(CURDATE())
               GROUP BY MONTH(tanggal_pinjam), YEAR(tanggal_pinjam)
               ORDER BY bulan";
$result_grafik = $conn->query($sql_grafik);

$bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$dataPeminjaman = array_fill(0, 12, 0); // Inisialisasi array dengan 0 untuk 12 bulan

if ($result_grafik->num_rows > 0) {
    while ($row = $result_grafik->fetch_assoc()) {
        $index = $row['bulan'] - 1; // Bulan dimulai dari 1, array dari 0
        $dataPeminjaman[$index] = (int)$row['jumlah'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | InventArt</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #f9f9ff;
            color: #1E1E1E;
        }

        @media(min-width:768px){
            .admin-content {
                margin-left: 260px;
                padding: 40px 40px 40px 60px;
            }
        }

        .dashboard-header {
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 50px;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(108,99,255,0.08);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin: 0;
            font-size: 1rem;
            color: #666;
            font-weight: 500;
        }

        .card p {
            font-size: 1.8rem;
            font-weight: 700;
            margin-top: 10px;
            color: #6C63FF;
        }

        .chart-container {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(108,99,255,0.08);
        }

        h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <?php include 'sidebar.php'; ?>

    <main class="admin-content">
        <div class="dashboard-header">
            <h1>Dashboard Admin</h1>
            <p>Ringkasan Inventaris & Aktivitas Peminjaman</p>
        </div>

        <!-- KARTU STATISTIK -->
        <div class="cards">
            <div class="card">
                <h3>Total Barang</h3>
                <p><?= $totalBarang ?></p>
            </div>
            <div class="card">
                <h3>Total User</h3>
                <p><?= $totalUser ?></p>
            </div>
            <div class="card">
                <h3>Barang Dipinjam</h3>
                <p><?= $barangDipinjam ?></p>
            </div>
        </div>

        <!-- GRAFIK -->
        <div class="chart-container">
            <h3>Grafik Peminjaman Bulanan</h3>
            <canvas id="peminjamanChart"></canvas>
        </div>
    </main>

    <script>
        const ctx = document.getElementById('peminjamanChart').getContext('2d');
        const peminjamanChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($bulan) ?>,
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: <?= json_encode($dataPeminjaman) ?>,
                    backgroundColor: 'rgba(108,99,255,0.2)',
                    borderColor: '#6C63FF',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#6C63FF'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' peminjaman';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 5 }
                    }
                }
            }
        });
    </script>

</body>
</html>

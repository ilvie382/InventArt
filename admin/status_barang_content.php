<?php
require '../config/database.php';

// Query to get the number of categories
$sql_kategori = "SELECT COUNT(*) as total_kategori FROM kategori";
$result_kategori = $conn->query($sql_kategori);
$jumlahKategori = $result_kategori->fetch_assoc()['total_kategori'];

// Query to get the total stock of all items
$sql_total_stok = "SELECT SUM(stok) as total_stok FROM alat";
$result_total_stok = $conn->query($sql_total_stok);
$totalBarang = $result_total_stok->fetch_assoc()['total_stok'];

// Query to get stock per category for the chart
$sql_stok_per_kategori = "SELECT k.nama as kategori, SUM(a.stok) as total_stok
                          FROM kategori k
                          LEFT JOIN alat a ON k.id = a.kategori_id
                          GROUP BY k.id, k.nama
                          ORDER BY k.nama";
$result_stok_per_kategori = $conn->query($sql_stok_per_kategori);
$stokData = [];
$labels = [];
while ($row = $result_stok_per_kategori->fetch_assoc()) {
    $labels[] = $row['kategori'];
    $stokData[] = (int)$row['total_stok'];
}
?>

<div class="dashboard-header">
    <h1>Status Barang</h1>
    <p>Lihat status alat berdasarkan kategori, stok, dan tanggal</p>
</div>

<div class="cards">
    <div class="card">
        <h3>Jumlah Kategori</h3>
        <p><?php echo $jumlahKategori; ?></p>
    </div>
    <div class="card">
        <h3>Total Barang</h3>
        <p><?php echo $totalBarang; ?></p>
    </div>
</div>

<div class="chart-container">
    <h3>Stok Alat per Kategori</h3>
    <canvas id="stokChart"></canvas>
</div>

<div class="table-container">
    <h3>Barang yang Sedang Dipinjam</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Alat</th>
                <th>Jumlah Dipinjam</th>
                <th>Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql_borrowed = "SELECT a.nama as nama_alat, COUNT(p.id) as jumlah_dipinjam, u.name as nama_peminjam,
                                   p.tanggal_pinjam, p.tanggal_kembali
                            FROM peminjaman p
                            JOIN alat a ON p.alat_id = a.id
                            JOIN users u ON p.user_id = u.id
                            WHERE p.status = 'Disetujui'
                            GROUP BY a.id, a.nama, u.name, p.tanggal_pinjam, p.tanggal_kembali
                            ORDER BY p.tanggal_pinjam DESC";
            $result_borrowed = $conn->query($sql_borrowed);
            if ($result_borrowed->num_rows > 0) {
                while ($row = $result_borrowed->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['nama_alat']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jumlah_dipinjam']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_peminjam']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['tanggal_pinjam']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['tanggal_kembali']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align: center;'>Tidak ada barang yang sedang dipinjam</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
const ctx = document.getElementById('stokChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Stok Alat',
            data: <?php echo json_encode($stokData); ?>,
            backgroundColor: '#6C63FF'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

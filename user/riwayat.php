<?php
include '../config/session.php';
require '../config/database.php';

// Query untuk mendapatkan data peminjaman user yang sedang login, hanya status peminjaman
$user_id = $_SESSION['user']['id'];
$sql_peminjaman = "SELECT p.id, a.nama as nama_alat, p.jumlah, p.tanggal_pinjam, p.tanggal_kembali, p.status
                   FROM peminjaman p
                   JOIN alat a ON p.alat_id = a.id
                   WHERE p.user_id = ? AND p.status IN ('Pending', 'Disetujui', 'Ditolak')
                   ORDER BY p.created_at DESC";
$stmt = $conn->prepare($sql_peminjaman);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$dataPinjaman = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Determine status
        $status = $row['status'];
        if ($status == 'Pending') {
            $status = 'Diajukan';
        } elseif ($status == 'Disetujui') {
            $status = 'Disetujui';
        } elseif ($status == 'Ditolak') {
            $status = 'Ditolak';
        }
        $dataPinjaman[] = [
            'nama' => $row['nama_alat'],
            'pinjam' => $row['tanggal_pinjam'],
            'kembali' => $row['tanggal_kembali'],
            'status' => $status
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Alat yang Dipinjam | InventArt</title>

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #f9f9ff;
    color: #1E1E1E;
}
.pinjaman-section {
    padding: 40px 80px;
    min-height: 90vh;
}
.pinjaman-header {
    text-align: center;
    margin-bottom: 50px;
}
.table-container {
    background: #fff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 8px 20px rgba(108,99,255,0.08);
    max-width: 1100px;
    margin: 0 auto;
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
}
thead {
    background-color: #6C63FF;
    color: white;
}
th, td {
    padding: 16px 20px;
    text-align: left;
}
tbody tr:nth-child(even) {
    background-color: #f9f9ff;
}
.status {
    padding: 6px 14px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.9rem;
}
.status.dipinjam {
    background: rgba(255, 193, 7, 0.15);
    color: #e0a800;
}
.status.dikembalikan {
    background: rgba(40, 167, 69, 0.15);
    color: #28a745;
}
.status.ditolak {
    background: rgba(220, 53, 69, 0.15);
    color: #dc3545;
}
@media (max-width: 768px) {
    .pinjaman-section {
        padding: 60px 25px;
    }
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="pinjaman-section">
    <div class="pinjaman-header">
        <h2>Daftar Alat yang Sudah Dipinjam</h2>
        <p>Berikut adalah alat-alat yang kamu pinjam melalui platform InventArt 🎨</p>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama Alat</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dataPinjaman as $item): 
                    $statusClass = strtolower($item['status']);
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['nama']) ?></td>
                    <td><?= htmlspecialchars($item['pinjam']) ?></td>
                    <td><?= htmlspecialchars($item['kembali']) ?></td>
                    <td>
                        <span class="status <?= $statusClass ?>">
                            <?= htmlspecialchars($item['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>

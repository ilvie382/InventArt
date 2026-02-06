<?php
// daftarpinjam.php
include '../config/session.php';

require '../config/database.php';

// Handle POST request for loan submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaPeminjam = $_POST['namaPeminjam'];
    $tanggalPinjam = $_POST['tanggal_pinjam'];
    $tanggalKembali = $_POST['tanggal_kembali'];
    $alatData = json_decode($_POST['alatData'], true);

    $userId = $_SESSION['user']['id'];

    $success = true;
    $errors = [];

    foreach ($alatData as $alat) {
        $alatId = $alat['id'];

        // Insert into peminjaman table
        $sql = "INSERT INTO peminjaman (user_id, alat_id, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, 'Pending')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiss", $userId, $alatId, $tanggalPinjam, $tanggalKembali);

        if (!$stmt->execute()) {
            $success = false;
            $errors[] = "Error inserting loan for alat ID $alatId: " . $stmt->error;
        }
        $stmt->close();
    }

    if ($success) {
        // Clear cart after successful submission
        $delete_cart_sql = "DELETE FROM cart WHERE user_id = ?";
        $delete_cart_stmt = $conn->prepare($delete_cart_sql);
        $delete_cart_stmt->bind_param("i", $userId);
        $delete_cart_stmt->execute();
        $delete_cart_stmt->close();

        echo json_encode(['status' => 'success', 'message' => 'Peminjaman berhasil diajukan!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . implode(', ', $errors)]);
    }
    exit;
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
        min-height: 100vh;
    }

    .pinjaman-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .pinjaman-header h2 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .pinjaman-header p {
        color: #666;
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

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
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

    tbody tr:hover {
        background-color: #f0eeff;
        transform: scale(1.01);
    }

    .status {
        padding: 6px 14px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
    }

    .status.dipinjam {
        background: rgba(255,193,7,0.15);
        color: #e0a800;
    }

    .status.diproses {
        background: rgba(0,123,255,0.15);
        color: #007bff;
    }

    .status.diajukan {
        background: rgba(255,193,7,0.15);
        color: #e0a800;
    }

    .status.disetujui {
        background: rgba(40,167,69,0.15);
        color: #28a745;
    }

    .status.ditolak {
        background: rgba(220, 53, 69, 0.15);
        color: #dc3545;
    }

    .aksi-btn {
        padding: 6px 12px;
        margin-right: 6px;
        border: none;
        border-radius: 8px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-perpanjang {
        background: #6C63FF;
        color: white;
    }

    .btn-perpanjang:hover {
        background: #5848c2;
    }

    .btn-kembalikan {
        background: #28a745;
        color: white;
    }

    .btn-kembalikan:hover {
        background: #218838;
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
        <h2>Peminjaman Alat Saya</h2>
        <p>Berikut adalah alat-alat yang kamu pinjam melalui platform InventArt 🎨</p>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama Peminjam</th>
                    <th>Nama Alat</th>
                    <th>Jumlah Alat</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="tabelPinjaman"></tbody>
        </table>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
    // Load loan history
    function loadLoans() {
        fetch('get_loans.php', { credentials: 'include' })
            .then(response => response.json())
            .then(data => {
                const tabel = document.getElementById('tabelPinjaman');
                tabel.innerHTML = '';

                if (data.length === 0) {
                    tabel.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 20px;">Belum ada peminjaman</td></tr>';
                    return;
                }

                data.forEach(item => {
                    let statusText = item.status;
                    let statusClass = item.status.toLowerCase().replace(' ', '');

                    if (item.status === 'Pending') {
                        statusText = 'Diajukan';
                        statusClass = 'diajukan';
                    }

                    const row = `
                        <tr>
                            <td>${item.nama_peminjam}</td>
                            <td>${item.nama_alat}</td>
                            <td>${item.jumlah}</td>
                            <td>${item.tanggal_pinjam}</td>
                            <td>${item.tanggal_kembali}</td>
                            <td><span class="status ${statusClass}">${statusText}</span></td>
                        </tr>`;
                    tabel.insertAdjacentHTML('beforeend', row);
                });
            })
            .catch(err => {
                console.error(err);
                alert('Error loading loans');
            });
    }

    // Load loans on page load
    loadLoans();
</script>

</body>
</html>

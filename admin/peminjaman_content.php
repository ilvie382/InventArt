<?php
require '../config/database.php';

// Proteksi halaman (opsional tapi disarankan)
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header("Location: login.php");
//     exit;
// }

// Query untuk mendapatkan data peminjaman aktif (status 'Pending', 'Disetujui' atau 'Dipinjam') dengan join ke users dan alat, mengecualikan yang sudah diajukan pengembalian
$sql_peminjaman = "SELECT p.id, u.name as nama_user, a.nama as nama_alat,
                          p.tanggal_pinjam, p.tanggal_kembali, p.status, COUNT(*) as jumlah_alat
                   FROM peminjaman p
                   JOIN users u ON p.user_id = u.id
                   JOIN alat a ON p.alat_id = a.id
                   WHERE p.status IN ('Pending', 'Disetujui', 'Dipinjam')
                   AND NOT EXISTS (
                       SELECT 1 FROM pengembalian pg
                       WHERE pg.peminjaman_id = p.id
                       AND pg.status IN ('Menunggu Verifikasi Admin', 'Dikembalikan')
                   )
                   GROUP BY p.user_id, p.alat_id, p.tanggal_pinjam, p.tanggal_kembali, p.status
                   ORDER BY p.created_at DESC";
$result_peminjaman = $conn->query($sql_peminjaman);
$dataPeminjaman = [];
if ($result_peminjaman->num_rows > 0) {
    while ($row = $result_peminjaman->fetch_assoc()) {
        $dataPeminjaman[] = $row;
    }
}
?>

<style>
    .status {
        padding: 6px 14px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
    }

    .status.disetujui {
        background: rgba(40, 167, 69, 0.15);
        color: #28a745;
    }

    .status.ditolak {
        background: rgba(220, 53, 69, 0.15);
        color: #dc3545;
    }

    .status.pending {
        background: rgba(255, 193, 7, 0.15);
        color: #e0a800;
    }

    .status.dipinjam {
        background: rgba(255, 193, 7, 0.15);
        color: #e0a800;
    }

    .status.dikembalikan {
        background: rgba(40, 167, 69, 0.15);
        color: #28a745;
    }
</style>

<div class="dashboard-header">
    <h1>Peminjaman Barang</h1>
    <p>Kelola permintaan peminjaman dari user</p>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Nama Alat</th>
                <th>Jumlah Alat</th>
                <th>Tanggal Pinjam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataPeminjaman as $pinjam): ?>
            <tr>
                <td><?= htmlspecialchars($pinjam['nama_user']) ?></td>
                <td><?= htmlspecialchars($pinjam['nama_alat']) ?></td>
                <td><?= htmlspecialchars($pinjam['jumlah_alat']) ?></td>
                <td><?= htmlspecialchars($pinjam['tanggal_pinjam']) ?></td>
                <td>
                    <?php
                    $statusClass = strtolower($pinjam['status']);
                    $statusClass = str_replace(' ', '', $statusClass);
                    ?>
                    <span class="status <?= $statusClass ?>">
                        <?= htmlspecialchars($pinjam['status']) ?>
                    </span>
                </td>
                <td>
                    <button class="aksi-btn btn-perpanjang" onclick="setujuiPeminjaman(<?= $pinjam['id'] ?>)">Setujui</button>
                    <button class="aksi-btn" style="background: #dc3545; color: white;" onclick="tolakPeminjaman(<?= $pinjam['id'] ?>)">Tolak</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    function setujuiPeminjaman(loanId) {
        if (confirm('Apakah Anda yakin ingin menyetujui peminjaman ini?')) {
            fetch('approve_loan.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'loan_id=' + loanId
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.message);
                    location.reload(); // Reload to update the table
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error approving loan');
            });
        }
    }

    function tolakPeminjaman(loanId) {
        if (confirm('Apakah Anda yakin ingin menolak peminjaman ini?')) {
            fetch('reject_loan.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'loan_id=' + loanId
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.message);
                    location.reload(); // Reload to update the table
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error rejecting loan');
            });
        }
    }
</script>

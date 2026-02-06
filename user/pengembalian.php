<?php
include '../config/session.php';
require '../config/database.php';

// Query untuk mendapatkan data peminjaman user yang sedang login dengan info pengembalian jika ada
$user_id = $_SESSION['user']['id'];
$sql_peminjaman = "SELECT p.id, a.nama as nama_alat, p.jumlah, p.tanggal_pinjam, p.tanggal_kembali as tanggal_harus_kembali,
                          pg.tanggal_pengembalian, p.status, pg.status as pg_status
                   FROM peminjaman p
                   JOIN alat a ON p.alat_id = a.id
                   LEFT JOIN pengembalian pg ON p.id = pg.peminjaman_id
                   WHERE p.user_id = ? AND p.status IN ('Disetujui', 'Dipinjam', 'Dikembalikan', 'Pengembalian Ditolak')
                   ORDER BY p.created_at DESC";
$stmt = $conn->prepare($sql_peminjaman);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$dataPeminjaman = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Determine status based on current date and return status
        $today = date('Y-m-d');
        $status = $row['status'];

        if ($status == 'Pengembalian Ditolak') {
            $status = 'Pengembalian Ditolak';
        } elseif (!is_null($row['tanggal_pengembalian'])) {
            // If a pengembalian record exists, check pg_status
            if ($row['pg_status'] == 'Disetujui') {
                $status = 'Dikembalikan';
            } elseif ($row['pg_status'] == 'Ditolak') {
                $status = 'Pengembalian Ditolak';
            } else {
                $status = 'Menunggu Verifikasi Admin';
            }
        } elseif ($status == 'Disetujui' || $status == 'Dipinjam') {
            if ($today > $row['tanggal_harus_kembali']) {
                $status = 'Terlambat';
            } else {
                $status = 'Menunggu Pengembalian';
            }
        } else {
            $status = 'Menunggu Verifikasi Admin';
        }
        $row['status_pengembalian'] = $status;
        $dataPeminjaman[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengembalian Barang | InventArt</title>

<style>
/* === CSS tetap sama === */
    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        background: #f9f9ff;
        color: #1E1E1E;
    }
    .pengembalian-section {
     padding: 40px 80px;
     min-height: 100vh;
    }
    .pengembalian-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .pengembalian-header h2 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .pengembalian-header p {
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
    .status.dikembalikan {
        background: rgba(40, 167, 69, 0.15);
        color: #28a745;
    }
    .status.proses-pengembalian {
        background: rgba(0, 123, 255, 0.15);
        color: #007bff;
    }
    .status.menunggu-pengembalian {
        background: rgba(255, 193, 7, 0.15);
        color: #ffc107;
    }
    .status.menunggu-verifikasi {
        background: rgba(0, 123, 255, 0.15);
        color: #007bff;
    }
    .status.menunggu-verifikasi-admin {
        background: rgba(0, 123, 255, 0.15);
        color: #007bff;
    }
    .status.terlambat {
        background: rgba(220, 53, 69, 0.15);
        color: #dc3545;
    }
    .status.pengembalian-diterima {
        background: rgba(40, 167, 69, 0.15);
        color: #28a745;
    }
    .aksi-btn {
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.9rem;
        margin: 2px;
    }
    .btn-primary {
        background: #6C63FF;
        color: white;
    }
    .btn-secondary {
        background: #28a745;
        color: white;
    }
    .btn-info {
        background: #6C63FF;
        color: white;
    }
    .btn-gray {
        background: #ccc;
        color: #666;
        cursor: not-allowed;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        justify-content: center;
        align-items: center;
    }
    .modal-content {
        background-color: #fff;
        border-radius: 16px;
        padding: 30px;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
        box-shadow: 0 8px 20px rgba(108,99,255,0.2);
    }
    .close {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        color: #aaa;
    }
    .close:hover {
        color: #000;
    }
    .modal-header {
        margin-bottom: 20px;
        text-align: center;
    }
    .modal-header h3 {
        color: #6C63FF;
        font-size: 1.5rem;
        font-weight: 700;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #333;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        box-sizing: border-box;
    }
    .form-group input[readonly] {
        background-color: #f9f9ff;
        color: #666;
    }
    .checkbox-group {
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }
    .checkbox-group input {
        margin-right: 10px;
        width: auto;
    }
    .checkbox-group label {
        margin-bottom: 0;
        font-weight: normal;
    }
    .modal-actions {
        text-align: center;
        margin-top: 20px;
    }
    .btn-submit {
        background: #28a745;
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 1rem;
        margin-right: 10px;
    }
    .btn-submit:hover {
        background: #218838;
    }
    .btn-cancel {
        background: #dc3545;
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 1rem;
    }
    .btn-cancel:hover {
        background: #c82333;
    }
</style>

<script>
function openReturnModal(peminjamanId, namaAlat, jumlah, tanggalPinjam, tanggalHarusKembali) {
    document.getElementById('peminjamanId').value = peminjamanId;
    document.getElementById('modalNamaAlat').value = namaAlat;
    document.getElementById('modalJumlah').value = jumlah;
    document.getElementById('modalTanggalPinjam').value = tanggalPinjam;
    document.getElementById('modalTanggalHarusKembali').value = tanggalHarusKembali;
    document.getElementById('modalTanggalPengembalian').value = new Date().toISOString().split('T')[0];
    document.getElementById('returnModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('returnModal').style.display = 'none';
    document.getElementById('returnForm').reset();
}

function submitReturn() {
    const form = document.getElementById('returnForm');
    const formData = new FormData(form);

    // Basic validation
    const tanggal_pengembalian = formData.get('tanggal_pengembalian');
    const foto_bukti = formData.get('foto_bukti');
    const pernyataan = document.getElementById('modalPernyataan').checked;

    if (!tanggal_pengembalian || !foto_bukti || !pernyataan) {
        alert('Harap lengkapi semua field yang diperlukan.');
        return;
    }

    // Submit via AJAX or form submission
    // For now, we'll use a simple form submission
    form.action = 'submit_pengembalian.php'; // You'll need to create this file
    form.method = 'POST';
    form.submit();
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('returnModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="pengembalian-section">
    <div class="pengembalian-header">
        <h2>Pengembalian Barang</h2>
        <p>Berikut adalah barang yang baru saja dikembalikan atau sedang dalam proses pengembalian.</p>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama Alat</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Harus Kembali</th>
                    <th>Tanggal Pengembalian</th>
                    <th style="width: 180px;">Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dataPeminjaman as $i => $item):
                    $statusClass = strtolower(str_replace(' ', '-', $item['status_pengembalian']));
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['nama_alat']) ?></td>
                    <td><?= htmlspecialchars($item['jumlah']) ?></td>
                    <td><?= htmlspecialchars($item['tanggal_pinjam']) ?></td>
                    <td><?= htmlspecialchars($item['tanggal_harus_kembali']) ?></td>
                    <td><?= htmlspecialchars($item['tanggal_pengembalian'] ?? '-') ?></td>
                    <td>
                        <span class="status <?= $statusClass ?>">
                            <?= htmlspecialchars($item['status_pengembalian']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($item['status_pengembalian'] == 'Menunggu Pengembalian' || $item['status_pengembalian'] == 'Terlambat'): ?>
                            <button class="aksi-btn btn-primary" onclick="openReturnModal(<?= $item['id'] ?>, '<?= htmlspecialchars($item['nama_alat']) ?>', <?= $item['jumlah'] ?>, '<?= $item['tanggal_pinjam'] ?>', '<?= $item['tanggal_harus_kembali'] ?>')">Ajukan Pengembalian</button>
                        <?php elseif ($item['status_pengembalian'] == 'Menunggu Verifikasi Admin'): ?>
                            <button class="aksi-btn btn-gray" disabled>Ajukan Pengembalian</button>
                        <?php elseif ($item['status_pengembalian'] == 'Menunggu Verifikasi'): ?>
                            <button class="aksi-btn btn-secondary">Upload Bukti Foto</button>
                        <?php elseif ($item['status_pengembalian'] == 'Dikembalikan'): ?>
                            <button class="aksi-btn btn-info">Lihat Detail</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include 'footer.php'; ?>

<!-- Modal for Return Submission -->
<div id="returnModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <div class="modal-header">
            <h3>Ajukan Pengembalian Barang</h3>
        </div>
        <form id="returnForm" enctype="multipart/form-data" onsubmit="event.preventDefault(); submitReturn();">
            <input type="hidden" id="peminjamanId" name="peminjaman_id">

            <!-- Read-only Information -->
            <div class="form-group">
                <label for="modalNamaAlat">Nama Alat</label>
                <input type="text" id="modalNamaAlat" readonly>
            </div>
            <div class="form-group">
                <label for="modalJumlah">Jumlah Dipinjam</label>
                <input type="number" id="modalJumlah" readonly>
            </div>
            <div class="form-group">
                <label for="modalTanggalPinjam">Tanggal Pinjam</label>
                <input type="date" id="modalTanggalPinjam" readonly>
            </div>
            <div class="form-group">
                <label for="modalTanggalHarusKembali">Tanggal Harus Kembali</label>
                <input type="date" id="modalTanggalHarusKembali" readonly>
            </div>

            <!-- User Input -->
            <div class="form-group">
                <label for="modalTanggalPengembalian">Tanggal Pengembalian</label>
                <input type="date" id="modalTanggalPengembalian" name="tanggal_pengembalian" required>
            </div>
            <div class="form-group">
                <label for="modalCatatan">Catatan Pengguna (Opsional)</label>
                <textarea id="modalCatatan" name="catatan" rows="3" placeholder="Contoh: Alat dikembalikan dalam kondisi baik"></textarea>
            </div>
            <div class="form-group">
                <label for="modalFoto">Upload Foto Bukti Alat</label>
                <input type="file" id="modalFoto" name="foto_bukti" accept="image/*" required>
            </div>

            <!-- Checkbox -->
            <div class="checkbox-group">
                <input type="checkbox" id="modalPernyataan" name="pernyataan" required>
                <label for="modalPernyataan">Saya menyatakan alat dikembalikan sesuai kondisi sebenarnya</label>
            </div>

            <!-- Action Buttons -->
            <div class="modal-actions">
                <button type="submit" class="btn-submit">Kirim Pengajuan</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>

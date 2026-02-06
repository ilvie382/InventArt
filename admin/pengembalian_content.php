<?php
require '../config/database.php';

// Query untuk mendapatkan data pengembalian yang menunggu verifikasi admin dengan join ke peminjaman, users, dan alat
$sql_pengembalian = "SELECT pg.id, u.name as nama_peminjam, a.nama as nama_alat,
                            p.jumlah, p.tanggal_pinjam, p.tanggal_kembali as harus_kembali,
                            pg.tanggal_pengembalian, pg.kondisi as kondisi_alat, pg.denda, p.status,
                            pg.catatan as catatan_user, pg.foto_bukti, pg.status as pg_status
                     FROM pengembalian pg
                     JOIN peminjaman p ON pg.peminjaman_id = p.id
                     JOIN users u ON p.user_id = u.id
                     JOIN alat a ON p.alat_id = a.id
                     WHERE pg.status = 'Menunggu Verifikasi Admin'
                     ORDER BY pg.created_at DESC";
$result_pengembalian = $conn->query($sql_pengembalian);
$dataPengembalian = [];
if ($result_pengembalian->num_rows > 0) {
    while ($row = $result_pengembalian->fetch_assoc()) {
        // Set status based on pengembalian status
        if ($row['pg_status'] == 'Dikembalikan') {
            $row['status_pengembalian'] = 'Pengembalian Diterima';
        } elseif ($row['pg_status'] == 'Ditolak') {
            $row['status_pengembalian'] = 'Ditolak';
        } elseif ($row['pg_status'] == 'Menunggu Verifikasi Admin') {
            $row['status_pengembalian'] = 'Menunggu Verifikasi Admin';
        } else {
            $row['status_pengembalian'] = 'Menunggu Verifikasi';
        }
        $dataPengembalian[] = $row;
    }
}
?>

<div class="dashboard-header">
    <h1>Pengembalian Barang</h1>
    <p>Kelola pengembalian barang dari user</p>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Nama Peminjam</th>
                <th>Nama Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Harus Kembali</th>
                <th>Tgl Dikembalikan</th>
                <th>Kondisi Alat</th>
                <th>Denda</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataPengembalian as $kembali): ?>
            <tr>
                <td><?= htmlspecialchars($kembali['nama_peminjam']) ?></td>
                <td><?= htmlspecialchars($kembali['nama_alat']) ?></td>
                <td><?= htmlspecialchars($kembali['jumlah']) ?></td>
                <td><?= htmlspecialchars($kembali['tanggal_pinjam']) ?></td>
                <td><?= htmlspecialchars($kembali['harus_kembali']) ?></td>
                <td><?= htmlspecialchars($kembali['tanggal_pengembalian']) ?></td>
                <td><?= htmlspecialchars($kembali['kondisi_alat']) ?></td>
                <td>Rp <?= number_format($kembali['denda'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($kembali['status_pengembalian']) ?></td>
                <td>
                    <button class="aksi-btn btn-konfirmasi" onclick="openKonfirmasiModal(<?= $kembali['id'] ?>, '<?= htmlspecialchars($kembali['nama_peminjam']) ?>', '<?= htmlspecialchars($kembali['nama_alat']) ?>', <?= $kembali['jumlah'] ?>, '<?= htmlspecialchars($kembali['tanggal_pinjam']) ?>', '<?= htmlspecialchars($kembali['harus_kembali']) ?>', '<?= htmlspecialchars($kembali['tanggal_pengembalian']) ?>', '<?= htmlspecialchars($kembali['catatan_user'] ?? '') ?>', '<?= htmlspecialchars($kembali['foto_bukti'] ?? '') ?>')" <?php if ($kembali['status_pengembalian'] != 'Menunggu Verifikasi Admin') echo 'disabled'; ?>>Konfirmasi</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Konfirmasi Pengembalian -->
<div id="konfirmasiModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeKonfirmasiModal()">&times;</span>
        <div class="modal-header">
            <h3>Konfirmasi Pengembalian</h3>
        </div>
        <form id="konfirmasiForm" method="POST" action="process_konfirmasi_pengembalian.php">
            <input type="hidden" id="modalPengembalianId" name="pengembalian_id">
            <input type="hidden" id="modalAction" name="action">

            <!-- Informasi yang Ditampilkan -->
            <div class="form-group">
                <label>Nama Peminjam</label>
                <input type="text" id="modalNamaPeminjam" readonly>
            </div>
            <div class="form-group">
                <label>Nama Alat</label>
                <input type="text" id="modalNamaAlat" readonly>
            </div>
            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" id="modalJumlah" readonly>
            </div>
            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" id="modalTanggalPinjam" readonly>
            </div>
            <div class="form-group">
                <label>Deadline</label>
                <input type="date" id="modalDeadline" readonly>
            </div>
            <div class="form-group">
                <label>Tanggal Dikembalikan (User)</label>
                <input type="date" id="modalTanggalDikembalikan" readonly>
            </div>
            <div class="form-group">
                <label>Catatan User</label>
                <textarea id="modalCatatanUser" readonly></textarea>
            </div>
            <div class="form-group">
                <label>Foto Bukti</label>
                <div id="modalFotoBukti"></div>
            </div>

            <!-- Input Admin -->
            <div class="form-group">
                <label for="modalKondisiAlat">Kondisi Alat</label>
                <select id="modalKondisiAlat" name="kondisi_alat" required>
                    <option value="Baik">Baik</option>
                    <option value="Rusak Ringan">Rusak Ringan</option>
                    <option value="Rusak Berat">Rusak Berat</option>
                </select>
            </div>
            <div class="form-group">
                <label for="modalDenda">Denda</label>
                <input type="number" id="modalDenda" name="denda" value="0" min="0" required>
            </div>
            <div class="form-group">
                <label for="modalCatatanAdmin">Catatan Admin (Opsional)</label>
                <textarea id="modalCatatanAdmin" name="catatan_admin" rows="3"></textarea>
            </div>

            <!-- Action Buttons -->
            <div class="modal-actions">
                <button type="button" class="btn-submit" onclick="submitKonfirmasi('approve')">Setujui Pengembalian</button>
                <button type="button" class="btn-cancel" onclick="submitKonfirmasi('reject')">Tolak Pengembalian</button>
            </div>
        </form>
    </div>
</div>

<script>
function openKonfirmasiModal(pengembalianId, namaPeminjam, namaAlat, jumlah, tanggalPinjam, deadline, tanggalDikembalikan, catatanUser, fotoBukti) {
    document.getElementById('modalPengembalianId').value = pengembalianId;
    document.getElementById('modalNamaPeminjam').value = namaPeminjam;
    document.getElementById('modalNamaAlat').value = namaAlat;
    document.getElementById('modalJumlah').value = jumlah;
    document.getElementById('modalTanggalPinjam').value = tanggalPinjam;
    document.getElementById('modalDeadline').value = deadline;
    document.getElementById('modalTanggalDikembalikan').value = tanggalDikembalikan;
    document.getElementById('modalCatatanUser').value = catatanUser;
    
    const fotoContainer = document.getElementById('modalFotoBukti');
    if (fotoBukti) {
        fotoContainer.innerHTML = `<img src="../${fotoBukti}" alt="Foto Bukti" style="max-width: 200px; max-height: 200px;">`;
    } else {
        fotoContainer.innerHTML = '<p>Tidak ada foto bukti</p>';
    }
    
    document.getElementById('konfirmasiModal').classList.add('show');
}

function closeKonfirmasiModal() {
    document.getElementById('konfirmasiModal').classList.remove('show');
    document.getElementById('konfirmasiForm').reset();
}

function submitKonfirmasi(action) {
    document.getElementById('modalAction').value = action;
    document.getElementById('konfirmasiForm').submit();
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('konfirmasiModal');
    if (event.target == modal) {
        closeKonfirmasiModal();
    }
}
</script>
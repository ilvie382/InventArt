<?php
$content = '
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
                <button type="button" class="btn-submit" onclick="submitKonfirmasi(\'approve\')">Setujui Pengembalian</button>
                <button type="button" class="btn-cancel" onclick="submitKonfirmasi(\'reject\')">Tolak Pengembalian</button>
            </div>
        </form>
    </div>
</div>

<script>
function openKonfirmasiModal(pengembalianId, namaPeminjam, namaAlat, jumlah, tanggalPinjam, deadline, tanggalDikembalikan, catatanUser, fotoBukti) {
    document.getElementById(\'modalPengembalianId\').value = pengembalianId;
    document.getElementById(\'modalNamaPeminjam\').value = namaPeminjam;
    document.getElementById(\'modalNamaAlat\').value = namaAlat;
    document.getElementById(\'modalJumlah\').value = jumlah;
    document.getElementById(\'modalTanggalPinjam\').value = tanggalPinjam;
    document.getElementById(\'modalDeadline\').value = deadline;
    document.getElementById(\'modalTanggalDikembalikan\').value = tanggalDikembalikan;
    document.getElementById(\'modalCatatanUser\').value = catatanUser;
    
    const fotoContainer = document.getElementById(\'modalFotoBukti\');
    if (fotoBukti) {
        fotoContainer.innerHTML = `<img src="../${fotoBukti}" alt="Foto Bukti" style="max-width: 200px; max-height: 200px;">`;
    } else {
        fotoContainer.innerHTML = \'<p>Tidak ada foto bukti</p>\';
    }
    
    document.getElementById(\'konfirmasiModal\').style.display = \'flex\';
}

function closeKonfirmasiModal() {
    document.getElementById(\'konfirmasiModal\').style.display = \'none\';
    document.getElementById(\'konfirmasiForm\').reset();
}

function submitKonfirmasi(action) {
    document.getElementById(\'modalAction\').value = action;
    document.getElementById(\'konfirmasiForm\').submit();
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById(\'konfirmasiModal\');
    if (event.target == modal) {
        closeKonfirmasiModal();
    }
}
</script>';

file_put_contents('admin/pengembalian_content.php', $content, FILE_APPEND);
echo "Modal appended successfully.";
?>

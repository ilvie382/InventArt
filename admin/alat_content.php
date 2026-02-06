<?php
require '../config/bootstrap.php';
require '../middleware/admin_only.php';
require '../config/database.php';

// Query untuk mendapatkan jumlah alat
$sql_jumlah = "SELECT COUNT(*) as total FROM alat";
$result_jumlah = $conn->query($sql_jumlah);
$jumlahAlat = $result_jumlah->fetch_assoc()['total'];

// Query untuk alat tersedia
$sql_tersedia = "SELECT COUNT(*) as total FROM alat WHERE status = 'Tersedia'";
$result_tersedia = $conn->query($sql_tersedia);
$alatTersedia = $result_tersedia->fetch_assoc()['total'];

// Query untuk alat dipinjam
$sql_dipinjam = "SELECT COUNT(*) as total FROM alat WHERE status = 'Dipinjam'";
$result_dipinjam = $conn->query($sql_dipinjam);
$alatDipinjam = $result_dipinjam->fetch_assoc()['total'];

// Query untuk mendapatkan data alat dengan kategori
$sql_alat = "SELECT a.id, a.nama, k.nama as kategori, a.stok, a.status, a.deskripsi, a.gambar
             FROM alat a
             LEFT JOIN kategori k ON a.kategori_id = k.id
             ORDER BY a.created_at DESC";
$result_alat = $conn->query($sql_alat);
$dataAlat = [];
if ($result_alat->num_rows > 0) {
    while ($row = $result_alat->fetch_assoc()) {
        $dataAlat[] = $row;
    }
}

// Query untuk mendapatkan kategori
$sql_kategori = "SELECT id, nama FROM kategori ORDER BY nama";
$result_kategori = $conn->query($sql_kategori);
$dataKategori = [];
if ($result_kategori->num_rows > 0) {
    while ($row = $result_kategori->fetch_assoc()) {
        $dataKategori[] = $row;
    }
}
?>

<div class="dashboard-header">
    <h1>Kelola Alat</h1>
    <p>Tambah, ubah, atau hapus alat di InventArt</p>
</div>

<?php
if (isset($_SESSION['error'])) {
    echo '<div style="color: red; margin-bottom: 20px; padding: 10px; border: 1px solid red; background: #ffe6e6;">' . htmlspecialchars($_SESSION['error']) . '</div>';
    unset($_SESSION['error']);
}
if (isset($_SESSION['success'])) {
    echo '<div style="color: green; margin-bottom: 20px; padding: 10px; border: 1px solid green; background: #e6ffe6;">' . htmlspecialchars($_SESSION['success']) . '</div>';
    unset($_SESSION['success']);
}
?>

<div class="cards">
    <div class="card">
        <h3>Jumlah Alat</h3>
        <p><?= $jumlahAlat ?></p>
    </div>
    <div class="card">
        <h3>Alat Tersedia</h3>
        <p><?= $alatTersedia ?></p>
    </div>
    <div class="card">
        <h3>Alat Dipinjam</h3>
        <p><?= $alatDipinjam ?></p>
    </div>
</div>

<div class="table-container">
    <div style="margin-bottom: 20px;">
        <button id="btnTambah" class="aksi-btn" style="background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">Tambah Alat</button>
    </div>

    <!-- Modal Tambah Alat -->
    <div id="modalTambah" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h3>Tambah Alat Baru</h3>
            <form id="formTambah" action="alat_add_process.php" method="POST" enctype="multipart/form-data">
                <div>
                    <label for="nama">Nama Alat:</label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                <div>
                    <label for="kategori_id">Kategori:</label>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($dataKategori as $kategori): ?>
                            <option value="<?= $kategori['id'] ?>"><?= htmlspecialchars($kategori['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="stok">Stok:</label>
                    <input type="number" id="stok" name="stok" min="0" required>
                </div>
                <div>
                    <label for="status">Status:</label>
                    <select id="status" name="status" required>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Dipinjam">Dipinjam</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                </div>
                <div>
                    <label for="gambar">Gambar:</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                </div>
                <div>
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"></textarea>
                </div>
                <div class="button-group">
                    <button type="button" id="btnBatalTambah">Batal</button>
                    <button type="submit">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Alat -->
    <div id="modalEdit" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModalEdit">&times;</span>
            <h3>Edit Alat</h3>
            <form id="formEdit" action="alat_edit_process.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="edit_id" name="id">
                <div>
                    <label for="edit_nama">Nama Alat:</label>
                    <input type="text" id="edit_nama" name="nama" required>
                </div>
                <div>
                    <label for="edit_kategori_id">Kategori:</label>
                    <select id="edit_kategori_id" name="kategori_id" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($dataKategori as $kategori): ?>
                            <option value="<?= $kategori['id'] ?>"><?= htmlspecialchars($kategori['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="edit_stok">Stok:</label>
                    <input type="number" id="edit_stok" name="stok" min="0" required>
                </div>
                <div>
                    <label for="edit_status">Status:</label>
                    <select id="edit_status" name="status" required>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Dipinjam">Dipinjam</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                </div>
                <div>
                    <label for="edit_gambar">Gambar:</label>
                    <input type="file" id="edit_gambar" name="gambar" accept="image/*">
                </div>
                <div>
                    <label for="edit_deskripsi">Deskripsi:</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                </div>
                <div class="button-group">
                    <button type="button" id="btnBatalEdit">Batal</button>
                    <button type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataAlat as $alat): ?>
            <tr>
                <td>
                    <?php if ($alat['gambar']): ?>
                        <img src="../documents/images/<?= htmlspecialchars($alat['gambar']) ?>" alt="Gambar Alat" style="width: 50px; height: 50px; object-fit: cover;">
                    <?php else: ?>
                        Tidak ada gambar
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($alat['nama']) ?></td>
                <td><?= htmlspecialchars($alat['kategori']) ?></td>
                <td><?= $alat['stok'] ?></td>
                <td><?= htmlspecialchars($alat['status']) ?></td>
                <td><?= htmlspecialchars($alat['deskripsi'] ?? '') ?></td>
                <td>
                    <button class="aksi-btn btn-edit" data-id="<?= $alat['id'] ?>" style="background: #007bff; color: white; margin-right: 5px;">Edit</button>
                    <button class="aksi-btn btn-delete" data-id="<?= $alat['id'] ?>" style="background: #dc3545; color: white;">Hapus</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    // Function to close modal with animation
    function closeModal() {
        modal.classList.add('closing');
        modal.classList.remove('show');
        setTimeout(function() {
            modal.classList.remove('closing');
            // Reset form when modal is closed
            document.getElementById('formTambah').reset();
        }, 300); // Match the animation duration
    }

    // Function to close edit modal with animation
    function closeModalEdit() {
        modalEdit.classList.add('closing');
        modalEdit.classList.remove('show');
        setTimeout(function() {
            modalEdit.classList.remove('closing');
            // Reset form when modal is closed
            document.getElementById('formEdit').reset();
        }, 300); // Match the animation duration
    }

    // Get the modal
    var modal = document.getElementById('modalTambah');

    // Get the button that opens the modal
    var btn = document.getElementById('btnTambah');

    // Get the <span> element that closes the modal
    var span = document.getElementById('closeModal');

    // Get the cancel button
    var btnBatal = document.getElementById('btnBatalTambah');

    // When the user clicks the button, open the modal
    btn.onclick = function() {
        modal.classList.add('show');
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        closeModal();
    }

    // When the user clicks on cancel button, close the modal
    btnBatal.onclick = function() {
        closeModal();
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modal) {
            closeModal();
        }
        if (event.target == modalEdit) {
            closeModalEdit();
        }
    }

    // Handle form submission with AJAX
    document.getElementById('formTambah').addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent default form submission

        var formData = new FormData(this);

        fetch('alat_add_process.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Success, close modal and refresh the page to update the table
                closeModal();
                location.reload(); // Refresh to update the table
            } else {
                // Error, show message
                alert(data.message);
            }
        })
       .catch(err => {
            console.error(err);
            alert('ERROR SERVER, cek console');
        });

    });

    // Get the edit modal
    var modalEdit = document.getElementById('modalEdit');

    // Get the <span> element that closes the edit modal
    var spanEdit = document.getElementById('closeModalEdit');

    // Get the cancel button for edit modal
    var btnBatalEdit = document.getElementById('btnBatalEdit');

    // When the user clicks on <span> (x), close the edit modal
    spanEdit.onclick = function() {
        closeModalEdit();
    }

    // When the user clicks on cancel button, close the edit modal
    btnBatalEdit.onclick = function() {
        closeModalEdit();
    }

    // Handle edit button clicks
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            // Fetch data from server
            fetch('alat_get.php?id=' + encodeURIComponent(id))
                .then(response => response.json())
                .then(data => {
                    // Populate the edit form
                    document.getElementById('edit_id').value = data.id;
                    document.getElementById('edit_nama').value = data.nama;
                    document.getElementById('edit_kategori_id').value = data.kategori_id;
                    document.getElementById('edit_stok').value = data.stok;
                    document.getElementById('edit_status').value = data.status;
                    document.getElementById('edit_deskripsi').value = data.deskripsi || '';
                    // Show the modal
                    modalEdit.classList.add('show');
                })
                .catch(err => {
                    console.error(err);
                    alert('ERROR SERVER, cek console');
                });
        });
    });

    // Handle edit form submission with AJAX
    document.getElementById('formEdit').addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent default form submission

        var formData = new FormData(this);

        fetch('alat_edit_process.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Success, close modal and refresh the page to update the table
                closeModalEdit();
                location.reload(); // Refresh to update the table
            } else {
                // Error, show message
                alert(data.message);
            }
        })
       .catch(err => {
            console.error(err);
            alert('ERROR SERVER, cek console');
        });

    });

    // Handle delete button clicks
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            if (confirm('Apakah Anda yakin ingin menghapus alat ini?')) {
                fetch('alat_delete_process.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: 'id=' + encodeURIComponent(id)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert(data.message);
                        location.reload(); // Refresh to update the table
                    } else {
                        alert(data.message);
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('ERROR SERVER, cek console');
                });
            }
        });
    });
</script>

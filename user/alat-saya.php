<?php
include '../config/session.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Alat Saya | InventArt</title>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f9f9ff;
        color: #1e1e1e;
        margin: 0;
        padding: 0;
    }

    header {
        background: rgba(255, 255, 255, 0.9);
        padding: 20px 80px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    header .logo {
        font-weight: 700;
        font-size: 1.5rem;
        color: #6C63FF;
    }

    header ul {
        list-style: none;
        display: flex;
        gap: 30px;
        margin: 0;
        padding: 0;
    }

    header ul li a {
        text-decoration: none;
        font-weight: 500;
        color: #1e1e1e;
    }

    .keranjang-section {
        padding: 40px 80px;
    }

    .keranjang-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .keranjang-header h2 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .keranjang-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .keranjang-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(108, 99, 255, 0.08);
        padding: 20px;
        text-align: center;
        transition: 0.25s;
        max-width: 250px;
        margin: 0 auto;
    }

    .keranjang-card:hover {
        transform: translateY(-8px);
    }

    .keranjang-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 15px;
    }

    .btn {
        padding: 10px 15px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-hapus {
        background: rgba(220,53,69,0.1);
        color: #dc3545;
    }

    .btn-hapus:hover {
        background: #dc3545;
        color: white;
    }

    .ajukan-container {
        text-align: center;
        margin-top: 60px;
    }

    .btn-ajukan-all {
        background: #6C63FF;
        color: white;
        padding: 14px 40px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .empty {
        text-align: center;
        margin-top: 80px;
        color: #888;
    }

    /* Modal Styles */
    .modal {
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        backdrop-filter: blur(5px);
        display: none;
    }

    .modal-content {
        background-color: #fff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.3);
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation: modalFadeIn 0.3s ease-out;
    }

    @keyframes modalFadeIn {
        from { opacity: 0; transform: translate(-50%, -50%) translateY(-50px); }
        to { opacity: 1; transform: translate(-50%, -50%) translateY(0); }
    }

    .modal-header {
        text-align: center;
        margin-bottom: 25px;
    }

    .modal-header h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e1e1e;
        margin-bottom: 10px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #1e1e1e;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 2px solid #e1e1e1;
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #6C63FF;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
    }

    .checkbox-group input[type="checkbox"] {
        width: auto;
        margin-right: 10px;
    }

    .checkbox-group label {
        margin-bottom: 0;
        font-weight: 500;
    }

    .modal-actions {
        display: flex;
        justify-content: space-between;
        gap: 15px;
    }

    .btn-submit {
        background: #6C63FF;
        color: white;
        flex: 1;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-submit:hover {
        background: #5a52e8;
    }

    .btn-cancel {
        background: rgba(220,53,69,0.1);
        color: #dc3545;
        flex: 1;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-cancel:hover {
        background: #dc3545;
        color: white;
    }

    /* Table Styles */
    .table-container {
        overflow-x: auto;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #e1e1e1;
    }

    th {
        background: #6C63FF;
        color: white;
        font-weight: 600;
    }

    tr:hover {
        background: #f8f9ff;
    }

    @media (max-width: 768px) {
        .keranjang-section {
            padding: 60px 25px;
        }

        .modal-content {
            margin: 20% auto;
            padding: 20px;
        }

        .modal-actions {
            flex-direction: column;
        }

        table {
            font-size: 0.9rem;
        }

        th, td {
            padding: 8px 10px;
        }
    }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="keranjang-section">
    <div class="keranjang-header">
        <h2>Keranjang Alat Saya</h2>
        <p>Berikut adalah barang-barang yang ingin kamu pinjam melalui InventArt 🛒</p>
    </div>

    <div class="keranjang-grid" id="gridKeranjang"></div>

    <div class="ajukan-container">
        <button class="btn-ajukan-all" id="btnAjukanSemua">
            Ajukan Semua Peminjaman
        </button>
    </div>
</section>

<!-- Modal for Loan Submission -->
<div id="modalAjukan" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <div class="modal-header">
            <h3>Ajukan Peminjaman</h3>
            <p>Isi detail peminjaman Anda</p>
        </div>

        <form id="formAjukan">
            <!-- Read-only Information -->
            <div class="form-group">
                <label for="nama_peminjam">Nama Peminjam</label>
                <input type="text" id="nama_peminjam" readonly>
            </div>

            <div class="form-group">
                <label for="nama_alat">Nama Alat</label>
                <textarea id="nama_alat" readonly rows="2"></textarea>
            </div>

            <div class="form-group">
                <label for="jumlah_alat">Jumlah Alat</label>
                <input type="text" id="jumlah_alat" readonly>
            </div>

            <!-- User Input Fields -->
            <div class="form-group">
                <label for="tanggal_pinjam">Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required>
            </div>

            <div class="form-group">
                <label for="tanggal_kembali">Tanggal Kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali" required>
            </div>

            <div class="form-group">
                <label for="catatan">Catatan (Opsional)</label>
                <textarea id="catatan" name="catatan" rows="3" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="setuju" name="setuju" required>
                <label for="setuju">Saya menyetujui syarat dan ketentuan peminjaman</label>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-submit">Ajukan Peminjaman</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    let keranjangData = [];

    const grid = document.getElementById('gridKeranjang');
    const btnAjukan = document.getElementById('btnAjukanSemua');

    function loadKeranjang() {
        fetch('get_cart.php')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'error') {
                    alert('Error: ' + data.message);
                    return;
                }
                keranjangData = data;
                renderKeranjang();
            })
            .catch(err => {
                console.error(err);
                alert('Error loading cart');
            });
    }

    function renderKeranjang() {
        grid.innerHTML = '';
        if (keranjangData.length === 0) {
            grid.innerHTML = `<div class="empty">
                Belum ada alat yang kamu tambahkan 🎨
            </div>`;
            btnAjukan.style.display = 'none';
            return;
        }

        btnAjukan.style.display = 'inline-block';

        keranjangData.forEach((item, index) => {
            const imgSrc = item.gambar ? '../documents/images/' + item.gambar : 'https://picsum.photos/300/200?random=' + item.id;
            grid.innerHTML += `
                <div class="keranjang-card">
                    <img src="${imgSrc}">
                    <h3>${item.nama}</h3>
                    <p>Dalam Keranjang</p>
                    <button class="btn btn-hapus" onclick="hapusItem(${item.id})">
                        Hapus
                    </button>
                </div>
            `;
        });
    }

    function hapusItem(id) {
        if (confirm('Apakah Anda yakin ingin menghapus item ini dari keranjang?')) {
            fetch('remove_from_cart.php?id=' + encodeURIComponent(id))
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert(data.message);
                        loadKeranjang(); // Reload cart
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Error removing from cart');
                });
        }
    }

    btnAjukan.addEventListener('click', () => {
        showModal();
    });

    function showModal() {
        const modal = document.getElementById('modalAjukan');

        // Get username from session
        const namaPeminjam = '<?php echo isset($_SESSION["user"]["name"]) ? $_SESSION["user"]["name"] : "User"; ?>';

        // Populate form fields with cart data
        document.getElementById('nama_peminjam').value = namaPeminjam;

        // Combine all item names
        const namaAlatList = keranjangData.map(item => item.nama).join(', ');
        document.getElementById('nama_alat').value = namaAlatList;

        // Set total quantity
        document.getElementById('jumlah_alat').value = keranjangData.length;

        // Show modal
        modal.style.display = 'flex';
    }

    function closeModal() {
        const modal = document.getElementById('modalAjukan');
        modal.style.display = 'none';
    }

    // Handle form submission
    document.getElementById('formAjukan').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        formData.append('alatData', JSON.stringify(keranjangData));
        formData.append('namaPeminjam', document.getElementById('nama_peminjam').value);
        formData.append('jumlah', keranjangData.length);

        fetch('daftarpinjam.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                closeModal();
                loadKeranjang(); // Reload cart to reflect changes
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error submitting loan application');
        });
    });

    // Close modal when clicking outside
    window.addEventListener('click', (event) => {
        const modal = document.getElementById('modalAjukan');
        if (event.target === modal) {
            closeModal();
        }
    });

    loadKeranjang();
</script>

</body>
</html>

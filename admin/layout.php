<?php
// Pastikan layout hanya dipanggil setelah bootstrap
$pageTitle = $pageTitle ?? 'Dashboard Admin | InventArt';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #f9f9ff;
    color: #1E1E1E;
}

.admin-content {
    padding: 20px;
}

@media (min-width: 768px) {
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

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-size: 1rem;
}

th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th {
    background: #6C63FF;
    color: white;
    border-radius: 8px;
}

tr:hover {
    background: #f0eeff;
}

.aksi-btn {
    padding: 6px 12px;
    margin-right: 6px;
    border: none;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-perpanjang { background:#6C63FF; color:#fff; }
.btn-perpanjang:hover { background:#5848c2; }

.btn-kembalikan { background:#28a745; color:#fff; }
.btn-kembalikan:hover { background:#218838; }

h1 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 5px;
}

@media (max-width: 768px) {
    .admin-content {
        margin-left: 0;
        padding: 20px;
    }
}

/* Modal Styles */
.modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease-out, visibility 0.3s ease-out;
    display: flex;
    justify-content: center;
    align-items: center;
}

.modal.show {
    opacity: 1;
    visibility: visible;
}

.modal.closing {
    opacity: 0;
    visibility: hidden;
}

.modal-content {
    background-color: #fefefe;
    padding: 30px;
    border: 1px solid #888;
    width: 90%;
    max-width: 600px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    animation: slideIn 0.3s ease-out;
    position: relative;
    max-height: 90vh;
    overflow-y: auto;
}

.modal.closing .modal-content {
    animation: slideOut 0.3s ease-out forwards;
}

@keyframes slideIn {
    from {
        transform: translateY(-20px) scale(0.95);
    }
    to {
        transform: translateY(0) scale(1);
    }
}

@keyframes slideOut {
    from {
        transform: translateY(0) scale(1);
    }
    to {
        transform: translateY(-20px) scale(0.95);
    }
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    position: absolute;
    top: 10px;
    right: 20px;
    transition: color 0.3s;
}

.status.menunggu-verifikasi {
        background: rgba(0, 123, 255, 0.15);
        color: #007bff;
    }
    .status.menunggu-verifikasi-admin {
        background: rgba(0, 123, 255, 0.15);
        color: #007bff;
    }

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
}

/* Form Styles inside Modal */
.modal form div {
    margin-bottom: 20px;
}

.modal label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.modal input[type="text"],
.modal input[type="number"],
.modal select,
.modal textarea,
.modal input[type="file"] {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s, box-shadow 0.3s;
    box-sizing: border-box;
}

.modal input[type="text"]:focus,
.modal input[type="number"]:focus,
.modal select:focus,
.modal textarea:focus,
.modal input[type="file"]:focus {
    border-color: #6C63FF;
    box-shadow: 0 0 8px rgba(108, 99, 255, 0.4);
    outline: none;
}

.modal textarea {
    resize: vertical;
    min-height: 100px;
}

.modal .button-group {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 30px;
}

.modal button[type="submit"],
.modal button[type="button"] {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.2s;
}

.modal button[type="submit"] {
    background-color: #28a745;
    color: white;
}

.modal button[type="submit"]:hover {
    background-color: #218838;
    transform: translateY(-2px);
}

.modal button[type="button"] {
    background-color: #6c757d;
    color: white;
}

.modal button[type="button"]:hover {
    background-color: #5a6268;
    transform: translateY(-2px);
}
</style>
</head>

<body>

<?php
// Sidebar hanya untuk halaman non-AJAX
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    include 'sidebar.php';
}
?>

<main class="admin-content">
    <?php
    if (isset($contentFile) && file_exists($contentFile)) {
        include $contentFile;
    } else {
        echo '<p>Konten tidak tersedia.</p>';
    }
    ?>
</main>

<?php
// Script tambahan per halaman (opsional)
if (isset($scriptFile) && file_exists($scriptFile)) {
    include $scriptFile;
}
?>

</body>
</html>

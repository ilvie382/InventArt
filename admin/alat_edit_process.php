<?php
require '../config/bootstrap.php';
require '../middleware/admin_only.php';
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
$kategori_id = (int)($_POST['kategori_id'] ?? 0);
$stok = (int)($_POST['stok'] ?? 0);
$status = $_POST['status'] ?? 'Tersedia';
$deskripsi = trim($_POST['deskripsi'] ?? '');

// Validation
if ($id <= 0 || $nama === '' || $kategori_id <= 0 || $stok < 0) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    exit;
}

// Handle file upload
$gambar = '';
if (!empty($_FILES['gambar']['name'])) {
    $dir = '../documents/images/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $gambar = time().'_'.uniqid().'.'.$ext;

    if (!getimagesize($_FILES['gambar']['tmp_name'])) {
        echo json_encode(['status' => 'error', 'message' => 'File bukan gambar']);
        exit;
    }

    move_uploaded_file($_FILES['gambar']['tmp_name'], $dir.$gambar);
}

// Update database
if ($gambar) {
    $sql = "UPDATE alat SET nama = ?, kategori_id = ?, stok = ?, status = ?, deskripsi = ?, gambar = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siisssi", $nama, $kategori_id, $stok, $status, $deskripsi, $gambar, $id);
} else {
    $sql = "UPDATE alat SET nama = ?, kategori_id = ?, stok = ?, status = ?, deskripsi = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siissi", $nama, $kategori_id, $stok, $status, $deskripsi, $id);
}

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'DB Error: ' . $stmt->error]);
}
exit;

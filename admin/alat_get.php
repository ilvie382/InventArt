<?php
require '../config/bootstrap.php';
require '../middleware/admin_only.php';
require '../config/database.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'ID tidak valid']);
    exit;
}

$sql = "SELECT * FROM alat WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Alat tidak ditemukan']);
    exit;
}

$alat = $result->fetch_assoc();
echo json_encode($alat);

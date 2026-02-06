<?php
include '../config/session.php';
require '../config/database.php';

if (!isset($_SESSION['user']['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please login first']);
    exit;
}

$userId = $_SESSION['user']['id'];

$sql = "SELECT c.id as cart_id, a.id, a.nama, a.gambar, c.jumlah
        FROM cart c
        JOIN alat a ON c.alat_id = a.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$cart = [];
while ($row = $result->fetch_assoc()) {
    $cart[] = [
        'id' => $row['id'],
        'nama' => $row['nama'],
        'gambar' => $row['gambar'],
        'jumlah' => $row['jumlah']
    ];
}

$stmt->close();
$conn->close();

echo json_encode($cart);
?>

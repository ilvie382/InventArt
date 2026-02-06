<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true || !isset($_SESSION['user']['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please login first']);
    exit;
}

$userId = $_SESSION['user']['id'];

$sql = "SELECT p.id, u.name as nama_peminjam, a.nama as nama_alat, p.jumlah, p.tanggal_pinjam, p.tanggal_kembali, p.status
        FROM peminjaman p
        JOIN users u ON p.user_id = u.id
        JOIN alat a ON p.alat_id = a.id
        WHERE p.user_id = ? AND p.status IN ('Pending', 'Disetujui', 'Ditolak', 'Dipinjam')
        ORDER BY p.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$loans = [];
while ($row = $result->fetch_assoc()) {
    $loans[] = $row;
}

echo json_encode($loans);
?>

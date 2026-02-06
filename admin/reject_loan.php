<?php
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loanId = $_POST['loan_id'];

    // Update status to 'Ditolak'
    $sql = "UPDATE peminjaman SET status = 'Ditolak' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $loanId);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Peminjaman berhasil ditolak!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error updating loan status']);
    }

    $stmt->close();
    $conn->close();
}
?>

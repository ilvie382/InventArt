<?php
include '../config/session.php';
require '../config/database.php';

if (!isset($_SESSION['user']['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please login first']);
    exit;
}

$userId = $_SESSION['user']['id'];

if (isset($_GET['id'])) {
    $alat_id = intval($_GET['id']);

    // Delete from cart in database
    $sql = "DELETE FROM cart WHERE user_id = ? AND alat_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $userId, $alat_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['status' => 'success', 'message' => 'Removed from cart']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Item not in cart']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to remove from cart']);
    }

    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}

$conn->close();
?>

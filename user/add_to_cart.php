<?php
include '../config/session.php';
require '../config/database.php';

if (!isset($_SESSION['user']['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please login first. Session user id not set.']);
    exit;
}

$userId = $_SESSION['user']['id'];

if (isset($_GET['id'])) {
    $alat_id = intval($_GET['id']);

    // Check if item exists and is available
    $sql_check_alat = "SELECT id, nama, gambar FROM alat WHERE id = ? AND status = 'Tersedia'";
    $stmt_check_alat = $conn->prepare($sql_check_alat);
    $stmt_check_alat->bind_param("i", $alat_id);
    $stmt_check_alat->execute();
    $result_check_alat = $stmt_check_alat->get_result();

    if ($result_check_alat->num_rows > 0) {
        // Check if item already in cart
        $sql_check_cart = "SELECT id FROM cart WHERE user_id = ? AND alat_id = ?";
        $stmt_check_cart = $conn->prepare($sql_check_cart);
        $stmt_check_cart->bind_param("ii", $userId, $alat_id);
        $stmt_check_cart->execute();
        $result_check_cart = $stmt_check_cart->get_result();

        if ($result_check_cart->num_rows == 0) {
            // Add to cart in database
            $sql_insert = "INSERT INTO cart (user_id, alat_id, jumlah) VALUES (?, ?, 1)";
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("ii", $userId, $alat_id);

            if ($stmt_insert->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Added to cart']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to add to cart']);
            }
            $stmt_insert->close();
        } else {
            echo json_encode(['status' => 'info', 'message' => 'Already in cart']);
        }
        $stmt_check_cart->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Item not available']);
    }
    $stmt_check_alat->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}

$conn->close();
?>

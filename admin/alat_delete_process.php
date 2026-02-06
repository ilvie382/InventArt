<?php
session_start();
include '../middleware/admin_only.php';
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
        exit;
    } else {
        header('Location: alat.php');
        exit;
    }
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        echo json_encode(['status' => 'error', 'message' => 'ID alat tidak valid']);
        exit;
    } else {
        $_SESSION['error'] = 'ID alat tidak valid';
        header('Location: alat.php');
        exit;
    }
}

// Check if alat is being used in peminjaman
$sql_check = "SELECT COUNT(*) as count FROM peminjaman WHERE alat_id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("i", $id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();
$count = $result_check->fetch_assoc()['count'];

if ($count > 0) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        echo json_encode(['status' => 'error', 'message' => 'Alat tidak dapat dihapus karena sedang digunakan dalam peminjaman']);
        exit;
    } else {
        $_SESSION['error'] = 'Alat tidak dapat dihapus karena sedang digunakan dalam peminjaman';
        header('Location: alat.php');
        exit;
    }
}

// Delete from database
$sql = "DELETE FROM alat WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        echo json_encode(['status' => 'success', 'message' => 'Alat berhasil dihapus']);
        exit;
    } else {
        $_SESSION['success'] = 'Alat berhasil dihapus';
        header('Location: alat.php');
        exit;
    }
} else {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus alat: ' . $conn->error]);
        exit;
    } else {
        $_SESSION['error'] = 'Gagal menghapus alat: ' . $conn->error;
        header('Location: alat.php');
        exit;
    }
}

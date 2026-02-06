<?php

if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {

    $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
              strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Akses ditolak. Silakan login sebagai admin.'
        ]);
        exit;
    }

    header('Location: ../auth/login.php');
    exit;
}

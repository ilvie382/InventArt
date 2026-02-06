<?php
ini_set('session.cookie_path', '/');
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Check if it's an AJAX request
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Please login first']);
        exit;
    } else {
        $_SESSION['status'] = 'Silakan login terlebih dahulu';
        header('Location: login.php');
        exit;
    }
}

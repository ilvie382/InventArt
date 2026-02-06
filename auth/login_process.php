<?php
session_start();
require '../config/database.php'; // koneksi database (mysqli / pdo)

// Reset error lama
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['status']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

/* ======================
   CSRF VALIDATION
====================== */
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('Invalid CSRF token');
}

/* ======================
   AMBIL INPUT
====================== */
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

/* ======================
   VALIDASI
====================== */
$errors = [];

if ($email === '') {
    $errors['email'] = 'Email wajib diisi';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format email tidak valid';
}

if ($password === '') {
    $errors['password'] = 'Password wajib diisi';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = ['email' => $email];
    header('Location: login.php');
    exit;
}

/* ======================
   CEK USER
====================== */
$query = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
$query->bind_param("s", $email);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    $_SESSION['errors']['email'] = 'Email tidak terdaftar';
    $_SESSION['old']['email'] = $email;
    header('Location: login.php');
    exit;
}

$user = $result->fetch_assoc();

/* ======================
   VERIFIKASI PASSWORD
====================== */
if (!password_verify($password, $user['password'])) {
    $_SESSION['errors']['password'] = 'Password salah';
    $_SESSION['old']['email'] = $email;
    header('Location: login.php');
    exit;
}

/* ======================
   LOGIN SUCCESS
====================== */
session_regenerate_id(true);

$_SESSION['login'] = true;
$_SESSION['user'] = [
    'id'    => $user['id'],
    'name'  => $user['name'],
    'email' => $user['email'],
    'role'  => $user['role']
];

/* ======================
   REMEMBER ME (OPSIONAL)
====================== */
if ($remember) {
    setcookie('remember_email', $email, time() + (86400 * 30), "/");
}

/* ======================
   REDIRECT
====================== */
if ($user['role'] === 'admin') {
    header('Location: ../admin/dashboard.php');
} else {
    header('Location: ../user/dashboard.php');
}
exit;

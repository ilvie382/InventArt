<?php
session_start();
require '../config/database.php';

// Bersihkan session lama
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['status']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

/* ======================
   CSRF VALIDATION
====================== */
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF token tidak valid');
}

/* ======================
   AMBIL INPUT
====================== */
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['password_confirmation'] ?? '';

/* ======================
   VALIDASI
====================== */
$errors = [];

if ($name === '') {
    $errors['name'] = 'Nama lengkap wajib diisi';
}

if ($email === '') {
    $errors['email'] = 'Email wajib diisi';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format email tidak valid';
}

if ($password === '') {
    $errors['password'] = 'Kata sandi wajib diisi';
} elseif (strlen($password) < 6) {
    $errors['password'] = 'Kata sandi minimal 6 karakter';
}

if ($confirm === '') {
    $errors['password_confirmation'] = 'Konfirmasi kata sandi wajib diisi';
} elseif ($password !== $confirm) {
    $errors['password_confirmation'] = 'Konfirmasi kata sandi tidak cocok';
}

/* ======================
   JIKA ERROR
====================== */
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = [
        'name'  => $name,
        'email' => $email
    ];
    header('Location: register.php');
    exit;
}

/* ======================
   CEK EMAIL DUPLIKAT
====================== */
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $_SESSION['errors']['email'] = 'Email sudah terdaftar';
    $_SESSION['old'] = [
        'name'  => $name,
        'email' => $email
    ];
    header('Location: register.php');
    exit;
}

/* ======================
   SIMPAN USER
====================== */
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$insert = $conn->prepare(
    "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')"
);
$insert->bind_param("sss", $name, $email, $hashedPassword);

if (!$insert->execute()) {
    die('Terjadi kesalahan saat menyimpan data');
}

/* ======================
   AUTO LOGIN
====================== */
session_regenerate_id(true);

$_SESSION['login'] = true;
$_SESSION['user'] = [
    'id'    => $insert->insert_id,
    'name'  => $name,
    'email' => $email,
    'role'  => 'user'
];

/* ======================
   REDIRECT
====================== */
if ($_SESSION['user']['role'] === 'admin') {
    header('Location: ../admin/dashboard.php');
} else {
    header('Location: ../user/dashboard.php');
}
exit;

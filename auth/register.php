<?php
session_start();

// Ambil error & old input
$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];

// CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #6C63FF;
            --accent-color: #8A84E2;
            --text-dark: #1F2937;
            --text-light: #6B7280;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #6C63FF 0%, #8A84E2 100%);
            min-height: 100vh;
            margin: 0;
        }

        .register-section {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.2;
            animation: float 8s infinite ease-in-out;
        }

        .circle:nth-child(1) {
            width: 300px;
            height: 300px;
            background: #ffffff;
            top: 8%;
            left: 12%;
        }

        .circle:nth-child(2) {
            width: 400px;
            height: 400px;
            background: #d1d5ff;
            bottom: 10%;
            right: 10%;
            animation-delay: 3s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-25px); }
        }

        .register-card {
            background: white;
            border-radius: 20px;
            padding: 50px 40px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            z-index: 2;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            color: var(--text-light);
            margin-bottom: 30px;
        }

        label {
            font-size: 0.9rem;
            color: var(--text-light);
            display: block;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            margin-bottom: 12px;
        }

        .error {
            color: #dc2626;
            font-size: 0.85rem;
            margin-bottom: 10px;
        }

        button {
            width: 100%;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<?php include '../user/navbar.php'; ?>

<div class="register-section">
    <div class="circle"></div>
    <div class="circle"></div>

    <div class="register-card">
        <h2>Buat Akun</h2>
        <p>Daftar untuk meminjam alat seni dengan mudah</p>

        <form method="POST" action="register_process.php">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <label>Nama Lengkap</label>
            <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>
            <?php if (isset($errors['name'])): ?>
                <div class="error"><?= $errors['name'] ?></div>
            <?php endif; ?>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
            <?php if (isset($errors['email'])): ?>
                <div class="error"><?= $errors['email'] ?></div>
            <?php endif; ?>

            <label>Kata Sandi</label>
            <input type="password" name="password" required>
            <?php if (isset($errors['password'])): ?>
                <div class="error"><?= $errors['password'] ?></div>
            <?php endif; ?>

            <label>Konfirmasi Kata Sandi</label>
            <input type="password" name="password_confirmation" required>
            <?php if (isset($errors['password_confirmation'])): ?>
                <div class="error"><?= $errors['password_confirmation'] ?></div>
            <?php endif; ?>

            <button type="submit">Daftar Sekarang</button>

            <div class="login-link">
                Sudah punya akun? <a href="login.php">Masuk di sini</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>

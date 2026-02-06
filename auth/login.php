<?php
session_start();

// Ambil error & status dari session (jika ada)
$errors  = $_SESSION['errors']  ?? [];
$status  = $_SESSION['status']  ?? '';
$oldEmail = $_SESSION['old']['email'] ?? '';

// CSRF token sederhana
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6C63FF;
            --accent-color: #8A84E2;
            --bg-color: #F9FAFB;
            --text-dark: #1F2937;
            --text-light: #6B7280;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #6C63FF 0%, #8A84E2 100%);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        .login-section {
            display: flex;
            justify-content: center;
            align-items: center;
            flex: 1;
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
            top: 5%;
            left: 10%;
        }

        .circle:nth-child(2) {
            width: 400px;
            height: 400px;
            background: #d1d5ff;
            bottom: 10%;
            right: 15%;
            animation-delay: 3s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-25px); }
        }

        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            padding: 50px 40px;
            max-width: 420px;
            width: 90%;
            z-index: 2;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            font-size: 0.9rem;
            color: var(--text-light);
            display: block;
            margin-bottom: 6px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            margin-bottom: 15px;
        }

        .options {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            margin-bottom: 20px;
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

        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
        }

        .error {
            color: #dc2626;
            font-size: 0.85rem;
            margin-bottom: 10px;
        }

        .status {
            background: #ecfeff;
            color: #0369a1;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<?php include '../user/navbar.php'; ?>

<div class="login-section">
    <div class="circle"></div>
    <div class="circle"></div>

    <div class="login-card">
        <h2>Welcome Back</h2>

        <?php if ($status): ?>
            <div class="status"><?= htmlspecialchars($status) ?></div>
        <?php endif; ?>

        <form method="POST" action="login_process.php">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($oldEmail) ?>" required>
            <?php if (!empty($errors['email'])): ?>
                <div class="error"><?= $errors['email'] ?></div>
            <?php endif; ?>

            <label>Password</label>
            <input type="password" name="password" required>
            <?php if (!empty($errors['password'])): ?>
                <div class="error"><?= $errors['password'] ?></div>
            <?php endif; ?>

            <div class="options">
                <label><input type="checkbox" name="remember"> Remember me</label>
                <a href="forgot_password.php">Forgot password?</a>
            </div>

            <button type="submit">Sign In</button>

            <div class="register-link">
                Don’t have an account? <a href="register.php">Sign up</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>

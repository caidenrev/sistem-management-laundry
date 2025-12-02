<?php
// File: public/login.php

session_start();
require_once __DIR__ . '/../config/database.php';

// Jika user sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error_message = 'Email dan password tidak boleh kosong.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Verifikasi user dan password
            if ($user && password_verify($password, $user['password'])) {
                // Regenerate session id untuk keamanan
                session_regenerate_id(true);

                // Simpan informasi user di session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                // Redirect ke dashboard
                header("Location: dashboard.php");
                exit;
            } else {
                $error_message = 'Email atau password salah.';
            }

        } catch (PDOException $e) {
            $error_message = 'Terjadi kesalahan pada sistem. Silakan coba lagi.';
            // error_log($e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Laundry Berkah</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Modern CSS -->
    <link rel="stylesheet" href="assets/css/modern.css">
    
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: var(--bg-color);
        }
        .login-container {
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>
    
    <div class="login-container">
        <div class="card">
            <form action="login.php" method="POST" class="login-form">
                <h1 style="text-align: center; margin-bottom: 1.5rem; color: var(--primary-color);">Login Admin</h1>

                <?php if ($error_message): ?>
                    <div style="background-color: #FEE2E2; color: #B91C1C; padding: 1rem; border-radius: var(--radius); margin-bottom: 1rem; text-align: center;">
                        <?= htmlspecialchars($error_message) ?>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="admin@laundryberkah.com" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" value="admin123" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>
            <p style="text-align: center; margin-top: 1rem;"><a href="index.php">Kembali ke Halaman Utama</a></p>
        </div>
    </div>

</body>
</html>

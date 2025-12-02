<?php
// File: public/debug_login.php
require_once __DIR__ . '/../config/database.php';

echo "<h2>Debug Login</h2>";

$email = 'admin@laundryberkah.com';
$password = 'admin123';

echo "Mencoba login dengan:<br>";
echo "Email: <strong>$email</strong><br>";
echo "Password: <strong>$password</strong><br><br>";

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        echo "✅ User ditemukan di database.<br>";
        echo "ID: " . $user['id'] . "<br>";
        echo "Role: " . $user['role'] . "<br>";
        echo "Stored Hash: " . $user['password'] . "<br><br>";

        echo "Verifikasi Password:<br>";
        if (password_verify($password, $user['password'])) {
            echo "✅ <span style='color:green; font-weight:bold;'>Password COCOK! Login harusnya berhasil.</span>";
        } else {
            echo "❌ <span style='color:red; font-weight:bold;'>Password TIDAK COCOK.</span><br>";
            echo "Hash dari 'admin123' yang baru: " . password_hash($password, PASSWORD_DEFAULT) . "<br>";
            echo "Masalahnya ada di hash yang tersimpan di database tidak sesuai dengan password 'admin123'.";
        }
    } else {
        echo "❌ User tidak ditemukan di database.";
    }

} catch (PDOException $e) {
    echo "Error Database: " . $e->getMessage();
}

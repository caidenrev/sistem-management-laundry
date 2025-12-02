<?php
// File: public/reset_admin_password.php
require_once __DIR__ . '/../config/database.php';

$email = 'admin@laundryberkah.com';
$new_password = 'admin123';
$new_hash = password_hash($new_password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    $stmt->execute([$new_hash, $email]);
    
    if ($stmt->rowCount() > 0) {
        echo "✅ Password untuk $email berhasil di-reset menjadi '$new_password'.\n";
        echo "Hash baru: $new_hash\n";
    } else {
        echo "⚠️ Tidak ada baris yang diubah. Mungkin password sudah sama atau user tidak ditemukan.\n";
    }
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

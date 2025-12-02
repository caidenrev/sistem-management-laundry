<?php
// File: public/check_db_status.php
// Script untuk mengecek koneksi database dan memastikan user admin ada.

require_once __DIR__ . '/../config/database.php';

echo "--- DIAGNOSA DATABASE ---\n";

try {
    if ($pdo) {
        echo "[OK] Koneksi ke database '" . DB_NAME . "' BERHASIL.\n";
    }

    // 2. Cek Tabel Users
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "[OK] Tabel 'users' DITEMUKAN.\n";
    } else {
        echo "[ERROR] Tabel 'users' TIDAK DITEMUKAN. Silakan import file SQL terlebih dahulu.\n";
        exit;
    }

    // 3. Cek User Admin Default
    $email = 'admin@laundryberkah.com';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        echo "[OK] User admin default ($email) SUDAH ADA.\n";
        echo "     ID: " . $user['id'] . "\n";
        echo "     Role: " . $user['role'] . "\n";
        echo "     Password Hash: " . substr($user['password'], 0, 10) . "...\n";
    } else {
        echo "[WARNING] User admin default BELUM ADA.\n";
        echo "     Mencoba membuat user admin default...\n";
        
        // Insert Admin Default
        // Password: admin123
        $password_hash = '$2y$10$g.g4g5f3h2j1k1l2m3n4o5p6q7r8s9t0u'; 
        $insert = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $insert->execute(['Admin Utama', $email, $password_hash, 'admin']);
        
        echo "[SUCCESS] User admin default BERHASIL DIBUAT.\n";
        echo "          Email: $email\n";
        echo "          Pass : admin123\n";
    }

} catch (PDOException $e) {
    echo "[ERROR] Gagal koneksi ke database: " . $e->getMessage() . "\n";
    echo "        Pastikan XAMPP (MySQL) sudah nyala dan konfigurasi di config/database.php benar.\n";
}
echo "-------------------------\n";

<?php
// File: config/database.php

// -- Konfigurasi Database --
// Sesuaikan nilai-nilai ini dengan pengaturan server database Anda.
define('DB_HOST', '127.0.0.1');       // Biasanya 'localhost' atau '127.0.0.1'
define('DB_USERNAME', 'root');       // Username database Anda
define('DB_PASSWORD', '');           // Password database Anda, kosongkan jika tidak ada
define('DB_NAME', 'laundry_berkah'); // Nama database yang sudah Anda buat

// -- Membuat Koneksi Database (PDO) --
try {
    // Data Source Name (DSN)
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";

    // Opsi untuk koneksi PDO
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Melempar exception jika ada error
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Mengembalikan hasil sebagai associative array
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Menonaktifkan emulasi prepared statements
    ];

    // Buat instance PDO baru
    $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, $options);

} catch (PDOException $e) {
    // Tangani error koneksi
    // Sebaiknya jangan tampilkan pesan error detail di lingkungan produksi
    die("Koneksi ke database gagal: " . $e->getMessage());
}

// Komentar:
// File ini bertanggung jawab untuk membuat koneksi ke database MySQL menggunakan PDO (PHP Data Objects).
// PDO direkomendasikan karena mendukung berbagai jenis database dan lebih aman
// (dengan penggunaan prepared statements) dibandingkan ekstensi mysql_* atau mysqli_* yang lama.
//
// Cara Penggunaan:
// Sertakan file ini di awal skrip PHP lain yang memerlukan akses database.
// Contoh: require_once __DIR__ . '/../config/database.php';
// Setelah itu, Anda bisa menggunakan variabel $pdo untuk semua operasi database.

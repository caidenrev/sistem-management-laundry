<?php
// File: src/views/partials/admin_header.php

// Mulai session dan cek apakah user sudah login.
// Jika tidak, redirect ke halaman login.
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fungsi sederhana untukmenandai menu navigasi yang aktif
function is_active($page_name) {
    // basename($_SERVER['PHP_SELF']) akan mengembalikan nama file skrip saat ini, contoh: "dashboard.php"
    if (basename($_SERVER['PHP_SELF']) == $page_name) {
        return 'active';
    }
    return '';
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul halaman akan dinamis -->
    <title><?= isset($page_title) ? $page_title : 'Admin Panel'; ?> - Laundry Berkah</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Modern CSS -->
    <link rel="stylesheet" href="assets/css/modern.css">
</head>
<body>

    <header class="admin-header">
        <div class="container">
            <div class="brand">
                <a href="dashboard.php">Laundry Berkah - Admin Panel</a>
            </div>
            <nav class="admin-nav">
                <span class="welcome-message">Halo, <?= htmlspecialchars($_SESSION['user_name']); ?>!</span>
                <a href="dashboard.php" class="<?= is_active('dashboard.php') ?>">Dashboard</a>
                <a href="transactions.php" class="<?= is_active('transactions.php') ?>">Transaksi</a>
                <a href="packages.php" class="<?= is_active('packages.php') ?>">Paket</a>
                <a href="customers.php" class="<?= is_active('customers.php') ?>">Pelanggan</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="admin-main">
        <div class="container">
            <!-- Konten utama halaman akan dimulai di sini -->

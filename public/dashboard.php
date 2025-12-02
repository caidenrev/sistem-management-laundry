<?php
// File: public/dashboard.php

$page_title = 'Dashboard';
// Sertakan header admin
require_once __DIR__ . '/../src/views/partials/admin_header.php';
require_once __DIR__ . '/../config/database.php';

// --- Logika untuk mengambil statistik ---
// Catatan: Query ini akan diimplementasikan sepenuhnya nanti.
// Untuk sekarang, kita gunakan nilai placeholder.

try {
    // 1. Omzet Hari Ini
    $stmt_omzet = $pdo->prepare("
        SELECT SUM(total_price) as omzet_today 
        FROM transactions 
        WHERE DATE(created_at) = CURDATE() AND payment_status = 'paid'
    ");
    $stmt_omzet->execute();
    $omzet_today = $stmt_omzet->fetchColumn();

    // 2. Jumlah Cucian Proses
    $stmt_proses = $pdo->prepare("
        SELECT COUNT(id) as cucian_proses 
        FROM transactions 
        WHERE status IN ('new', 'process')
    ");
    $stmt_proses->execute();
    $cucian_proses = $stmt_proses->fetchColumn();

    // 3. Jumlah Cucian Selesai (siap diambil)
    $stmt_selesai = $pdo->prepare("
        SELECT COUNT(id) as cucian_selesai 
        FROM transactions 
        WHERE status = 'done'
    ");
    $stmt_selesai->execute();
    $cucian_selesai = $stmt_selesai->fetchColumn();

} catch (PDOException $e) {
    // Jika ada error, tampilkan pesan dan gunakan nilai default
    $db_error = "Gagal mengambil data statistik: " . $e->getMessage();
    $omzet_today = 0;
    $cucian_proses = 0;
    $cucian_selesai = 0;
}


?>



<div class="page-header">
    <h1>Selamat Datang di Dashboard</h1>
</div>

<?php if (isset($db_error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($db_error) ?></div>
<?php endif; ?>

<div class="dashboard-stats">
    
    <div class="stat-card omzet">
        <div class="icon">💰</div>
        <div class="info">
            <h3>Omzet Hari Ini</h3>
            <p>Rp <?= number_format($omzet_today ?? 0, 0, ',', '.') ?></p>
        </div>
    </div>

    <div class="stat-card proses">
        <div class="icon">🔄</div>
        <div class="info">
            <h3>Sedang Di Cuci</h3>
            <p><?= $cucian_proses ?? 0 ?> Transaksi</p>
        </div>
    </div>

    <div class="stat-card selesai">
        <div class="icon">✅</div>
        <div class="info">
            <h3>Selesai & Siap Ambil</h3>
            <p><?= $cucian_selesai ?? 0 ?> Transaksi</p>
        </div>
    </div>

</div>

<div class="card" style="margin-top: 3rem;">
    <h2>Akses Cepat</h2>
    <p>Gunakan navigasi di atas untuk mengelola data atau gunakan tautan cepat di bawah ini:</p>
    <ul style="margin-left: 1.5rem; margin-top: 1rem;">
        <li><a href="transactions.php?action=new">Buat Transaksi Baru</a></li>
        <li><a href="transactions.php">Lihat Riwayat Transaksi</a></li>
        <li><a href="packages.php">Kelola Paket Laundry</a></li>
    </ul>
</div>


<?php
// Sertakan footer admin
require_once __DIR__ . '/../src/views/partials/admin_footer.php';
?>

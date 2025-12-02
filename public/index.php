<?php
// File: public/index.php
// Halaman utama yang bisa diakses publik

// Di masa depan, file ini bisa berfungsi sebagai router sederhana
// untuk menampilkan halaman yang berbeda berdasarkan parameter URL.
// Untuk saat ini, kita akan fokus pada dua fitur utama: Landing Page & Cek Resi.

session_start();
require_once __DIR__ . '/../config/database.php';

// Logika untuk Cek Resi
$tracking_result = null;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['invoice_code'])) {
    $invoice_code = trim($_POST['invoice_code']);

    if (!empty($invoice_code)) {
        try {
            // Query untuk mengambil data transaksi beserta nama pelanggan
            $stmt = $pdo->prepare("
                SELECT 
                    t.invoice_code,
                    t.status,
                    t.payment_status,
                    c.name as customer_name
                FROM transactions t
                JOIN customers c ON t.customer_id = c.id
                WHERE t.invoice_code = ?
            ");
            $stmt->execute([$invoice_code]);
            $tracking_result = $stmt->fetch();

            if (!$tracking_result) {
                $error_message = "Invoice dengan kode '$invoice_code' tidak ditemukan.";
            }

        } catch (PDOException $e) {
            // Sebaiknya dicatat ke log, bukan ditampilkan ke user
            $error_message = "Terjadi kesalahan pada sistem. Silakan coba lagi nanti.";
            // error_log($e->getMessage());
        }
    } else {
        $error_message = "Silakan masukkan kode invoice.";
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Berkah Digital</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Modern CSS -->
    <link rel="stylesheet" href="assets/css/modern.css">
</head>
<body>

    <header class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">Laundry Berkah</a>
            <nav class="navbar-nav">
                <a href="#promo">Promo</a>
                <a href="#lokasi">Lokasi</a>
                <a href="login.php">Login Admin</a>
            </nav>
        </div>
    </header>

    <main class="container">
        
        <!-- Bagian Cek Resi -->
        <section class="tracking-section">
            <h1>Lacak Status Laundry Anda</h1>
            <p>Masukkan kode invoice dari struk Anda untuk melihat status cucian secara real-time.</p>
            <form action="index.php" method="POST" class="tracking-form">
                <input type="text" name="invoice_code" placeholder="Contoh: INV-021225-001" required>
                <button type="submit">Cek Status</button>
            </form>

            <!-- Hasil Pencarian akan ditampilkan di sini -->
            <?php if ($tracking_result): ?>
<div class="tracking-result">
                    <h2>Hasil Pelacakan</h2>
                    <div style="margin-bottom: 1.5rem;">
                        <p><strong>Kode Invoice:</strong> <?= htmlspecialchars($tracking_result['invoice_code']) ?></p>
                        <p><strong>Nama Pelanggan:</strong> <?= htmlspecialchars($tracking_result['customer_name']) ?></p>
                        <p><strong>Status Bayar:</strong> <span class="status status-<?= strtolower($tracking_result['payment_status']) ?>"><?= htmlspecialchars($tracking_result['payment_status'] == 'paid' ? 'Lunas' : 'Belum Lunas') ?></span></p>
                    </div>

                    <?php
                    $status_order = ['new' => 1, 'process' => 2, 'done' => 3, 'picked_up' => 4];
                    $current_step = $status_order[$tracking_result['status']] ?? 1;
                    ?>

                    <div class="stepper-wrapper">
                        <div class="stepper-item <?= $current_step >= 1 ? 'completed active' : '' ?>">
                            <div class="step-counter">1</div>
                            <div class="step-name">Baru</div>
                        </div>
                        <div class="stepper-item <?= $current_step >= 2 ? 'completed active' : '' ?>">
                            <div class="step-counter">2</div>
                            <div class="step-name">Di Cuci</div>
                        </div>
                        <div class="stepper-item <?= $current_step >= 3 ? 'completed active' : '' ?>">
                            <div class="step-counter">3</div>
                            <div class="step-name">Selesai</div>
                        </div>
                        <div class="stepper-item <?= $current_step >= 4 ? 'completed active' : '' ?>">
                            <div class="step-counter">4</div>
                            <div class="step-name">Diambil</div>
                        </div>
                    </div>
                </div>
            <?php elseif ($error_message): ?>
                <div class="tracking-error">
                    <p><?= htmlspecialchars($error_message) ?></p>
                </div>
            <?php endif; ?>
        </section>

        <!-- Bagian Landing Page -->
        <section id="promo" class="promo-section">
            <h2>Promo Spesial Hari Ini!</h2>
            <div class="promo-grid">
                <div class="promo-card">
                    <h3>Cuci Komplit Diskon 10%</h3>
                    <p>Hanya dengan minimal 5kg, dapatkan diskon langsung untuk paket cuci setrika komplit.</p>
                </div>
                <div class="promo-card">
                    <h3>Gratis Antar Jemput</h3>
                    <p>Untuk area 3km dari lokasi kami, gratis biaya antar jemput dengan minimal transaksi Rp 50.000.</p>
                </div>
            </div>
        </section>

        <section id="lokasi" class="location-section">
            <h2>Lokasi Kami</h2>
            <p>Kunjungi kami di: <strong>Jl. Kebersihan No. 12, Kota Berkah</strong></p>
            <p>Buka Setiap Hari: 08:00 - 20:00 WIB</p>
            <!-- Di sini bisa ditambahkan Google Maps embed -->
        </section>

    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Laundry Berkah Digital. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>

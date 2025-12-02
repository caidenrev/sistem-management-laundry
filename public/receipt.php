<?php
// File: public/receipt.php
// Halaman untuk menampilkan nota/struk setelah transaksi berhasil.

$page_title = 'Nota Transaksi';
require_once __DIR__ . '/../src/views/partials/admin_header.php';
require_once __DIR__ . '/../config/database.php';

// Ambil data transaksi terakhir dari session
$last_transaction_session = $_SESSION['last_transaction'] ?? null;

// Jika tidak ada data, redirect ke halaman transaksi
if (!$last_transaction_session) {
    header("Location: transactions.php");
    exit;
}

$invoice_code = $last_transaction_session['invoice'];

// --- Ambil Data Lengkap dari Database ---
// Kita ambil dari DB agar data lebih akurat (termasuk status bayar, tanggal, dll)
try {
    // 1. Ambil Header Transaksi
    $stmt = $pdo->prepare("
        SELECT t.*, c.name as customer_name, c.phone as customer_phone 
        FROM transactions t
        JOIN customers c ON t.customer_id = c.id
        WHERE t.invoice_code = ?
    ");
    $stmt->execute([$invoice_code]);
    $trx = $stmt->fetch();

    if (!$trx) {
        throw new Exception("Transaksi tidak ditemukan.");
    }

    // 2. Ambil Detail untuk Hitung Berat
    $stmt_details = $pdo->prepare("
        SELECT td.qty, p.type 
        FROM transaction_details td
        JOIN packages p ON td.package_id = p.id
        WHERE td.transaction_id = ?
    ");
    $stmt_details->execute([$trx['id']]);
    $details = $stmt_details->fetchAll();

    // Hitung Total Berat (hanya paket kiloan)
    $total_weight = 0;
    foreach ($details as $item) {
        if ($item['type'] === 'kiloan') {
            $total_weight += $item['qty'];
        }
    }

} catch (Exception $e) {
    // Fallback jika error DB (gunakan data session seadanya)
    $trx = [
        'invoice_code' => $invoice_code,
        'customer_name' => $last_transaction_session['customer_name'],
        'customer_phone' => $last_transaction_session['customer_phone'],
        'total_price' => $last_transaction_session['total'],
        'payment_status' => 'unpaid', // Default
        'created_at' => date('Y-m-d H:i:s')
    ];
    $total_weight = 0;
}

// Hapus data dari session
unset($_SESSION['last_transaction']);


// --- Format Pesan WhatsApp ---
$nama_pelanggan = $trx['customer_name'];
$total_harga = "Rp " . number_format($trx['total_price'], 0, ',', '.');
$status_bayar = $trx['payment_status'] == 'paid' ? 'Lunas' : 'Belum Lunas';
$berat_cuci = number_format($total_weight, 1, ',', '.') . " Kg";

// Jadwal (Tanggal Masuk)
$jadwal = date('d-m-Y', strtotime($trx['created_at']));

// Estimasi (Tanggal Masuk + 3 Hari)
$estimasi = date('d-m-Y', strtotime($trx['created_at'] . ' +3 days'));

$link_website = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/index.php";

// Gunakan * untuk bold di WhatsApp
$pesan_wa = "Halo *{$nama_pelanggan}*,
Terima kasih telah laundry di *Laundry Berkah*.
=============================
*No. Invoice:* {$trx['invoice_code']}
*Total Tagihan:* {$total_harga}
*Status Pembayaran:* {$status_bayar}
*Total Kg Cuci:* {$berat_cuci}
*Estimasi:* {$estimasi}
*Jadwal:* {$jadwal}
=============================
Anda bisa cek status cucian Anda secara real-time di link berikut:
{$link_website}

Terima kasih!";

$nomor_hp_tujuan = $trx['customer_phone'];

// Pastikan nomor HP diawali 62, bukan 0
if (substr($nomor_hp_tujuan, 0, 1) === '0') {
    $nomor_hp_tujuan = '62' . substr($nomor_hp_tujuan, 1);
}

$link_wa = "https://wa.me/{$nomor_hp_tujuan}?text=" . urlencode($pesan_wa);

?>



<div class="receipt-container">
    <div class="receipt-header">
        <span style="font-size: 3rem;">✅</span>
        <h1>Transaksi Berhasil!</h1>
        <p>Transaksi dengan nomor invoice <strong><?= htmlspecialchars($trx['invoice_code']) ?></strong> telah berhasil disimpan.</p>
    </div>

    <div class="receipt-info">
        <h3>Detail Transaksi:</h3>
        <table style="width: 100%; margin-top: 10px;">
            <tr>
                <td><strong>Pelanggan:</strong></td>
                <td><?= htmlspecialchars($trx['customer_name']) ?></td>
            </tr>
            <tr>
                <td><strong>Total Tagihan:</strong></td>
                <td><?= htmlspecialchars($total_harga) ?></td>
            </tr>
            <tr>
                <td><strong>Status Pembayaran:</strong></td>
                <td><span class="status status-<?= strtolower($trx['payment_status']) ?>"><?= $status_bayar ?></span></td>
            </tr>
            <tr>
                <td><strong>Total Berat:</strong></td>
                <td><?= $berat_cuci ?></td>
            </tr>
            <tr>
                <td><strong>Jadwal Masuk:</strong></td>
                <td><?= $jadwal ?></td>
            </tr>
            <tr>
                <td><strong>Estimasi Selesai:</strong></td>
                <td><?= $estimasi ?></td>
            </tr>
        </table>
    </div>

    <div class="receipt-actions">
        <a href="<?= $link_wa ?>" target="_blank" class="btn btn-success" style="background-color: #25D366;">
            Kirim Nota via WhatsApp
        </a>
        <button onclick="window.print()" class="btn btn-secondary">
            Cetak Struk
        </button>
        <a href="transactions.php?action=new" class="btn btn-primary">
            Transaksi Baru Lagi
        </a>
    </div>
</div>


<?php
require_once __DIR__ . '/../src/views/partials/admin_footer.php';
?>

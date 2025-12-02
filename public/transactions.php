<?php
// File: public/transactions.php

$page_title = 'Riwayat Transaksi';
require_once __DIR__ . '/../src/views/partials/admin_header.php';
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);


// --- LOGIKA UPDATE STATUS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $transaction_id = $_POST['transaction_id'];
    $new_status = $_POST['status'] ?? null;
    $new_payment_status = $_POST['payment_status'] ?? null;

    try {
        if ($new_status) {
            $stmt = $pdo->prepare("UPDATE transactions SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $transaction_id]);
        }
        if ($new_payment_status) {
            $stmt = $pdo->prepare("UPDATE transactions SET payment_status = ? WHERE id = ?");
            $stmt->execute([$new_payment_status, $transaction_id]);
        }
        $_SESSION['message'] = "Status transaksi berhasil diperbarui.";
    } catch (PDOException $e) {
        $_SESSION['message'] = "Gagal memperbarui status: " . $e->getMessage();
    }
    
    // Redirect kembali ke halaman detail atau list
    $redirect_url = $id ? "transactions.php?action=view&id=$id" : "transactions.php";
    header("Location: $redirect_url");
    exit;
}


// --- TAMPILAN DAFTAR TRANSAKSI ---
if ($action === 'list') {
    // ... (kode daftar transaksi yang sudah ada)
    $stmt = $pdo->query("
        SELECT 
            t.id, t.invoice_code, c.name as customer_name, t.total_price, 
            t.status, t.payment_status, t.created_at
        FROM transactions t
        JOIN customers c ON t.customer_id = c.id
        ORDER BY t.created_at DESC
        LIMIT 100
    ");
    $transactions = $stmt->fetchAll();
?>
    <div class="page-header">
        <h1>Riwayat Transaksi</h1>
        <a href="?action=new" class="btn btn-primary">Buat Transaksi Baru</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <table class="content-table">
        <!-- ... thead ... -->
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status Bayar</th>
                <th>Status Cucian</th>
                <th>Tanggal Masuk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transactions)): ?>
                <tr><td colspan="7" style="text-align: center;">Belum ada transaksi.</td></tr>
            <?php endif; ?>
            <?php foreach ($transactions as $trx): ?>
            <tr>
                <td><?= htmlspecialchars($trx['invoice_code']) ?></td>
                <td><?= htmlspecialchars($trx['customer_name']) ?></td>
                <td>Rp <?= number_format($trx['total_price'], 0, ',', '.') ?></td>
                <td><span class="status status-<?= strtolower($trx['payment_status']) ?>"><?= ucfirst($trx['payment_status']) ?></span></td>
                <td>
                    <?php
                    $status_label = [
                        'new' => 'Baru',
                        'process' => 'Di Cuci',
                        'done' => 'Selesai',
                        'picked_up' => 'Diambil'
                    ];
                    ?>
                    <span class="status status-<?= strtolower($trx['status']) ?>"><?= $status_label[$trx['status']] ?? ucfirst($trx['status']) ?></span>
                </td>
                <td><?= date('d M Y, H:i', strtotime($trx['created_at'])) ?></td>
                <td>
                    <a href="?action=view&id=<?= $trx['id'] ?>" class="btn btn-secondary">Detail</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php
// --- TAMPILAN FORM TRANSAKSI BARU ---
} elseif ($action === 'new') {
    // ... (kode form transaksi baru yang sudah ada)
    $page_title = 'Transaksi Baru';
    $packages = $pdo->query("SELECT * FROM packages")->fetchAll();
?>
    <div class="page-header">
        <h1>Buat Transaksi Baru</h1>
        <a href="transactions.php" class="btn btn-secondary">Kembali ke Riwayat</a>
    </div>

    <form id="transaction-form" action="create_transaction.php" method="POST">
        <!-- ... Isi form ... -->
        <!-- Bagian Pelanggan -->
        <fieldset>
            <legend>Data Pelanggan</legend>
            <div class="form-group">
                <label for="phone">No. HP Pelanggan (ketik untuk mencari)</label>
                <input type="tel" id="phone" name="customer_phone" placeholder="08..." required>
                <input type="hidden" id="customer_id" name="customer_id">
            </div>
            <div class="form-group">
                <label for="name">Nama Pelanggan</label>
                <input type="text" id="name" name="customer_name" required>
            </div>
             <div class="form-group">
                <label for="address">Alamat</label>
                <textarea id="address" name="customer_address"></textarea>
            </div>
        </fieldset>

        <!-- Bagian Item Laundry -->
        <fieldset>
            <legend>Item Laundry</legend>
            <div id="laundry-items">
                <!-- Item pertama -->
                <div class="laundry-item">
                    <select name="items[0][package_id]" class="package-select" required>
                        <option value="">-- Pilih Paket --</option>
                        <?php foreach ($packages as $pkg): ?>
                        <option value="<?= $pkg['id'] ?>" data-price="<?= $pkg['price'] ?>" data-type="<?= $pkg['type'] ?>"><?= htmlspecialchars($pkg['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="items[0][qty]" class="item-qty" placeholder="Berat (kg) / Jml" step="0.1" min="0" required>
                    <input type="text" class="item-subtotal" readonly>
                    <button type="button" class="remove-item-btn">&times;</button>
                </div>
            </div>
            <button type="button" id="add-item-btn">+ Tambah Item</button>
        </fieldset>
        
        <!-- Bagian Pembayaran -->
        <fieldset>
            <legend>Pembayaran</legend>
            <div class="form-group total-section">
                <label>Total Harga:</label>
                <strong id="total-price-display">Rp 0</strong>
                <input type="hidden" id="total_price" name="total_price">
            </div>
            <div class="form-group">
                <label for="payment_method">Metode Pembayaran</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="cash">Cash</option>
                    <option value="qris">QRIS</option>
                </select>
            </div>
             <div class="form-group">
                <label for="payment_status">Status Pembayaran</label>
                <select id="payment_status" name="payment_status" required>
                    <option value="unpaid">Belum Lunas</option>
                    <option value="paid">Lunas</option>
                </select>
            </div>
        </fieldset>
        
        <button type="submit" class="btn btn-primary btn-lg">Simpan Transaksi</button>
    </form>
    
    <!-- Modal QRIS -->
    <div id="qris-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Scan QRIS</h2>
            <p>Silakan scan QR Code di bawah ini untuk pembayaran.</p>
            <div class="qris-container">
                <img src="assets/images/qris.jpg" alt="QRIS Code" class="qris-image">
            </div>
            <p class="warning-text">Pastikan nominal transfer sesuai dengan Total Tagihan!</p>
            <div class="modal-actions">
                <button type="button" id="confirm-payment-btn" class="btn btn-success">Konfirmasi Pembayaran Lunas</button>
            </div>
        </div>
    </div>



    <script src="assets/js/transaction.js"></script>

<?php
// --- TAMPILAN DETAIL TRANSAKSI ---
} elseif ($action === 'view' && $id) {
    $page_title = 'Detail Transaksi';
    
    // Ambil data header transaksi
    $stmt = $pdo->prepare("
        SELECT t.*, c.name as customer_name, c.phone, c.address, u.name as user_name
        FROM transactions t
        JOIN customers c ON t.customer_id = c.id
        JOIN users u ON t.user_id = u.id
        WHERE t.id = ?
    ");
    $stmt->execute([$id]);
    $trx = $stmt->fetch();

    // Ambil data detail item
    $stmt_details = $pdo->prepare("
        SELECT td.*, p.name as package_name, p.type
        FROM transaction_details td
        JOIN packages p ON td.package_id = p.id
        WHERE td.transaction_id = ?
    ");
    $stmt_details->execute([$id]);
    $details = $stmt_details->fetchAll();

?>
    <div class="page-header">
        <h1>Detail: <?= htmlspecialchars($trx['invoice_code']) ?></h1>
        <a href="transactions.php" class="btn btn-secondary">Kembali ke Riwayat</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="transaction-detail-grid">
        <!-- Kolom Info Utama -->
        <div class="detail-card">
            <h3>Info Pelanggan</h3>
            <p><strong>Nama:</strong> <?= htmlspecialchars($trx['customer_name']) ?></p>
            <p><strong>No. HP:</strong> <?= htmlspecialchars($trx['phone']) ?></p>
            <p><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($trx['address'])) ?></p>
            <hr>
            <h3>Info Transaksi</h3>
            <p><strong>Tanggal:</strong> <?= date('d M Y, H:i', strtotime($trx['created_at'])) ?></p>
            <p><strong>Kasir:</strong> <?= htmlspecialchars($trx['user_name']) ?></p>
            <p><strong>Metode Bayar:</strong> <?= ucfirst($trx['payment_method']) ?></p>
        </div>

        <!-- Kolom Update Status -->
        <div class="detail-card">
            <h3>Update Status</h3>
            <form action="transactions.php?action=view&id=<?= $id ?>" method="POST">
                <input type="hidden" name="transaction_id" value="<?= $id ?>">
                <input type="hidden" name="update_status" value="1">
                
                <div class="form-group">
                    <label><strong>Status Pembayaran:</strong></label>
                    <select name="payment_status">
                        <option value="unpaid" <?= $trx['payment_status'] == 'unpaid' ? 'selected' : '' ?>>Belum Lunas</option>
                        <option value="paid" <?= $trx['payment_status'] == 'paid' ? 'selected' : '' ?>>Lunas</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label><strong>Status Cucian:</strong></label>
                    <select name="status">
                        <option value="new" <?= $trx['status'] == 'new' ? 'selected' : '' ?>>Baru</option>
                        <option value="process" <?= $trx['status'] == 'process' ? 'selected' : '' ?>>Di Cuci</option>
                        <option value="done" <?= $trx['status'] == 'done' ? 'selected' : '' ?>>Selesai</option>
                        <option value="picked_up" <?= $trx['status'] == 'picked_up' ? 'selected' : '' ?>>Diambil</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update Status</button>
            </form>
        </div>
    </div>

    <!-- Tabel Item -->
    <h3>Rincian Item</h3>
    <table class="content-table">
        <thead>
            <tr>
                <th>Nama Paket</th>
                <th>Kuantitas</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($details as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['package_name']) ?></td>
                <td><?= htmlspecialchars($item['qty']) ?> <?= $item['type'] == 'kiloan' ? 'kg' : 'pcs' ?></td>
                <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" style="text-align: right;">Total Harga:</th>
                <th>Rp <?= number_format($trx['total_price'], 0, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>


<?php
}

require_once __DIR__ . '/../src/views/partials/admin_footer.php';
?>
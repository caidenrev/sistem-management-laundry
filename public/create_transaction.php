<?php
// File: public/create_transaction.php
// Skrip untuk memproses dan menyimpan data dari form transaksi baru.

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/models/Transaction.php'; // (akan kita buat)

// Pastikan hanya user yang login yang bisa akses
if (!isset($_SESSION['user_id'])) {
    die("Akses ditolak. Silakan login terlebih dahulu.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // --- Ambil dan Validasi Data Customer ---
    $customer_id = $_POST['customer_id'];
    $customer_phone = trim($_POST['customer_phone']);
    $customer_name = trim($_POST['customer_name']);
    $customer_address = trim($_POST['customer_address']);

    // --- Ambil Data Transaksi ---
    $items = $_POST['items'] ?? [];
    $total_price = $_POST['total_price'];
    $payment_method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];
    $user_id = $_SESSION['user_id'];

    // Validasi dasar
    if (empty($customer_phone) || empty($customer_name) || empty($items) || !is_numeric($total_price)) {
        $_SESSION['message'] = "Data tidak lengkap. Pastikan semua field terisi.";
        header('Location: transactions.php?action=new');
        exit;
    }


    // --- Mulai Transaksi Database ---
    $pdo->beginTransaction();

    try {
        // 1. Cek atau Buat Customer Baru
        if (empty($customer_id)) {
            // Coba cari lagi, mungkin user baru selesai ketik
            $stmt = $pdo->prepare("SELECT id FROM customers WHERE phone = ?");
            $stmt->execute([$customer_phone]);
            $existing_customer = $stmt->fetch();
            
            if ($existing_customer) {
                $customer_id = $existing_customer['id'];
            } else {
                // Jika benar-benar baru, insert
                $stmt = $pdo->prepare("INSERT INTO customers (name, phone, address) VALUES (?, ?, ?)");
                $stmt->execute([$customer_name, $customer_phone, $customer_address]);
                $customer_id = $pdo->lastInsertId();
            }
        }

        // 2. Buat Kode Invoice Unik
        $invoice_code = "INV-" . date('dmy') . "-" . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);


        // 3. Simpan ke Tabel `transactions`
        $stmt = $pdo->prepare("
            INSERT INTO transactions (invoice_code, customer_id, user_id, total_price, payment_method, payment_status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$invoice_code, $customer_id, $user_id, $total_price, $payment_method, $payment_status]);
        $transaction_id = $pdo->lastInsertId();


        // 4. Simpan ke Tabel `transaction_details`
        $stmt_details = $pdo->prepare("
            INSERT INTO transaction_details (transaction_id, package_id, qty, price, subtotal)
            VALUES (?, ?, ?, ?, ?)
        ");

        foreach ($items as $item) {
            if (empty($item['package_id']) || empty($item['qty'])) continue;

            // Ambil harga paket saat ini dari DB untuk keamanan
            $pkg_stmt = $pdo->prepare("SELECT price FROM packages WHERE id = ?");
            $pkg_stmt->execute([$item['package_id']]);
            $current_price = $pkg_stmt->fetchColumn();

            $subtotal = $current_price * $item['qty'];

            $stmt_details->execute([
                $transaction_id,
                $item['package_id'],
                $item['qty'],
                $current_price,
                $subtotal
            ]);
        }

        // 5. Jika semua berhasil, commit transaksi
        $pdo->commit();

        $_SESSION['message'] = "Transaksi dengan invoice $invoice_code berhasil dibuat.";
        // Simpan data penting ke session untuk halaman nota
        $_SESSION['last_transaction'] = [
            'invoice' => $invoice_code,
            'customer_name' => $customer_name,
            'customer_phone' => $customer_phone,
            'total' => $total_price,
            'items' => $items
        ];
        header("Location: receipt.php"); // Redirect ke halaman nota
        exit;

    } catch (Exception $e) {
        // 6. Jika ada error, rollback semua perubahan
        $pdo->rollBack();
        $_SESSION['message'] = "Gagal menyimpan transaksi: " . $e->getMessage();
        header('Location: transactions.php?action=new');
        exit;
    }
} else {
    // Jika bukan POST, redirect
    header('Location: transactions.php');
    exit;
}

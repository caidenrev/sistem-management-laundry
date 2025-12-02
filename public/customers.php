<?php
// File: public/customers.php

$page_title = 'Manajemen Pelanggan';
require_once __DIR__ . '/../src/views/partials/admin_header.php';
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);

// --- Logika CRUD ---

// PROSES TAMBAH & EDIT DATA (CREATE & UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $customer_id = $_POST['id'] ?? null;

    try {
        if ($customer_id) { // UPDATE
            $stmt = $pdo->prepare("UPDATE customers SET name = ?, phone = ?, address = ? WHERE id = ?");
            $stmt->execute([$name, $phone, $address, $customer_id]);
            $_SESSION['message'] = "Data pelanggan berhasil diperbarui.";
        } else { // CREATE
            $stmt = $pdo->prepare("INSERT INTO customers (name, phone, address) VALUES (?, ?, ?)");
            $stmt->execute([$name, $phone, $address]);
            $_SESSION['message'] = "Pelanggan baru berhasil ditambahkan.";
        }
        header("Location: customers.php");
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Unique constraint violation
            $error_message = "Nomor HP '$phone' sudah terdaftar. Silakan gunakan nomor lain.";
        } else {
            $error_message = "Operasi gagal: " . $e->getMessage();
        }
    }
}

// PROSES HAPUS (DELETE)
if ($action === 'delete' && $id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['message'] = "Data pelanggan berhasil dihapus.";
    } catch (PDOException $e) {
        $_SESSION['message'] = "Gagal menghapus pelanggan. Pastikan pelanggan tidak memiliki riwayat transaksi.";
    }
    header("Location: customers.php");
    exit;
}

// --- Logika Tampilan (VIEW) ---

if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM customers ORDER BY name ASC");
    $customers = $stmt->fetchAll();
?>
    <div class="page-header">
        <h1>Daftar Pelanggan</h1>
        <a href="?action=add" class="btn btn-primary">Tambah Pelanggan Baru</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <table class="content-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): ?>
            <tr>
                <td><?= htmlspecialchars($customer['name']) ?></td>
                <td><?= htmlspecialchars($customer['phone']) ?></td>
                <td><?= htmlspecialchars($customer['address']) ?></td>
                <td>
                    <a href="?action=edit&id=<?= $customer['id'] ?>" class="btn btn-secondary">Edit</a>
                    <a href="?action=delete&id=<?= $customer['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php
} elseif ($action === 'add' || $action === 'edit') {
    $customer = null;
    if ($action === 'edit' && $id) {
        $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        $customer = $stmt->fetch();
    }
?>
    <div class="page-header">
        <h1><?= $action === 'edit' ? 'Edit Pelanggan' : 'Tambah Pelanggan Baru' ?></h1>
        <a href="customers.php" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <form action="customers.php" method="POST" class="form-card">
        <input type="hidden" name="id" value="<?= $customer['id'] ?? '' ?>">
        
        <div class="form-group">
            <label for="name">Nama Pelanggan</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($customer['name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">No. HP (WhatsApp)</label>
            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($customer['phone'] ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <label for="address">Alamat</label>
            <textarea id="address" name="address" rows="3"><?= htmlspecialchars($customer['address'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $action === 'edit' ? 'Update Pelanggan' : 'Simpan Pelanggan' ?>
        </button>
    </form>


<?php
}

require_once __DIR__ . '/../src/views/partials/admin_footer.php';
?>

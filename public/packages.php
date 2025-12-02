<?php
// File: public/packages.php

$page_title = 'Manajemen Paket';
require_once __DIR__ . '/../src/views/partials/admin_header.php';
require_once __DIR__ . '/../config/database.php';

// Menentukan aksi (action) yang akan dilakukan: list, add, edit, delete
$action = $_GET['action'] ?? 'list'; // Default action is 'list'
$id = $_GET['id'] ?? null;

// Variabel untuk pesan notifikasi
$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);


// --- Logika CRUD ---

// PROSES TAMBAH & EDIT DATA (CREATE & UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $package_id = $_POST['id'] ?? null;

    try {
        if ($package_id) { // Jika ada ID, maka ini proses UPDATE
            $stmt = $pdo->prepare("UPDATE packages SET name = ?, type = ?, price = ? WHERE id = ?");
            $stmt->execute([$name, $type, $price, $package_id]);
            $_SESSION['message'] = "Paket berhasil diperbarui.";
        } else { // Jika tidak ada ID, ini proses CREATE
            $stmt = $pdo->prepare("INSERT INTO packages (name, type, price) VALUES (?, ?, ?)");
            $stmt->execute([$name, $type, $price]);
            $_SESSION['message'] = "Paket baru berhasil ditambahkan.";
        }
        header("Location: packages.php");
        exit;
    } catch (PDOException $e) {
        $error_message = "Operasi gagal: " . $e->getMessage();
    }
}


// PROSES HAPUS (DELETE)
if ($action === 'delete' && $id) {
    // Di aplikasi nyata, tambahkan konfirmasi dan cek relasi data
    try {
        $stmt = $pdo->prepare("DELETE FROM packages WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['message'] = "Paket berhasil dihapus.";
    } catch (PDOException $e) {
        // Jika ada foreign key constraint, akan error.
        $_SESSION['message'] = "Gagal menghapus paket. Mungkin paket ini sedang digunakan dalam transaksi.";
    }
    header("Location: packages.php");
    exit;
}


// --- Logika Tampilan (VIEW) ---

// Tampilan default: Daftar semua paket (READ)
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM packages ORDER BY name ASC");
    $packages = $stmt->fetchAll();
?>
    <div class="page-header">
        <h1>Daftar Paket Laundry</h1>
        <a href="?action=add" class="btn btn-primary">Tambah Paket Baru</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <table class="content-table">
        <thead>
            <tr>
                <th>Nama Paket</th>
                <th>Tipe</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($packages as $pkg): ?>
            <tr>
                <td><?= htmlspecialchars($pkg['name']) ?></td>
                <td><?= ucfirst(htmlspecialchars($pkg['type'])) ?></td>
                <td>Rp <?= number_format($pkg['price'], 0, ',', '.') ?></td>
                <td>
                    <a href="?action=edit&id=<?= $pkg['id'] ?>" class="btn btn-secondary">Edit</a>
                    <a href="?action=delete&id=<?= $pkg['id'] ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus paket ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php
// Tampilan form untuk Tambah atau Edit data
} elseif ($action === 'add' || $action === 'edit') {
    $package = null;
    if ($action === 'edit' && $id) {
        $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
        $stmt->execute([$id]);
        $package = $stmt->fetch();
    }
?>
    <div class="page-header">
        <h1><?= $action === 'edit' ? 'Edit Paket' : 'Tambah Paket Baru' ?></h1>
        <a href="packages.php" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <form action="packages.php" method="POST" class="form-card">
        <input type="hidden" name="id" value="<?= $package['id'] ?? '' ?>">
        
        <div class="form-group">
            <label for="name">Nama Paket</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($package['name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="type">Tipe</label>
            <select id="type" name="type" required>
                <option value="kiloan" <?= ($package['type'] ?? '') === 'kiloan' ? 'selected' : '' ?>>Kiloan</option>
                <option value="satuan" <?= ($package['type'] ?? '') === 'satuan' ? 'selected' : '' ?>>Satuan</option>
            </select>
        </div>

        <div class="form-group">
            <label for="price">Harga</label>
            <input type="number" id="price" name="price" step="500" value="<?= htmlspecialchars($package['price'] ?? '') ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $action === 'edit' ? 'Update Paket' : 'Simpan Paket' ?>
        </button>
    </form>


<?php
} // Akhir dari blok if-elseif untuk action

require_once __DIR__ . '/../src/views/partials/admin_footer.php';
?>

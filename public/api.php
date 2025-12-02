<?php
// File: public/api.php
// Endpoint sederhana untuk request AJAX

header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? null;

if ($action === 'find_customer' && isset($_GET['phone'])) {
    $phone = $_GET['phone'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM customers WHERE phone = ?");
        $stmt->execute([$phone]);
        $customer = $stmt->fetch();

        if ($customer) {
            echo json_encode(['success' => true, 'customer' => $customer]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Customer not found.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
    exit;
}

// Default response jika tidak ada action yang cocok
echo json_encode(['success' => false, 'message' => 'Invalid API action.']);

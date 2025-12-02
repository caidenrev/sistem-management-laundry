<?php
// File: src/models/Transaction.php

// Model ini bisa digunakan untuk mengelompokkan
// logika-logika yang berkaitan dengan transaksi.

class Transaction
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Membuat kode invoice yang unik.
     * @return string
     */
    public static function generateInvoiceCode()
    {
        // Format: INV-DDMMYY-XXXX (4 digit acak)
        $prefix = "INV-" . date('dmy');
        
        // Buat nomor acak dan pastikan panjangnya 4 digit
        $randomNumber = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

        return $prefix . "-" . $randomNumber;
    }

    // Di masa depan, fungsi-fungsi lain seperti:
    // - find($id)
    // - updateStatus($id, $new_status)
    // - calculateTotal($items)
    // bisa ditambahkan di sini.
}

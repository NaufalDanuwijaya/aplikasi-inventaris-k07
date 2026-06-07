<?php
/**
 * ============================================
 * KONFIGURASI DATABASE
 * ============================================
 * File ini berisi koneksi ke PostgreSQL
 * menggunakan PDO (PHP Data Objects).
 * 
 * Cara pakai:
 * require_once 'config/database.php';
 * Variabel $pdo sudah siap digunakan.
 * ============================================
 */

// ============================================
// PENGATURAN DATABASE
// Otomatis mendeteksi Heroku (DATABASE_URL) atau localhost
// ============================================
$db_url = getenv("DATABASE_URL");

if (!empty($db_url)) {
    // Jalankan di Heroku Cloud
    $db_parts = parse_url($db_url);
    $db_host = $db_parts['host'];
    $db_port = $db_parts['port'] ?? '5432';
    $db_name = ltrim($db_parts['path'], '/');
    $db_user = $db_parts['user'];
    $db_pass = $db_parts['pass'];
} else {
    // Jalankan di localhost
    $db_host = 'localhost';          // Host database
    $db_port = '5432';               // Port PostgreSQL (default: 5432)
    $db_name = 'inventory_barang';   // Nama database
    $db_user = 'postgres';           // Username PostgreSQL
    $db_pass = 'Nopale354';          // Password PostgreSQL
}

// ============================================
// KONEKSI PDO
// ============================================
try {
    // DSN (Data Source Name) untuk PostgreSQL
    $dsn = "pgsql:host={$db_host};port={$db_port};dbname={$db_name}";
    
    // Opsi PDO untuk keamanan dan performa
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,    // Tampilkan error sebagai exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,          // Hasil query sebagai array asosiatif
        PDO::ATTR_EMULATE_PREPARES   => false,                     // Gunakan prepared statement asli
    ];
    
    // Buat koneksi PDO
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
    
} catch (PDOException $e) {
    // Jika koneksi gagal, tampilkan pesan error
    die("Koneksi database gagal: " . $e->getMessage());
}

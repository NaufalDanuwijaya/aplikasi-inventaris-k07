<?php

$db_url = getenv("DATABASE_URL");

if (!empty($db_url)) {

    $db_parts = parse_url($db_url);
    $db_host = $db_parts['host'];
    $db_port = $db_parts['port'] ?? '5432';
    $db_name = ltrim($db_parts['path'], '/');
    $db_user = $db_parts['user'];
    $db_pass = $db_parts['pass'];
} else {

    $db_host = 'localhost';
    $db_port = '5432';
    $db_name = 'inventory_barang';
    $db_user = 'postgres';
    $db_pass = 'Nopale354';
}

try {

    $dsn = "pgsql:host={$db_host};port={$db_port};dbname={$db_name}";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, $db_user, $db_pass, $options);

} catch (PDOException $e) {

    die("Koneksi database gagal: " . $e->getMessage());
}

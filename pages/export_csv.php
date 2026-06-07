<?php
/**
 * ============================================
 * EXPORT DATA KE CSV
 * ============================================
 * Mengunduh semua data barang dalam format CSV.
 * File langsung didownload oleh browser.
 * ============================================
 */

// ============================================
// QUERY SEMUA DATA BARANG
// ============================================
$stmt = $pdo->query("SELECT * FROM items ORDER BY kode_barang ASC");
$items = $stmt->fetchAll();

// ============================================
// SET HEADER UNTUK DOWNLOAD CSV
// ============================================
$filename = 'laporan_inventaris_' . date('Y-m-d_His') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// ============================================
// TULIS DATA KE CSV
// ============================================

// Buka output stream
$output = fopen('php://output', 'w');

// BOM untuk Excel agar support karakter Indonesia
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Tulis header kolom
fputcsv($output, [
    'No',
    'Kode Barang',
    'Nama Barang',
    'Kategori',
    'Jumlah Stok',
    'Kondisi',
    'Lokasi',
    'Tanggal Masuk',
    'Harga (Rp)',
    'Deskripsi',
    'Dibuat Pada'
], ';');

// Tulis data baris per baris
$no = 1;
foreach ($items as $item) {
    fputcsv($output, [
        $no++,
        $item['kode_barang'],
        $item['nama_barang'],
        $item['kategori'],
        $item['jumlah_stok'],
        $item['kondisi_barang'],
        $item['lokasi_barang'],
        date('d/m/Y', strtotime($item['tanggal_masuk'])),
        number_format($item['harga_barang'], 0, ',', '.'),
        $item['deskripsi_barang'] ?? '-',
        date('d/m/Y H:i', strtotime($item['created_at']))
    ], ';');
}

// Tutup output stream
fclose($output);

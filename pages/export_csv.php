<?php

$stmt = $pdo->query("SELECT * FROM items ORDER BY kode_barang ASC");
$items = $stmt->fetchAll();

$filename = 'laporan_inventaris_' . date('Y-m-d_His') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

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

fclose($output);

<?php
/**
 * ============================================
 * HALAMAN LAPORAN INVENTARIS
 * ============================================
 * Menampilkan ringkasan laporan:
 * - Statistik inventaris
 * - Ringkasan per kategori
 * - Tombol Print dan Export CSV
 * ============================================
 */

// ============================================
// QUERY STATISTIK LAPORAN
// ============================================

// Total Barang
$stmt = $pdo->query("SELECT COUNT(*) as total FROM items");
$total_barang = $stmt->fetch()['total'];

// Total Stok
$stmt = $pdo->query("SELECT COALESCE(SUM(jumlah_stok), 0) as total FROM items");
$total_stok = $stmt->fetch()['total'];

// Barang Rusak
$stmt = $pdo->query("SELECT COUNT(*) as total FROM items WHERE kondisi_barang = 'Rusak'");
$barang_rusak = $stmt->fetch()['total'];

// Barang Maintenance
$stmt = $pdo->query("SELECT COUNT(*) as total FROM items WHERE kondisi_barang = 'Maintenance'");
$barang_maintenance = $stmt->fetch()['total'];

// Stok Menipis (< 5)
$stmt = $pdo->query("SELECT COUNT(*) as total FROM items WHERE jumlah_stok < 5");
$stok_menipis = $stmt->fetch()['total'];

// Total Nilai Inventaris (harga * stok)
$stmt = $pdo->query("SELECT COALESCE(SUM(harga_barang * jumlah_stok), 0) as total FROM items");
$total_nilai = $stmt->fetch()['total'];

// ============================================
// RINGKASAN PER KATEGORI
// ============================================
$stmt = $pdo->query("
    SELECT 
        kategori,
        COUNT(*) as jumlah_item,
        SUM(jumlah_stok) as total_stok,
        SUM(harga_barang * jumlah_stok) as total_nilai,
        SUM(CASE WHEN kondisi_barang = 'Baik' THEN 1 ELSE 0 END) as baik,
        SUM(CASE WHEN kondisi_barang = 'Rusak' THEN 1 ELSE 0 END) as rusak,
        SUM(CASE WHEN kondisi_barang = 'Maintenance' THEN 1 ELSE 0 END) as maintenance
    FROM items 
    GROUP BY kategori 
    ORDER BY kategori
");
$per_kategori = $stmt->fetchAll();

// ============================================
// BARANG STOK MENIPIS (LIST)
// ============================================
$stmt = $pdo->query("SELECT * FROM items WHERE jumlah_stok < 5 ORDER BY jumlah_stok ASC");
$list_stok_menipis = $stmt->fetchAll();

// Tanggal cetak
$tanggal_cetak = date('d F Y, H:i');
?>

<!-- Judul untuk Print -->
<h2 class="print-title">Laporan Inventaris Barang</h2>
<p class="print-subtitle">Dicetak pada: <?= $tanggal_cetak ?></p>

<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2 no-print">
    <div>
        <h1><i class="bi bi-file-earmark-bar-graph me-2 text-primary-custom"></i>Laporan Inventaris</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Laporan</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <button onclick="printLaporan()" class="btn btn-outline-primary">
            <i class="bi bi-printer me-1"></i> Print Laporan
        </button>
        <a href="index.php?page=export_csv" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
        </a>
    </div>
</div>

<!-- ============================================
     STATISTIK RINGKASAN
     ============================================ -->
<div class="row g-3 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="card stat-card card-primary">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="stat-label">Total Barang</div>
                    <div class="stat-value"><?= number_format($total_barang) ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6">
        <div class="card stat-card card-info">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="stat-label">Total Stok</div>
                    <div class="stat-value"><?= number_format($total_stok) ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-layers"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6">
        <div class="card stat-card card-danger">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="stat-label">Barang Rusak</div>
                    <div class="stat-value"><?= number_format($barang_rusak) ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6">
        <div class="card stat-card card-warning">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="stat-label">Maintenance</div>
                    <div class="stat-value"><?= number_format($barang_maintenance) ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-tools"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6">
        <div class="card stat-card card-secondary">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="stat-label">Stok Menipis</div>
                    <div class="stat-value"><?= number_format($stok_menipis) ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6">
        <div class="card stat-card card-success">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="stat-label">Nilai Inventaris</div>
                    <div class="stat-value" style="font-size: 1.3rem;">Rp <?= number_format($total_nilai, 0, ',', '.') ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================
     TABEL RINGKASAN PER KATEGORI
     ============================================ -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0 fw-600">
            <i class="bi bi-bar-chart me-2 text-primary-custom"></i>
            Ringkasan Per Kategori
        </h6>
    </div>
    <div class="card-body p-0">
        <?php if (count($per_kategori) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th class="text-center">Jumlah Item</th>
                        <th class="text-center">Total Stok</th>
                        <th class="text-center">Baik</th>
                        <th class="text-center">Rusak</th>
                        <th class="text-center">Maintenance</th>
                        <th class="text-end">Total Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($per_kategori as $kat): ?>
                    <tr>
                        <td>
                            <span class="badge-kategori"><?= htmlspecialchars($kat['kategori']) ?></span>
                        </td>
                        <td class="text-center fw-500"><?= $kat['jumlah_item'] ?></td>
                        <td class="text-center"><?= number_format($kat['total_stok']) ?></td>
                        <td class="text-center">
                            <span class="badge-kondisi badge-baik"><?= $kat['baik'] ?></span>
                        </td>
                        <td class="text-center">
                            <span class="badge-kondisi badge-rusak"><?= $kat['rusak'] ?></span>
                        </td>
                        <td class="text-center">
                            <span class="badge-kondisi badge-maintenance"><?= $kat['maintenance'] ?></span>
                        </td>
                        <td class="text-end fw-500">
                            Rp <?= number_format($kat['total_nilai'], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="fw-bold" style="background: var(--bg-body);">
                        <td>Total</td>
                        <td class="text-center"><?= $total_barang ?></td>
                        <td class="text-center"><?= number_format($total_stok) ?></td>
                        <td class="text-center" colspan="3"></td>
                        <td class="text-end text-success">
                            Rp <?= number_format($total_nilai, 0, ',', '.') ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h5>Belum Ada Data</h5>
            <p>Belum ada data barang untuk ditampilkan di laporan.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================
     TABEL BARANG STOK MENIPIS
     ============================================ -->
<?php if (count($list_stok_menipis) > 0): ?>
<div class="card">
    <div class="card-header bg-warning bg-opacity-10">
        <h6 class="mb-0 fw-600 text-warning">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Peringatan: Barang Stok Menipis (&lt; 5 unit)
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th class="text-center">Sisa Stok</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($list_stok_menipis as $item): ?>
                    <tr>
                        <td class="fw-600 text-primary-custom"><?= htmlspecialchars($item['kode_barang']) ?></td>
                        <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                        <td><span class="badge-kategori"><?= htmlspecialchars($item['kategori']) ?></span></td>
                        <td class="text-center">
                            <span class="text-danger fw-bold"><?= $item['jumlah_stok'] ?> unit</span>
                        </td>
                        <td>
                            <small><i class="bi bi-geo-alt text-muted me-1"></i><?= htmlspecialchars($item['lokasi_barang']) ?></small>
                        </td>
                        <td>
                            <?php
                            $bc = 'badge-baik';
                            if ($item['kondisi_barang'] === 'Rusak') $bc = 'badge-rusak';
                            if ($item['kondisi_barang'] === 'Maintenance') $bc = 'badge-maintenance';
                            ?>
                            <span class="badge-kondisi <?= $bc ?>"><?= htmlspecialchars($item['kondisi_barang']) ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

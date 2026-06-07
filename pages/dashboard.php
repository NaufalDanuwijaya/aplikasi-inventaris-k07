<?php
/**
 * ============================================
 * HALAMAN DASHBOARD
 * ============================================
 * Menampilkan ringkasan statistik inventaris
 * dan tabel barang terbaru.
 * ============================================
 */

// ============================================
// QUERY STATISTIK
// ============================================

// Total Barang (jumlah jenis barang)
$stmt = $pdo->query("SELECT COUNT(*) as total FROM items");
$total_barang = $stmt->fetch()['total'];

// Total Stok (jumlah semua stok)
$stmt = $pdo->query("SELECT COALESCE(SUM(jumlah_stok), 0) as total FROM items");
$total_stok = $stmt->fetch()['total'];

// Barang Kondisi Baik
$stmt = $pdo->query("SELECT COUNT(*) as total FROM items WHERE kondisi_barang = 'Baik'");
$barang_baik = $stmt->fetch()['total'];

// Barang Kondisi Rusak
$stmt = $pdo->query("SELECT COUNT(*) as total FROM items WHERE kondisi_barang = 'Rusak'");
$barang_rusak = $stmt->fetch()['total'];

// Barang Kondisi Maintenance
$stmt = $pdo->query("SELECT COUNT(*) as total FROM items WHERE kondisi_barang = 'Maintenance'");
$barang_maintenance = $stmt->fetch()['total'];

// Barang Stok Menipis (< 5)
$stmt = $pdo->query("SELECT COUNT(*) as total FROM items WHERE jumlah_stok < 5");
$stok_menipis = $stmt->fetch()['total'];

// 5 Barang Terbaru
$stmt = $pdo->query("SELECT * FROM items ORDER BY created_at DESC LIMIT 5");
$barang_terbaru = $stmt->fetchAll();
?>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="bi bi-speedometer2 me-2 text-primary-custom"></i>Dashboard</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div>

<!-- ============================================
     STATISTIK CARDS
     6 kartu menampilkan ringkasan data
     ============================================ -->
<div class="row g-3 mb-4">
    <!-- Card: Total Barang -->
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
    
    <!-- Card: Total Stok -->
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
    
    <!-- Card: Barang Baik -->
    <div class="col-xl-4 col-md-6">
        <div class="card stat-card card-success">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <div class="stat-label">Barang Baik</div>
                    <div class="stat-value"><?= number_format($barang_baik) ?></div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card: Barang Rusak -->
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
    
    <!-- Card: Barang Maintenance -->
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
    
    <!-- Card: Stok Menipis -->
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
</div>

<!-- ============================================
     TABEL BARANG TERBARU
     Menampilkan 5 barang terakhir ditambahkan
     ============================================ -->
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-600">
            <i class="bi bi-clock-history me-2 text-primary-custom"></i>
            Barang Terbaru
        </h6>
        <a href="index.php?page=barang" class="btn btn-sm btn-outline-primary">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <?php if (count($barang_terbaru) > 0): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($barang_terbaru as $item): ?>
                    <tr>
                        <td>
                            <span class="fw-600 text-primary-custom"><?= htmlspecialchars($item['kode_barang']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                        <td><span class="badge-kategori"><?= htmlspecialchars($item['kategori']) ?></span></td>
                        <td>
                            <?php if ($item['jumlah_stok'] < 5): ?>
                                <span class="text-danger fw-600"><?= $item['jumlah_stok'] ?> <i class="bi bi-exclamation-triangle-fill"></i></span>
                            <?php else: ?>
                                <span class="fw-500"><?= $item['jumlah_stok'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $badge_class = 'badge-baik';
                            if ($item['kondisi_barang'] == 'Rusak') $badge_class = 'badge-rusak';
                            if ($item['kondisi_barang'] == 'Maintenance') $badge_class = 'badge-maintenance';
                            ?>
                            <span class="badge-kondisi <?= $badge_class ?>">
                                <?= htmlspecialchars($item['kondisi_barang']) ?>
                            </span>
                        </td>
                        <td>
                            <i class="bi bi-geo-alt text-muted me-1"></i>
                            <?= htmlspecialchars($item['lokasi_barang']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h5>Belum Ada Data</h5>
            <p>Belum ada barang yang ditambahkan.</p>
            <a href="index.php?page=tambah_barang" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Tambah Barang
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
/**
 * ============================================
 * HALAMAN DETAIL BARANG
 * ============================================
 * Menampilkan semua informasi lengkap
 * tentang satu barang tertentu.
 * ============================================
 */

// ============================================
// AMBIL ID BARANG DARI URL
// ============================================
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = 'ID barang tidak valid.';
    header('Location: index.php?page=barang');
    exit;
}

// ============================================
// QUERY DATA BARANG
// ============================================
$stmt = $pdo->prepare("SELECT * FROM items WHERE id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

// Jika barang tidak ditemukan
if (!$item) {
    $_SESSION['error'] = 'Data barang tidak ditemukan.';
    header('Location: index.php?page=barang');
    exit;
}

// Tentukan class badge kondisi
$badge_class = 'badge-baik';
if ($item['kondisi_barang'] === 'Rusak') $badge_class = 'badge-rusak';
if ($item['kondisi_barang'] === 'Maintenance') $badge_class = 'badge-maintenance';
?>

<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-info-circle me-2 text-primary-custom"></i>Detail Barang</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php?page=barang">Data Barang</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="index.php?page=edit_barang&id=<?= $item['id'] ?>" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="index.php?page=barang" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<!-- ============================================
     DETAIL CARD
     ============================================ -->
<div class="row g-4">
    <!-- Kolom Kiri: Info Utama -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-600">
                    <i class="bi bi-box-seam me-2 text-primary-custom"></i>
                    Informasi Barang
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Kode Barang -->
                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Kode Barang</div>
                            <div class="detail-value text-primary-custom fw-bold">
                                <?= htmlspecialchars($item['kode_barang']) ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Nama Barang -->
                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Nama Barang</div>
                            <div class="detail-value"><?= htmlspecialchars($item['nama_barang']) ?></div>
                        </div>
                    </div>
                    
                    <!-- Kategori -->
                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Kategori</div>
                            <div class="detail-value">
                                <span class="badge-kategori"><?= htmlspecialchars($item['kategori']) ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Jumlah Stok -->
                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Jumlah Stok</div>
                            <div class="detail-value">
                                <?php if ($item['jumlah_stok'] < 5): ?>
                                    <span class="text-danger fw-bold">
                                        <?= $item['jumlah_stok'] ?> unit
                                        <i class="bi bi-exclamation-triangle-fill ms-1"></i>
                                        <small class="text-muted">(Stok menipis)</small>
                                    </span>
                                <?php else: ?>
                                    <?= $item['jumlah_stok'] ?> unit
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kondisi -->
                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Kondisi</div>
                            <div class="detail-value">
                                <span class="badge-kondisi <?= $badge_class ?>">
                                    <?= htmlspecialchars($item['kondisi_barang']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Lokasi -->
                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Lokasi</div>
                            <div class="detail-value">
                                <i class="bi bi-geo-alt text-muted me-1"></i>
                                <?= htmlspecialchars($item['lokasi_barang']) ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tanggal Masuk -->
                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Tanggal Masuk</div>
                            <div class="detail-value">
                                <i class="bi bi-calendar3 text-muted me-1"></i>
                                <?= date('d F Y', strtotime($item['tanggal_masuk'])) ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Harga Barang -->
                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Harga Barang</div>
                            <div class="detail-value text-success fw-bold">
                                Rp <?= number_format($item['harga_barang'], 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Deskripsi -->
                    <div class="col-12">
                        <div class="detail-item">
                            <div class="detail-label">Deskripsi</div>
                            <div class="detail-value">
                                <?= $item['deskripsi_barang'] ? htmlspecialchars($item['deskripsi_barang']) : '<span class="text-muted fst-italic">Tidak ada deskripsi</span>' ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Kolom Kanan: Info Sistem -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-600">
                    <i class="bi bi-clock-history me-2 text-primary-custom"></i>
                    Info Sistem
                </h6>
            </div>
            <div class="card-body">
                <div class="detail-item">
                    <div class="detail-label">ID</div>
                    <div class="detail-value">#<?= $item['id'] ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Dibuat Pada</div>
                    <div class="detail-value">
                        <?= date('d F Y, H:i', strtotime($item['created_at'])) ?>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Total Nilai</div>
                    <div class="detail-value text-success fw-bold">
                        Rp <?= number_format($item['harga_barang'] * $item['jumlah_stok'], 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
/**
 * ============================================
 * SISTEM INVENTARIS BARANG
 * ============================================
 * File utama (entry point) aplikasi.
 * Berfungsi sebagai router sederhana.
 * 
 * Cara kerja:
 * - Semua request masuk melalui index.php
 * - Parameter 'page' menentukan halaman yang ditampilkan
 * - Contoh: index.php?page=dashboard
 * ============================================
 */

// Mulai session untuk flash messages
session_start();

// Load koneksi database
require_once __DIR__ . '/config/database.php';

// ============================================
// ROUTER SEDERHANA
// Ambil halaman dari parameter GET
// Default: dashboard
// ============================================
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Daftar halaman yang diizinkan (whitelist)
$allowed_pages = [
    'dashboard',
    'barang',
    'tambah_barang',
    'edit_barang',
    'detail_barang',
    'laporan',
    'export_csv',
    'hapus_barang'
];

// Cek apakah halaman valid
if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard'; // Redirect ke dashboard jika halaman tidak valid
}

// ============================================
// PROSES HAPUS BARANG
// Ditangani langsung di router karena
// tidak memerlukan tampilan khusus
// ============================================
if ($page === 'hapus_barang') {
    if (isset($_GET['id'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM items WHERE id = :id");
            $stmt->execute([':id' => $_GET['id']]);
            $_SESSION['success'] = 'Data barang berhasil dihapus!';
        } catch (PDOException $e) {
            $_SESSION['error'] = 'Gagal menghapus data: ' . $e->getMessage();
        }
    }
    header('Location: index.php?page=barang');
    exit;
}

// ============================================
// EXPORT CSV - tidak perlu template HTML
// ============================================
if ($page === 'export_csv') {
    require_once __DIR__ . '/pages/export_csv.php';
    exit;
}

// ============================================
// RENDER HALAMAN DENGAN TEMPLATE
// ============================================
require_once __DIR__ . '/templates/header.php';
require_once __DIR__ . '/templates/navbar.php';
require_once __DIR__ . '/templates/sidebar.php';
?>

<!-- Area Konten Utama -->
<div class="main-content" id="main-content">
    <div class="container-fluid py-4">
        <?php
        // ============================================
        // FLASH MESSAGES
        // Tampilkan pesan sukses/error dari session
        // ============================================
        if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($_SESSION['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= htmlspecialchars($_SESSION['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php
        // ============================================
        // LOAD HALAMAN YANG DIMINTA
        // ============================================
        $page_file = __DIR__ . '/pages/' . $page . '.php';
        
        if (file_exists($page_file)) {
            require_once $page_file;
        } else {
            echo '<div class="alert alert-warning">Halaman tidak ditemukan.</div>';
        }
        ?>
    </div>
</div>

<?php
require_once __DIR__ . '/templates/footer.php';
?>

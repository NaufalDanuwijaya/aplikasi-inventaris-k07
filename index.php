<?php

session_start();

require_once __DIR__ . '/config/database.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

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

if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}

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

if ($page === 'export_csv') {
    require_once __DIR__ . '/pages/export_csv.php';
    exit;
}

require_once __DIR__ . '/templates/header.php';
require_once __DIR__ . '/templates/navbar.php';
require_once __DIR__ . '/templates/sidebar.php';
?>

<div class="main-content" id="main-content">
    <div class="container-fluid py-4">
        <?php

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

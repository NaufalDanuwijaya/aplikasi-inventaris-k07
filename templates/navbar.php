<!-- ============================================
     NAVBAR ATAS
     ============================================ -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top main-navbar">
    <div class="container-fluid">
        <!-- Tombol toggle sidebar untuk mobile -->
        <button class="btn btn-link text-white me-3 sidebar-toggle" type="button" id="sidebarToggle">
            <i class="bi bi-list fs-4"></i>
        </button>
        
        <!-- Brand / Judul Aplikasi -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <i class="bi bi-box-seam-fill me-2"></i>
            <span class="fw-bold">Sistem Inventaris Barang</span>
        </a>
        
        <!-- Info kanan navbar -->
        <div class="d-flex align-items-center ms-auto">
            <span class="text-white-50 d-none d-md-block">
                <i class="bi bi-calendar3 me-1"></i>
                <?= date('d F Y') ?>
            </span>
        </div>
    </div>
</nav>

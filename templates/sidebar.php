<?php
/**
 * ============================================
 * SIDEBAR NAVIGASI
 * ============================================
 * Menu sidebar dengan active state otomatis.
 * Responsive: bisa di-collapse di mobile.
 * ============================================
 */

// Ambil halaman aktif untuk highlight menu
$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-content">
        <!-- Menu Navigasi -->
        <ul class="nav flex-column sidebar-nav">
            <!-- Menu Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?= ($current_page == 'dashboard') ? 'active' : '' ?>" 
                   href="index.php?page=dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <!-- Menu Data Barang -->
            <li class="nav-item">
                <a class="nav-link <?= in_array($current_page, ['barang', 'tambah_barang', 'edit_barang', 'detail_barang']) ? 'active' : '' ?>" 
                   href="index.php?page=barang">
                    <i class="bi bi-box-seam"></i>
                    <span>Data Barang</span>
                </a>
            </li>
            
            <!-- Menu Laporan -->
            <li class="nav-item">
                <a class="nav-link <?= ($current_page == 'laporan') ? 'active' : '' ?>" 
                   href="index.php?page=laporan">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Laporan</span>
                </a>
            </li>
        </ul>
        
        <!-- Info di bawah sidebar -->
        <div class="sidebar-footer">
            <div class="small text-muted px-3">
                <i class="bi bi-info-circle me-1"></i>
                Inventaris App v1.0
            </div>
        </div>
    </div>
</aside>

<!-- Overlay untuk mobile (klik overlay = tutup sidebar) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

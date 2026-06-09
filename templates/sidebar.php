<?php

$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-content">

        <ul class="nav flex-column sidebar-nav">

            <li class="nav-item">
                <a class="nav-link <?= ($current_page == 'dashboard') ? 'active' : '' ?>"
                   href="index.php?page=dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= in_array($current_page, ['barang', 'tambah_barang', 'edit_barang', 'detail_barang']) ? 'active' : '' ?>"
                   href="index.php?page=barang">
                    <i class="bi bi-box-seam"></i>
                    <span>Data Barang</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= ($current_page == 'laporan') ? 'active' : '' ?>"
                   href="index.php?page=laporan">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Laporan</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <div class="small text-muted px-3">
                <i class="bi bi-info-circle me-1"></i>
                Inventaris App v1.0
            </div>
        </div>
    </div>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

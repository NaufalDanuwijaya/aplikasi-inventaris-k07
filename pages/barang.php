<?php
/**
 * ============================================
 * HALAMAN DATA BARANG
 * ============================================
 * Menampilkan semua data barang dengan fitur:
 * - Search (nama, kode, kategori)
 * - Filter (kategori, kondisi)
 * - Pagination (10 per halaman)
 * - Sorting (kode, nama, stok, tanggal)
 * - Aksi: Detail, Edit, Hapus
 * ============================================
 */

// ============================================
// KONFIGURASI PAGINATION
// ============================================
$per_page = 10; // Jumlah data per halaman
$current_page_num = isset($_GET['hal']) ? max(1, (int)$_GET['hal']) : 1;
$offset = ($current_page_num - 1) * $per_page;

// ============================================
// AMBIL PARAMETER SEARCH & FILTER
// ============================================
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';
$filter_kondisi = isset($_GET['kondisi']) ? trim($_GET['kondisi']) : '';

// ============================================
// AMBIL PARAMETER SORTING
// ============================================
$sort_column = isset($_GET['sort']) ? $_GET['sort'] : 'created_at';
$sort_order = isset($_GET['order']) ? $_GET['order'] : 'DESC';

// Whitelist kolom yang bisa di-sort (keamanan)
$allowed_sort = ['kode_barang', 'nama_barang', 'jumlah_stok', 'tanggal_masuk', 'created_at', 'harga_barang'];
if (!in_array($sort_column, $allowed_sort)) {
    $sort_column = 'created_at';
}
$sort_order = strtoupper($sort_order) === 'ASC' ? 'ASC' : 'DESC';

// ============================================
// BUILD QUERY DENGAN FILTER
// ============================================
$where_clauses = [];
$params = [];

// Search: nama_barang, kode_barang, atau kategori
if ($search !== '') {
    $where_clauses[] = "(nama_barang ILIKE :search OR kode_barang ILIKE :search OR kategori ILIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

// Filter: kategori
if ($filter_kategori !== '') {
    $where_clauses[] = "kategori = :kategori";
    $params[':kategori'] = $filter_kategori;
}

// Filter: kondisi
if ($filter_kondisi !== '') {
    $where_clauses[] = "kondisi_barang = :kondisi";
    $params[':kondisi'] = $filter_kondisi;
}

// Gabungkan WHERE clauses
$where_sql = '';
if (!empty($where_clauses)) {
    $where_sql = 'WHERE ' . implode(' AND ', $where_clauses);
}

// ============================================
// HITUNG TOTAL DATA (untuk pagination)
// ============================================
$count_sql = "SELECT COUNT(*) as total FROM items {$where_sql}";
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total_data = $stmt->fetch()['total'];
$total_pages = ceil($total_data / $per_page);

// ============================================
// QUERY DATA BARANG
// ============================================
$sql = "SELECT * FROM items {$where_sql} ORDER BY {$sort_column} {$sort_order} LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);

// Bind parameter filter
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll();

// ============================================
// AMBIL DAFTAR KATEGORI UNIK (untuk filter)
// ============================================
$stmt_kat = $pdo->query("SELECT DISTINCT kategori FROM items ORDER BY kategori");
$kategori_list = $stmt_kat->fetchAll(PDO::FETCH_COLUMN);

// ============================================
// FUNGSI HELPER: Build URL sorting
// ============================================
function sortUrl($column, $current_sort, $current_order) {
    $new_order = ($current_sort === $column && $current_order === 'ASC') ? 'DESC' : 'ASC';
    $params = $_GET;
    $params['sort'] = $column;
    $params['order'] = $new_order;
    unset($params['hal']); // Reset ke halaman 1
    return 'index.php?' . http_build_query($params);
}

function sortIcon($column, $current_sort, $current_order) {
    if ($current_sort !== $column) return '<i class="bi bi-arrow-down-up"></i>';
    return $current_order === 'ASC' ? '<i class="bi bi-arrow-up"></i>' : '<i class="bi bi-arrow-down"></i>';
}
?>

<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h1><i class="bi bi-box-seam me-2 text-primary-custom"></i>Data Barang</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Data Barang</li>
            </ol>
        </nav>
    </div>
    <a href="index.php?page=tambah_barang" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Barang
    </a>
</div>

<!-- ============================================
     SEARCH & FILTER BAR
     ============================================ -->
<div class="search-filter-bar">
    <form method="GET" action="index.php" class="row g-2 align-items-end">
        <input type="hidden" name="page" value="barang">
        
        <!-- Search Input -->
        <div class="col-md-4">
            <label class="form-label fs-sm">Cari Barang</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari nama, kode, atau kategori..." 
                       value="<?= htmlspecialchars($search) ?>">
            </div>
        </div>
        
        <!-- Filter Kategori -->
        <div class="col-md-3">
            <label class="form-label fs-sm">Kategori</label>
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategori_list as $kat): ?>
                <option value="<?= htmlspecialchars($kat) ?>" <?= $filter_kategori === $kat ? 'selected' : '' ?>>
                    <?= htmlspecialchars($kat) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <!-- Filter Kondisi -->
        <div class="col-md-2">
            <label class="form-label fs-sm">Kondisi</label>
            <select name="kondisi" class="form-select">
                <option value="">Semua Kondisi</option>
                <option value="Baik" <?= $filter_kondisi === 'Baik' ? 'selected' : '' ?>>Baik</option>
                <option value="Rusak" <?= $filter_kondisi === 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                <option value="Maintenance" <?= $filter_kondisi === 'Maintenance' ? 'selected' : '' ?>>Maintenance</option>
            </select>
        </div>
        
        <!-- Tombol Filter -->
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-funnel me-1"></i> Filter
            </button>
            <a href="index.php?page=barang" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- ============================================
     TABEL DATA BARANG
     ============================================ -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-600">
            <i class="bi bi-table me-2 text-primary-custom"></i>
            Daftar Barang
            <span class="text-muted fw-normal ms-1">(<?= number_format($total_data) ?> data)</span>
        </h6>
    </div>
    <div class="card-body p-0">
        <?php if (count($items) > 0): ?>
        <div class="table-responsive">
            <table class="table" id="tableBarang">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th class="sortable" onclick="location.href='<?= sortUrl('kode_barang', $sort_column, $sort_order) ?>'">
                            Kode <?= sortIcon('kode_barang', $sort_column, $sort_order) ?>
                        </th>
                        <th class="sortable" onclick="location.href='<?= sortUrl('nama_barang', $sort_column, $sort_order) ?>'">
                            Nama Barang <?= sortIcon('nama_barang', $sort_column, $sort_order) ?>
                        </th>
                        <th>Kategori</th>
                        <th class="sortable" onclick="location.href='<?= sortUrl('jumlah_stok', $sort_column, $sort_order) ?>'">
                            Stok <?= sortIcon('jumlah_stok', $sort_column, $sort_order) ?>
                        </th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                        <th class="sortable" onclick="location.href='<?= sortUrl('tanggal_masuk', $sort_column, $sort_order) ?>'">
                            Tgl Masuk <?= sortIcon('tanggal_masuk', $sort_column, $sort_order) ?>
                        </th>
                        <th class="text-center" width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = $offset + 1;
                    foreach ($items as $item): 
                    ?>
                    <tr>
                        <td class="text-muted"><?= $no++ ?></td>
                        <td>
                            <span class="fw-600 text-primary-custom"><?= htmlspecialchars($item['kode_barang']) ?></span>
                        </td>
                        <td class="fw-500"><?= htmlspecialchars($item['nama_barang']) ?></td>
                        <td><span class="badge-kategori"><?= htmlspecialchars($item['kategori']) ?></span></td>
                        <td>
                            <?php if ($item['jumlah_stok'] < 5): ?>
                                <span class="text-danger fw-600">
                                    <?= $item['jumlah_stok'] ?> 
                                    <i class="bi bi-exclamation-triangle-fill" title="Stok menipis!"></i>
                                </span>
                            <?php else: ?>
                                <span><?= $item['jumlah_stok'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $badge_class = 'badge-baik';
                            if ($item['kondisi_barang'] === 'Rusak') $badge_class = 'badge-rusak';
                            if ($item['kondisi_barang'] === 'Maintenance') $badge_class = 'badge-maintenance';
                            ?>
                            <span class="badge-kondisi <?= $badge_class ?>">
                                <?= htmlspecialchars($item['kondisi_barang']) ?>
                            </span>
                        </td>
                        <td>
                            <small><i class="bi bi-geo-alt text-muted me-1"></i><?= htmlspecialchars($item['lokasi_barang']) ?></small>
                        </td>
                        <td>
                            <small><?= date('d/m/Y', strtotime($item['tanggal_masuk'])) ?></small>
                        </td>
                        <td class="text-center">
                            <!-- Tombol Detail -->
                            <a href="index.php?page=detail_barang&id=<?= $item['id'] ?>" 
                               class="btn btn-action btn-outline-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <!-- Tombol Edit -->
                            <a href="index.php?page=edit_barang&id=<?= $item['id'] ?>" 
                               class="btn btn-action btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <!-- Tombol Hapus -->
                            <button type="button" 
                                    class="btn btn-action btn-outline-danger" 
                                    title="Hapus"
                                    onclick="konfirmasiHapus(<?= $item['id'] ?>, '<?= htmlspecialchars($item['nama_barang'], ENT_QUOTES) ?>')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- ============================================
             PAGINATION
             ============================================ -->
        <?php if ($total_pages > 1): ?>
        <div class="d-flex justify-content-between align-items-center px-3 py-3">
            <div class="text-muted fs-sm">
                Menampilkan <?= $offset + 1 ?> - <?= min($offset + $per_page, $total_data) ?> dari <?= $total_data ?> data
            </div>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <!-- Tombol Previous -->
                    <li class="page-item <?= $current_page_num <= 1 ? 'disabled' : '' ?>">
                        <?php
                        $prev_params = $_GET;
                        $prev_params['hal'] = $current_page_num - 1;
                        ?>
                        <a class="page-link" href="index.php?<?= http_build_query($prev_params) ?>">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    
                    <!-- Nomor Halaman -->
                    <?php
                    $start_page = max(1, $current_page_num - 2);
                    $end_page = min($total_pages, $current_page_num + 2);
                    
                    for ($i = $start_page; $i <= $end_page; $i++):
                        $page_params = $_GET;
                        $page_params['hal'] = $i;
                    ?>
                    <li class="page-item <?= $i === $current_page_num ? 'active' : '' ?>">
                        <a class="page-link" href="index.php?<?= http_build_query($page_params) ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                    
                    <!-- Tombol Next -->
                    <li class="page-item <?= $current_page_num >= $total_pages ? 'disabled' : '' ?>">
                        <?php
                        $next_params = $_GET;
                        $next_params['hal'] = $current_page_num + 1;
                        ?>
                        <a class="page-link" href="index.php?<?= http_build_query($next_params) ?>">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
        <!-- Empty State -->
        <div class="empty-state">
            <i class="bi bi-search"></i>
            <h5>Data Tidak Ditemukan</h5>
            <p>
                <?php if ($search || $filter_kategori || $filter_kondisi): ?>
                    Tidak ada barang yang sesuai dengan filter pencarian.
                <?php else: ?>
                    Belum ada data barang. Mulai tambahkan barang pertama.
                <?php endif; ?>
            </p>
            <a href="index.php?page=tambah_barang" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Tambah Barang
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================
     MODAL KONFIRMASI HAPUS
     ============================================ -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalHapusLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-trash text-danger" style="font-size: 3rem;"></i>
                <p class="mt-3 mb-1">Apakah Anda yakin ingin menghapus barang:</p>
                <h5 class="fw-bold text-danger" id="hapusNamaBarang"></h5>
                <p class="text-muted small">Data yang dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </button>
                <a href="#" class="btn btn-danger" id="btnHapusConfirm">
                    <i class="bi bi-trash me-1"></i> Ya, Hapus
                </a>
            </div>
        </div>
    </div>
</div>

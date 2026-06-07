<?php
/**
 * ============================================
 * HALAMAN EDIT BARANG
 * ============================================
 * Form untuk mengubah data barang yang sudah ada.
 * - Load data existing dari database
 * - Validasi server-side
 * - Redirect dengan flash message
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
// AMBIL DATA BARANG DARI DATABASE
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

// ============================================
// PROSES UPDATE DATA (POST)
// ============================================
$errors = [];
$old = $item; // Default: data dari database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $old = [
        'kode_barang'     => $item['kode_barang'], // Kode tidak bisa diubah
        'nama_barang'     => trim($_POST['nama_barang'] ?? ''),
        'kategori'        => trim($_POST['kategori'] ?? ''),
        'jumlah_stok'     => trim($_POST['jumlah_stok'] ?? ''),
        'kondisi_barang'  => trim($_POST['kondisi_barang'] ?? ''),
        'lokasi_barang'   => trim($_POST['lokasi_barang'] ?? ''),
        'tanggal_masuk'   => trim($_POST['tanggal_masuk'] ?? ''),
        'harga_barang'    => trim($_POST['harga_barang'] ?? ''),
        'deskripsi_barang' => trim($_POST['deskripsi_barang'] ?? ''),
    ];
    
    // ============================================
    // VALIDASI INPUT
    // ============================================
    
    if (empty($old['nama_barang'])) {
        $errors[] = 'Nama barang wajib diisi.';
    }
    
    if (empty($old['kategori'])) {
        $errors[] = 'Kategori wajib dipilih.';
    }
    
    if ($old['jumlah_stok'] === '' || !is_numeric($old['jumlah_stok'])) {
        $errors[] = 'Jumlah stok harus berupa angka.';
    } elseif ((int)$old['jumlah_stok'] < 0) {
        $errors[] = 'Jumlah stok tidak boleh negatif.';
    }
    
    $valid_kondisi = ['Baik', 'Rusak', 'Maintenance'];
    if (!in_array($old['kondisi_barang'], $valid_kondisi)) {
        $errors[] = 'Kondisi barang tidak valid.';
    }
    
    if (empty($old['lokasi_barang'])) {
        $errors[] = 'Lokasi barang wajib diisi.';
    }
    
    if (empty($old['tanggal_masuk'])) {
        $errors[] = 'Tanggal masuk wajib diisi.';
    } elseif (!strtotime($old['tanggal_masuk'])) {
        $errors[] = 'Tanggal masuk tidak valid.';
    }
    
    // Bersihkan format harga
    $harga_clean = str_replace('.', '', $old['harga_barang']);
    $harga_clean = str_replace(',', '.', $harga_clean);
    if ($harga_clean === '' || !is_numeric($harga_clean)) {
        $errors[] = 'Harga barang harus berupa angka.';
    } elseif ((float)$harga_clean < 0) {
        $errors[] = 'Harga barang tidak boleh negatif.';
    }
    
    // ============================================
    // UPDATE KE DATABASE JIKA TIDAK ADA ERROR
    // ============================================
    if (empty($errors)) {
        try {
            $sql = "UPDATE items SET 
                        nama_barang = :nama,
                        kategori = :kategori,
                        jumlah_stok = :stok,
                        kondisi_barang = :kondisi,
                        lokasi_barang = :lokasi,
                        tanggal_masuk = :tanggal,
                        harga_barang = :harga,
                        deskripsi_barang = :deskripsi
                    WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nama'      => $old['nama_barang'],
                ':kategori'  => $old['kategori'],
                ':stok'      => (int) $old['jumlah_stok'],
                ':kondisi'   => $old['kondisi_barang'],
                ':lokasi'    => $old['lokasi_barang'],
                ':tanggal'   => $old['tanggal_masuk'],
                ':harga'     => (float) $harga_clean,
                ':deskripsi' => $old['deskripsi_barang'] ?: null,
                ':id'        => $id,
            ]);
            
            $_SESSION['success'] = 'Data barang berhasil diupdate!';
            header('Location: index.php?page=barang');
            exit;
            
        } catch (PDOException $e) {
            $errors[] = 'Gagal mengupdate data: ' . $e->getMessage();
        }
    }
}

// Format harga untuk tampilan form
$display_harga = isset($old['harga_barang']) ? number_format((float)$old['harga_barang'], 0, ',', '.') : '0';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $display_harga = $old['harga_barang']; // Tetap tampilkan input user
}
?>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="bi bi-pencil-square me-2 text-primary-custom"></i>Edit Barang</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php?page=dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="index.php?page=barang">Data Barang</a></li>
            <li class="breadcrumb-item active">Edit Barang</li>
        </ol>
    </nav>
</div>

<!-- Tampilkan Error Validasi -->
<?php if (!empty($errors)): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>Terjadi kesalahan:</strong>
    <ul class="mb-0 mt-1">
        <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- ============================================
     FORM EDIT BARANG
     ============================================ -->
<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-600">
            <i class="bi bi-pencil me-2 text-primary-custom"></i>
            Edit Data Barang: <?= htmlspecialchars($item['kode_barang']) ?>
        </h6>
    </div>
    <div class="card-body">
        <form method="POST" action="index.php?page=edit_barang&id=<?= $id ?>" id="formEditBarang">
            <div class="row g-3">
                <!-- Kode Barang (Readonly) -->
                <div class="col-md-6">
                    <label for="kode_barang" class="form-label">
                        Kode Barang
                    </label>
                    <input type="text" class="form-control bg-light" id="kode_barang" 
                           value="<?= htmlspecialchars($old['kode_barang']) ?>" readonly>
                    <div class="form-text">Kode barang tidak dapat diubah.</div>
                </div>
                
                <!-- Nama Barang -->
                <div class="col-md-6">
                    <label for="nama_barang" class="form-label">
                        Nama Barang <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" 
                           value="<?= htmlspecialchars($old['nama_barang']) ?>"
                           placeholder="Contoh: Laptop ASUS VivoBook" required>
                </div>
                
                <!-- Kategori -->
                <div class="col-md-6">
                    <label for="kategori" class="form-label">
                        Kategori <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $kategori_options = ['Elektronik', 'Furniture', 'ATK', 'Jaringan'];
                        foreach ($kategori_options as $kat):
                        ?>
                        <option value="<?= $kat ?>" <?= ($old['kategori'] === $kat) ? 'selected' : '' ?>>
                            <?= $kat ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Jumlah Stok -->
                <div class="col-md-6">
                    <label for="jumlah_stok" class="form-label">
                        Jumlah Stok <span class="text-danger">*</span>
                    </label>
                    <input type="number" class="form-control" id="jumlah_stok" name="jumlah_stok" 
                           value="<?= htmlspecialchars($old['jumlah_stok']) ?>"
                           min="0" placeholder="0" required>
                </div>
                
                <!-- Kondisi Barang -->
                <div class="col-md-6">
                    <label for="kondisi_barang" class="form-label">
                        Kondisi Barang <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="kondisi_barang" name="kondisi_barang" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <?php
                        $kondisi_options = ['Baik', 'Rusak', 'Maintenance'];
                        foreach ($kondisi_options as $kon):
                        ?>
                        <option value="<?= $kon ?>" <?= ($old['kondisi_barang'] === $kon) ? 'selected' : '' ?>>
                            <?= $kon ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Lokasi Barang -->
                <div class="col-md-6">
                    <label for="lokasi_barang" class="form-label">
                        Lokasi Barang <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="lokasi_barang" name="lokasi_barang" required>
                        <option value="">-- Pilih Lokasi --</option>
                        <?php
                        $lokasi_options = ['Lab Komputer', 'Gudang', 'Ruang Admin'];
                        foreach ($lokasi_options as $lok):
                        ?>
                        <option value="<?= $lok ?>" <?= ($old['lokasi_barang'] === $lok) ? 'selected' : '' ?>>
                            <?= $lok ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Tanggal Masuk -->
                <div class="col-md-6">
                    <label for="tanggal_masuk" class="form-label">
                        Tanggal Masuk <span class="text-danger">*</span>
                    </label>
                    <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" 
                           value="<?= htmlspecialchars($old['tanggal_masuk']) ?>" required>
                </div>
                
                <!-- Harga Barang -->
                <div class="col-md-6">
                    <label for="harga_barang" class="form-label">
                        Harga Barang (Rp) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">Rp</span>
                        <input type="text" class="form-control" id="harga_barang" name="harga_barang" 
                               value="<?= htmlspecialchars($display_harga) ?>"
                               placeholder="0" required>
                    </div>
                </div>
                
                <!-- Deskripsi Barang -->
                <div class="col-12">
                    <label for="deskripsi_barang" class="form-label">
                        Deskripsi Barang <span class="text-muted">(Opsional)</span>
                    </label>
                    <textarea class="form-control" id="deskripsi_barang" name="deskripsi_barang" 
                              rows="3" placeholder="Tuliskan deskripsi atau catatan..."><?= htmlspecialchars($old['deskripsi_barang'] ?? '') ?></textarea>
                </div>
            </div>
            
            <!-- Tombol Aksi -->
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Update Barang
                </button>
                <a href="index.php?page=barang" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

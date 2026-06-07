<?php
/**
 * ============================================
 * HALAMAN TAMBAH BARANG
 * ============================================
 * Form untuk menambahkan data barang baru.
 * - Auto-generate kode barang (BRG-XXX)
 * - Validasi server-side
 * - Redirect dengan flash message
 * ============================================
 */

// ============================================
// GENERATE KODE BARANG OTOMATIS
// Format: BRG-001, BRG-002, dst
// ============================================
$stmt = $pdo->query("SELECT kode_barang FROM items ORDER BY id DESC LIMIT 1");
$last_item = $stmt->fetch();

if ($last_item) {
    // Ambil nomor dari kode terakhir (contoh: BRG-015 -> 15)
    $last_number = (int) substr($last_item['kode_barang'], 4);
    $new_number = $last_number + 1;
} else {
    $new_number = 1;
}
// Format ke BRG-001
$kode_barang = 'BRG-' . str_pad($new_number, 3, '0', STR_PAD_LEFT);

// ============================================
// PROSES SIMPAN DATA (POST)
// ============================================
$errors = [];
$old = []; // Menyimpan input sebelumnya jika error

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $old = [
        'kode_barang'     => trim($_POST['kode_barang'] ?? ''),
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
    
    // Nama barang wajib diisi
    if (empty($old['nama_barang'])) {
        $errors[] = 'Nama barang wajib diisi.';
    }
    
    // Kategori wajib diisi
    if (empty($old['kategori'])) {
        $errors[] = 'Kategori wajib dipilih.';
    }
    
    // Jumlah stok harus angka dan tidak negatif
    if ($old['jumlah_stok'] === '' || !is_numeric($old['jumlah_stok'])) {
        $errors[] = 'Jumlah stok harus berupa angka.';
    } elseif ((int)$old['jumlah_stok'] < 0) {
        $errors[] = 'Jumlah stok tidak boleh negatif.';
    }
    
    // Kondisi barang wajib dipilih
    $valid_kondisi = ['Baik', 'Rusak', 'Maintenance'];
    if (!in_array($old['kondisi_barang'], $valid_kondisi)) {
        $errors[] = 'Kondisi barang tidak valid.';
    }
    
    // Lokasi wajib diisi
    if (empty($old['lokasi_barang'])) {
        $errors[] = 'Lokasi barang wajib diisi.';
    }
    
    // Tanggal masuk wajib dan harus valid
    if (empty($old['tanggal_masuk'])) {
        $errors[] = 'Tanggal masuk wajib diisi.';
    } elseif (!strtotime($old['tanggal_masuk'])) {
        $errors[] = 'Tanggal masuk tidak valid.';
    }
    
    // Harga harus angka (bersihkan format titik dulu)
    $harga_clean = str_replace('.', '', $old['harga_barang']);
    $harga_clean = str_replace(',', '.', $harga_clean);
    if ($harga_clean === '' || !is_numeric($harga_clean)) {
        $errors[] = 'Harga barang harus berupa angka.';
    } elseif ((float)$harga_clean < 0) {
        $errors[] = 'Harga barang tidak boleh negatif.';
    }
    
    // ============================================
    // SIMPAN KE DATABASE JIKA TIDAK ADA ERROR
    // ============================================
    if (empty($errors)) {
        try {
            $sql = "INSERT INTO items (kode_barang, nama_barang, kategori, jumlah_stok, kondisi_barang, lokasi_barang, tanggal_masuk, harga_barang, deskripsi_barang) 
                    VALUES (:kode, :nama, :kategori, :stok, :kondisi, :lokasi, :tanggal, :harga, :deskripsi)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':kode'      => $old['kode_barang'],
                ':nama'      => $old['nama_barang'],
                ':kategori'  => $old['kategori'],
                ':stok'      => (int) $old['jumlah_stok'],
                ':kondisi'   => $old['kondisi_barang'],
                ':lokasi'    => $old['lokasi_barang'],
                ':tanggal'   => $old['tanggal_masuk'],
                ':harga'     => (float) $harga_clean,
                ':deskripsi' => $old['deskripsi_barang'] ?: null,
            ]);
            
            // Set flash message sukses
            $_SESSION['success'] = 'Data barang berhasil ditambahkan!';
            header('Location: index.php?page=barang');
            exit;
            
        } catch (PDOException $e) {
            $errors[] = 'Gagal menyimpan data: ' . $e->getMessage();
        }
    }
}
?>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="bi bi-plus-circle me-2 text-primary-custom"></i>Tambah Barang</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php?page=dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="index.php?page=barang">Data Barang</a></li>
            <li class="breadcrumb-item active">Tambah Barang</li>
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
     FORM TAMBAH BARANG
     ============================================ -->
<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-600">
            <i class="bi bi-pencil-square me-2 text-primary-custom"></i>
            Form Tambah Barang Baru
        </h6>
    </div>
    <div class="card-body">
        <form method="POST" action="index.php?page=tambah_barang" id="formTambahBarang">
            <div class="row g-3">
                <!-- Kode Barang (Auto-generate, readonly) -->
                <div class="col-md-6">
                    <label for="kode_barang" class="form-label">
                        Kode Barang <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control bg-light" id="kode_barang" name="kode_barang" 
                           value="<?= htmlspecialchars($old['kode_barang'] ?? $kode_barang) ?>" readonly>
                    <div class="form-text">Kode barang di-generate otomatis.</div>
                </div>
                
                <!-- Nama Barang -->
                <div class="col-md-6">
                    <label for="nama_barang" class="form-label">
                        Nama Barang <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" 
                           value="<?= htmlspecialchars($old['nama_barang'] ?? '') ?>"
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
                        <option value="<?= $kat ?>" <?= (($old['kategori'] ?? '') === $kat) ? 'selected' : '' ?>>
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
                           value="<?= htmlspecialchars($old['jumlah_stok'] ?? '0') ?>"
                           min="0" placeholder="0" required>
                    <div class="form-text">Stok tidak boleh negatif.</div>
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
                        <option value="<?= $kon ?>" <?= (($old['kondisi_barang'] ?? '') === $kon) ? 'selected' : '' ?>>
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
                        <option value="<?= $lok ?>" <?= (($old['lokasi_barang'] ?? '') === $lok) ? 'selected' : '' ?>>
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
                           value="<?= htmlspecialchars($old['tanggal_masuk'] ?? date('Y-m-d')) ?>" required>
                </div>
                
                <!-- Harga Barang -->
                <div class="col-md-6">
                    <label for="harga_barang" class="form-label">
                        Harga Barang (Rp) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">Rp</span>
                        <input type="text" class="form-control" id="harga_barang" name="harga_barang" 
                               value="<?= htmlspecialchars($old['harga_barang'] ?? '0') ?>"
                               placeholder="0" required>
                    </div>
                    <div class="form-text">Masukkan angka tanpa titik/koma.</div>
                </div>
                
                <!-- Deskripsi Barang -->
                <div class="col-12">
                    <label for="deskripsi_barang" class="form-label">
                        Deskripsi Barang <span class="text-muted">(Opsional)</span>
                    </label>
                    <textarea class="form-control" id="deskripsi_barang" name="deskripsi_barang" 
                              rows="3" placeholder="Tuliskan deskripsi atau catatan tentang barang..."><?= htmlspecialchars($old['deskripsi_barang'] ?? '') ?></textarea>
                </div>
            </div>
            
            <!-- Tombol Aksi -->
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Barang
                </button>
                <a href="index.php?page=barang" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

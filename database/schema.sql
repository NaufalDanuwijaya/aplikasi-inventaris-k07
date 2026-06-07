-- ============================================
-- SISTEM INVENTARIS BARANG
-- Database Schema untuk PostgreSQL
-- ============================================

-- Buat database (jalankan manual di psql)
-- CREATE DATABASE inventory_barang;

-- ============================================
-- TABEL: items
-- Menyimpan semua data barang inventaris
-- ============================================
CREATE TABLE IF NOT EXISTS items (
    id SERIAL PRIMARY KEY,                                          -- ID auto increment
    kode_barang VARCHAR(20) UNIQUE NOT NULL,                        -- Kode unik: BRG-001, BRG-002
    nama_barang VARCHAR(255) NOT NULL,                              -- Nama barang
    kategori VARCHAR(100) NOT NULL,                                 -- Kategori: Elektronik, Furniture, ATK, Jaringan
    jumlah_stok INTEGER NOT NULL DEFAULT 0 CHECK (jumlah_stok >= 0), -- Stok tidak boleh negatif
    kondisi_barang VARCHAR(50) NOT NULL DEFAULT 'Baik',             -- Kondisi: Baik, Rusak, Maintenance
    lokasi_barang VARCHAR(255) NOT NULL,                            -- Lokasi penyimpanan
    tanggal_masuk DATE NOT NULL,                                    -- Tanggal barang masuk
    harga_barang DECIMAL(15,2) NOT NULL DEFAULT 0 CHECK (harga_barang >= 0), -- Harga barang
    deskripsi_barang TEXT,                                          -- Deskripsi opsional
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP                  -- Waktu data dibuat
);

-- ============================================
-- INDEX untuk performa pencarian
-- ============================================
CREATE INDEX IF NOT EXISTS idx_items_kode ON items(kode_barang);
CREATE INDEX IF NOT EXISTS idx_items_nama ON items(nama_barang);
CREATE INDEX IF NOT EXISTS idx_items_kategori ON items(kategori);
CREATE INDEX IF NOT EXISTS idx_items_kondisi ON items(kondisi_barang);

-- ============================================
-- DATA CONTOH (Sample Data)
-- ============================================
INSERT INTO items (kode_barang, nama_barang, kategori, jumlah_stok, kondisi_barang, lokasi_barang, tanggal_masuk, harga_barang, deskripsi_barang) VALUES
('BRG-001', 'Laptop ASUS VivoBook', 'Elektronik', 10, 'Baik', 'Lab Komputer', '2024-01-15', 8500000.00, 'Laptop untuk praktikum mahasiswa'),
('BRG-002', 'Monitor LG 24 inch', 'Elektronik', 15, 'Baik', 'Lab Komputer', '2024-01-20', 2500000.00, 'Monitor tambahan untuk lab'),
('BRG-003', 'Meja Kerja Kayu', 'Furniture', 20, 'Baik', 'Ruang Admin', '2024-02-01', 1200000.00, 'Meja kerja standar kantor'),
('BRG-004', 'Kursi Putar', 'Furniture', 25, 'Baik', 'Ruang Admin', '2024-02-05', 850000.00, 'Kursi ergonomis untuk staff'),
('BRG-005', 'Printer Epson L3210', 'Elektronik', 3, 'Baik', 'Ruang Admin', '2024-02-10', 3200000.00, 'Printer multifungsi'),
('BRG-006', 'Kertas HVS A4', 'ATK', 50, 'Baik', 'Gudang', '2024-02-15', 55000.00, 'Kertas A4 80gsm per rim'),
('BRG-007', 'Switch Hub 24 Port', 'Jaringan', 5, 'Baik', 'Lab Komputer', '2024-03-01', 1500000.00, 'Switch untuk jaringan LAN lab'),
('BRG-008', 'Kabel UTP Cat6', 'Jaringan', 8, 'Baik', 'Gudang', '2024-03-05', 450000.00, 'Kabel jaringan per roll 305m'),
('BRG-009', 'Proyektor Epson', 'Elektronik', 2, 'Rusak', 'Gudang', '2024-03-10', 7500000.00, 'Proyektor untuk presentasi - lampu mati'),
('BRG-010', 'Whiteboard 120x240', 'Furniture', 4, 'Maintenance', 'Lab Komputer', '2024-03-15', 650000.00, 'Whiteboard besar - perlu dibersihkan'),
('BRG-011', 'Mouse Wireless', 'Elektronik', 2, 'Baik', 'Lab Komputer', '2024-04-01', 150000.00, 'Mouse logitech wireless'),
('BRG-012', 'Keyboard Mechanical', 'Elektronik', 3, 'Rusak', 'Gudang', '2024-04-05', 350000.00, 'Keyboard rusak beberapa tombol'),
('BRG-013', 'Router WiFi', 'Jaringan', 1, 'Maintenance', 'Lab Komputer', '2024-04-10', 900000.00, 'Router perlu update firmware'),
('BRG-014', 'Stapler Besar', 'ATK', 10, 'Baik', 'Ruang Admin', '2024-04-15', 75000.00, 'Stapler heavy duty'),
('BRG-015', 'Lemari Arsip Besi', 'Furniture', 3, 'Baik', 'Gudang', '2024-05-01', 2800000.00, 'Lemari arsip 4 laci');

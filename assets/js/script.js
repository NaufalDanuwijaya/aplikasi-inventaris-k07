/**
 * ============================================
 * SISTEM INVENTARIS BARANG
 * Custom JavaScript
 * ============================================
 * Berisi fungsi-fungsi interaktif:
 * - Toggle sidebar
 * - Konfirmasi hapus
 * - Format angka
 * - Auto-dismiss alerts
 * ============================================
 */

// ============================================
// SIDEBAR TOGGLE
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    // Toggle sidebar saat tombol diklik
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });
    }
    
    // Tutup sidebar saat overlay diklik (mobile)
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
    }
    
    // Tutup sidebar saat resize ke desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 991.98) {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        }
    });
});

// ============================================
// KONFIRMASI HAPUS BARANG
// Mengisi data ke modal konfirmasi
// ============================================
function konfirmasiHapus(id, namaBarang) {
    // Set nama barang di modal
    document.getElementById('hapusNamaBarang').textContent = namaBarang;
    
    // Set link hapus dengan ID barang
    document.getElementById('btnHapusConfirm').href = 'index.php?page=hapus_barang&id=' + id;
    
    // Tampilkan modal
    var modal = new bootstrap.Modal(document.getElementById('modalHapus'));
    modal.show();
}

// ============================================
// FORMAT ANGKA KE RUPIAH
// Contoh: 1000000 -> 1.000.000
// ============================================
function formatRupiah(angka) {
    var number_string = angka.toString().replace(/[^,\d]/g, ''),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        var separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
    return rupiah;
}

// ============================================
// INPUT HARGA OTOMATIS FORMAT
// Saat user mengetik harga, otomatis diformat
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    var inputHarga = document.getElementById('harga_barang');
    
    if (inputHarga) {
        inputHarga.addEventListener('input', function(e) {
            // Ambil nilai numerik saja
            var value = this.value.replace(/[^\d]/g, '');
            // Format ke rupiah
            if (value) {
                this.value = formatRupiah(value);
            }
        });
    }
});

// ============================================
// AUTO-DISMISS ALERT
// Alert otomatis hilang setelah 5 detik
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    var alerts = document.querySelectorAll('.alert-dismissible');
    
    alerts.forEach(function(alert) {
        setTimeout(function() {
            // Gunakan Bootstrap dismiss
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000); // 5 detik
    });
});

// ============================================
// PRINT LAPORAN
// ============================================
function printLaporan() {
    window.print();
}

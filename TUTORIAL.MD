# Tutorial Deploy Aplikasi Inventaris Barang ke Heroku

Dokumen ini berisi panduan lengkap langkah-demi-langkah untuk mendeploy aplikasi web **Sistem Inventaris Barang** (PHP & PostgreSQL) Anda ke Heroku Cloud Platform.

---

## 📋 Prasyarat Sebelum Memulai
Sebelum melakukan deployment, pastikan Anda telah menyiapkan hal-hal berikut:
1. **Akun Heroku**: Daftar di [Heroku](https://www.heroku.com/) (memerlukan kartu kredit/debit untuk verifikasi akun, meskipun nantinya bisa memilih opsi database gratis dari luar).
2. **Heroku CLI**: Unduh dan instal [Heroku CLI](https://devcenter.heroku.com/articles/heroku-cli) pada komputer Anda.
3. **Git**: Pastikan Git sudah terpasang di komputer Anda.
4. **Database PostgreSQL**: Anda memiliki opsi untuk menggunakan addon berbayar Heroku (mulai dari \$5/bulan) atau menggunakan penyedia PostgreSQL gratis eksternal seperti **Neon.tech** atau **Supabase**.

---

## 🚀 Langkah-Langkah Deployment

### Langkah 1: Login dan Inisialisasi Aplikasi di Heroku
1. Buka terminal atau PowerShell di direktori proyek Anda (`inventory-app`).
2. Masuk ke akun Heroku Anda dengan perintah:
   ```bash
   heroku login
   ```
   *Terminal akan mengarahkan Anda ke browser untuk melakukan login.*

3. Buat aplikasi baru di Heroku:
   ```bash
   heroku create nama-aplikasi-anda
   ```
   *Ganti `nama-aplikasi-anda` dengan nama unik yang Anda inginkan (misalnya: `inventaris-barang-cc`).*

---

### Langkah 2: Setup Database PostgreSQL
Karena aplikasi ini menggunakan PostgreSQL dan telah dikonfigurasi di file [database.php](file:///c:/Users/62812/Downloads/TUBES%20CC%20FINAL/inventory-app/config/database.php) untuk membaca environment variable `DATABASE_URL`, Anda memiliki dua pilihan:

#### Opsi A: Menggunakan Heroku Postgres Addon (Berbayar - \$5/bulan)
Jika akun Heroku Anda sudah terverifikasi, Anda dapat membuat database PostgreSQL langsung di Heroku:
```bash
heroku addons:create heroku-postgresql:essential-0 -a nama-aplikasi-anda
```
*Heroku secara otomatis akan mengonfigurasi dan menambahkan environment variable `DATABASE_URL` ke aplikasi Anda.*

#### Opsi B: Menggunakan PostgreSQL Eksternal Gratis (Rekomendasi Gratis - Neon / Supabase)
Jika Anda ingin gratis tanpa biaya tambahan:
1. Daftar dan buat project baru di **[Neon.tech](https://neon.tech)** atau **[Supabase](https://supabase.com)**.
2. Dapatkan string koneksi database PostgreSQL (URI) Anda. Formatnya akan seperti:
   `postgres://username:password@host:port/dbname?sslmode=require`
3. Atur string koneksi tersebut sebagai environment variable `DATABASE_URL` di Heroku:
   ```bash
   heroku config:set DATABASE_URL="postgres://username:password@host:port/dbname?sslmode=require" -a nama-aplikasi-anda
   ```

---

### Langkah 3: Import Schema Database (`schema.sql`)
Anda perlu mengunggah struktur tabel dan data sampel ke database PostgreSQL cloud yang telah dibuat.

#### Jika Menggunakan Heroku Postgres (Opsi A)
Jalankan file SQL langsung melalui Heroku CLI.
* **Untuk Windows PowerShell**:
  ```powershell
  Get-Content database/schema.sql -Raw | heroku pg:psql -a nama-aplikasi-anda
  ```
* **Untuk Command Prompt (CMD) atau Git Bash**:
  ```bash
  heroku pg:psql -a nama-aplikasi-anda < database/schema.sql
  ```

#### Jika Menggunakan Database Eksternal (Opsi B)
1. Salin seluruh isi dari file [schema.sql](file:///c:/Users/62812/Downloads/TUBES%20CC%20FINAL/inventory-app/database/schema.sql).
2. Buka dashboard Neon/Supabase Anda, lalu masuk ke bagian **SQL Editor** / **Console**.
3. Tempelkan (paste) kode SQL tersebut dan jalankan (**Run**) untuk membuat tabel dan memasukkan data contoh.

---

### Langkah 4: Pastikan File Konfigurasi Heroku Siap
Aplikasi ini sudah dilengkapi dengan dua file penting untuk Heroku:
1. **[composer.json](file:///c:/Users/62812/Downloads/TUBES%20CC%20FINAL/inventory-app/composer.json)**: Memberitahu Heroku bahwa ini adalah aplikasi PHP dan membutuhkan modul `ext-pdo_pgsql`.
2. **[Procfile](file:///c:/Users/62812/Downloads/TUBES%20CC%20FINAL/inventory-app/Procfile)**: Memberitahu Heroku cara menjalankan aplikasi menggunakan web server Apache bawaan Heroku (`web: vendor/bin/heroku-php-apache2`).

---

### Langkah 5: Commit dan Deploy Kode ke Heroku
Gunakan Git untuk mengirimkan kode aplikasi Anda ke server Heroku.

1. Tambahkan semua file dan lakukan commit:
   ```bash
   git add .
   git commit -m "Persiapan deploy Heroku"
   ```
2. Pastikan branch local Anda adalah `main` atau `master`. Jalankan perintah berikut untuk mengirim kode ke Heroku:
   * Jika branch Anda adalah **main**:
     ```bash
     git push heroku main
     ```
   * Jika branch Anda adalah **master**:
     ```bash
     git push heroku master
     ```

*Heroku akan mendeteksi PHP buildpack, menginstal dependensi, dan mengaktifkan ekstensi PDO PgSQL secara otomatis.*

---

### Langkah 6: Buka Aplikasi Anda!
Setelah proses push selesai dan berhasil, Anda dapat langsung membuka aplikasi di browser:
```bash
heroku open
```
Atau akses URL yang disediakan oleh Heroku (misalnya: `https://nama-aplikasi-anda.herokuapp.com/`).

---

## 🔄 Cara Mendeploy Ulang (Redeploy) Setelah Perbaikan Kode

Jika Anda telah melakukan perubahan, perbaikan bug, atau menambahkan fitur baru di lokal dan ingin memperbarui aplikasi di Heroku, ikuti langkah-langkah mudah berikut:

### Langkah 1: Simpan dan Tambahkan Perubahan ke Git
Pastikan semua perubahan file Anda sudah disimpan di code editor, lalu buka terminal dan jalankan:
```bash
git add .
```

### Langkah 2: Lakukan Commit Perubahan
Buat pesan commit baru yang menjelaskan perubahan atau perbaikan yang Anda lakukan:
```bash
git commit -m "Memperbaiki [nama bug/fitur yang diperbarui]"
```
*(Contoh: `git commit -m "Memperbaiki tampilan sidebar di mobile"`)*

### Langkah 3: Push Perubahan ke Heroku
Kirim perubahan kode terbaru Anda ke server Heroku:
* Jika branch lokal Anda adalah **main**:
  ```bash
  git push heroku main
  ```
* Jika branch lokal Anda adalah **master**:
  ```bash
  git push heroku master
  ```

Heroku akan secara otomatis mendeteksi adanya perubahan, memulai proses build ulang, menginstal dependensi baru jika ada, dan merilis versi terbaru aplikasi Anda tanpa mematikan aplikasi yang sedang berjalan (Zero-Downtime Deployment).

---

## 🛠️ Tips & Troubleshooting

* **Melihat Log Error**: Jika aplikasi menampilkan error *500 Internal Server Error* atau sejenisnya, periksa log aplikasi Anda secara real-time dengan perintah:
  ```bash
  heroku logs --tail -a nama-aplikasi-anda
  ```
* **Memastikan Environment Variables**: Anda bisa mengecek apakah variabel `DATABASE_URL` sudah terdaftar dengan benar dengan perintah:
  ```bash
  heroku config -a nama-aplikasi-anda
  ```
* **Error Connection Refused / Timeout**: Pastikan database eksternal Anda (jika memakai Opsi B) mengizinkan koneksi dari alamat IP luar (Heroku dinamis, jadi gunakan `sslmode=require` atau nonaktifkan IP restriction).

# Narasi Presentasi / Video Tutorial: Deployment Aplikasi PHP ke Heroku

Berikut adalah narasi (script) yang bisa Anda gunakan saat presentasi atau membuat video tutorial berdasarkan file `TUTORIAL.MD`.

---

**[Pembukaan & Penjelasan Aplikasi]**
"Halo semuanya! Pada kesempatan kali ini, saya akan mendemonstrasikan cara melakukan deployment sebuah aplikasi website ke layanan cloud Heroku. 

Aplikasi yang akan kita deploy ini adalah **Aplikasi Inventaris Barang**. Secara fungsional, aplikasi ini dirancang untuk memudahkan proses pencatatan stok, di mana kita bisa menambah, mengedit, melihat, dan menghapus data barang (sistem CRUD). 

Dari segi arsitektur teknologi, aplikasi ini dibangun menggunakan bahasa pemrograman **PHP Native** (tanpa framework) sebagai sistem *backend*-nya, dipadukan dengan HTML, CSS, dan JavaScript untuk antarmuka pengguna (*frontend*). Sementara itu, untuk pengelolaan databasenya, aplikasi ini menggunakan **PostgreSQL**—sebuah sistem manajemen database relasional yang sangat tangguh, aman, dan kompatibel untuk di-hosting di layanan cloud seperti Heroku."

**[Prasyarat]**
"Sebelum mulai, pastikan di komputer kita sudah terinstal Git dan Heroku CLI. Jika belum, kalian bisa mengunduhnya terlebih dahulu dari situs resminya."

**[Langkah 1: Login dan Buat Aplikasi di Heroku]**
"Langkah pertama yang harus kita lakukan adalah masuk ke akun Heroku kita lewat terminal. Kita cukup mengetikkan perintah `heroku login -i` atau `heroku login` biasa. Setelah berhasil login, kita akan membuat 'wadah' aplikasinya di Heroku dengan menjalankan perintah `heroku create`, diikuti dengan nama aplikasi kita, misalnya `aplikasi-inventaris-k07`."

**[Langkah 2: Setup Database PostgreSQL]**
"Karena aplikasi ini memerlukan database, kita harus menyiapkannya. Di sini ada dua pilihan: kita bisa pakai add-on bawaan Heroku, atau pakai layanan eksternal gratis seperti Supabase atau Neon. 
Untuk tutorial ini, mari kita anggap kita menggunakan layanan bawaan Heroku. Kita tinggal mengetikkan `heroku addons:create heroku-postgresql:essential-0` untuk membuat database PostgreSQL secara otomatis di Heroku."

**[Langkah 3: Import Schema Database]**
"Setelah database-nya jadi, tentu saja masih kosong. Nah, kita perlu memasukkan tabel dan data contoh ke dalamnya. Kita bisa menjalankan file `schema.sql` yang sudah kita siapkan. Caranya, kita bisa eksekusi langsung dari terminal menggunakan perintah `heroku pg:psql` yang diarahkan ke file `schema.sql` kita. Atau kalau mau lebih visual, kita bisa koneksikan database Heroku tersebut ke aplikasi seperti DBeaver, lalu jalankan (run) kode SQL-nya di sana."

**[Langkah 4: Memastikan File Konfigurasi Siap]**
"Sebelum kita upload kode ke Heroku, ada dua file penting yang wajib ada di folder aplikasi kita:
Yang pertama adalah `composer.json`. File ini memberitahu Heroku bahwa ini adalah aplikasi PHP dan kita butuh modul untuk PostgreSQL. Jangan lupa juga kita harus punya file `composer.lock` yang didapat dari perintah `composer update`.
Lalu yang kedua adalah `Procfile`. File ini gunanya memberi instruksi ke Heroku untuk menjalankan web server Apache agar aplikasi kita bisa diakses."

**[Langkah 5: Upload dan Deploy ke Heroku]**
"Langkah terakhir adalah meng-upload kode kita ke server Heroku. Caranya sama persis seperti kita push ke GitHub.
Pertama, kita ketik `git add .` untuk menambahkan semua perubahan.
Lalu `git commit -m "Persiapan deploy ke Heroku"` untuk menyimpan perubahan tersebut.
Dan yang paling penting, kita ketik `git push heroku master` atau `git push heroku main` untuk mengirimkan kodenya.
Nah, di tahap ini kita tinggal tunggu saja. Heroku akan secara otomatis mendeteksi bahwa ini aplikasi PHP, men-download komponen yang diperlukan, dan menjalankan aplikasinya."

**[Penutup]**
"Jika sudah muncul tulisan _deployed to Heroku_, artinya aplikasi kita sudah berhasil online! Kita bisa langsung membukanya di browser dengan mengetikkan perintah `heroku open` di terminal. 
Sekian tutorial deployment dari saya, terima kasih!"

---

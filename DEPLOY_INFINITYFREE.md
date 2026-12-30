# Panduan Hosting di InfinityFree

Aplikasi ini bisa dijalankan di InfinityFree (PHP + MySQL), tetapi **gateway WhatsApp (folder `wa-gateway`, Node.js + Chrome/Puppeteer) tidak bisa dijalankan di InfinityFree**. Gateway harus tetap berjalan di komputer/VPS terpisah dan bisa diakses lewat HTTPS.

## 1. Yang perlu disiapkan

- Akun InfinityFree + domain (gratis maupun custom) + SSL/HTTPS diaktifkan.
- Database MySQL InfinityFree (menu **MySQL Databases**): catat host, nama DB, username, password.
- PHP di InfinityFree: pilih **8.2** (minimal 8.1). Ekstensi yang dibutuhkan: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`, `zip`, `xml`, `zlib`.
- Gateway WhatsApp berjalan di komputer/VPS lain dengan URL **HTTPS publik**. Contoh termudah dari komputer lokal:
  - `node server.js` di folder `wa-gateway`
  - buka tunnel: `cloudflared tunnel --url http://127.0.0.1:3000` (disarankan) atau ngrok
  - catat URL HTTPS yang muncul, mis. `https://xxxx.trycloudflare.com`
  - pastikan `API_KEY` di `wa-gateway/.env` kuat dan sama dengan yang akan diisi di menu Pengaturan aplikasi.

> Jangan upload folder `wa-gateway` ke InfinityFree (tidak berguna dan boros kuota). Cukup simpan di komputer/VPS.

## 2. Struktur upload yang aman

InfinityFree hanya bisa melayani file dari `htdocs`. Gunakan struktur berikut:

```
htdocs/
├── index.php              <- dari deploy/infinityfree/htdocs/index.php
├── .htaccess              <- salinan public/.htaccess
├── css/ images/ js/ ...   <- salinan isi folder public/
└── laravel/               <- seluruh project Laravel (app, bootstrap, config, database, resources, routes, storage, vendor, .env)
    ├── .htaccess          <- dari deploy/infinityfree/laravel/.htaccess (blokir akses web)
    ├── .env               <- konfigurasi hosting (jangan pakai .env lokal)
    └── ...
```

Langkah upload (FTP/File Manager):

1. Upload seluruh isi project ke `htdocs/laravel/` (kecuali folder `wa-gateway`, `tests`, dan file lokal seperti `start-queue.bat` tidak wajib; `vendor` wajib ikut).
2. Salin semua isi `public/` (`css`, `images`, `js`, `favicon.ico`, `robots.txt`, `.htaccess`) ke `htdocs/`.
3. Timpa `htdocs/index.php` dengan file `deploy/infinityfree/htdocs/index.php` (path sudah diarahkan ke `htdocs/laravel`).
4. Salin `deploy/infinityfree/laravel/.htaccess` ke `htdocs/laravel/.htaccess`.
5. Pastikan folder `htdocs/laravel/storage` dan `htdocs/laravel/bootstrap/cache` dapat ditulis (755; jika error permission, coba 775/777 lewat File Manager).
6. Hapus/cek: `https://domainanda/laravel/.env` harus **403/404**, bukan menampilkan isi file.

## 3. Konfigurasi `.env` di `htdocs/laravel/.env`

Salin `.env.example`, lalu isi:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_KEY=` hasil generate dari komputer lokal:
  `php artisan key:generate --show`
  (atau `php -r "echo 'base64:'.base64_encode(random_bytes(32)), PHP_EOL;"`)
- `APP_URL=https://domainanda` (tanpa garis miring di akhir)
- `DB_CONNECTION=mysql`, `DB_HOST=...`, `DB_DATABASE=...`, `DB_USERNAME=...`, `DB_PASSWORD=...` dari InfinityFree
- `QUEUE_CONNECTION=database`
- `QUEUE_CRON_TOKEN=` string acak minimal 16 karakter:
  `php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"`
- `LOG_LEVEL=warning`
- Setelah SSL aktif, tambahkan `SESSION_SECURE_COOKIE=true`

## 4. Isi database

Karena InfinityFree tidak menyediakan SSH/terminal:

1. Di komputer lokal, ekspor database dari Laragon/phpMyAdmin (**Export → SQL**).
2. Di InfinityFree, buka **phpMyAdmin** database Anda, pilih tab **Import**, unggah file SQL tadi.
3. Jika file SQL berisi `CREATE DATABASE`/`USE`, hapus baris itu atau pastikan database yang dipilih benar.
4. Login aplikasi memakai akun admin yang ada di database tersebut.

Jika ingin data kosong/fresh, impor struktur tabel dari hasil ekspor lokal (tanpa data) lalu buat user admin lewat menu Pengguna setelah login pertama (atau minta bantuan untuk skrip seed via web).

## 5. Web-cron antrean (WAJIB)

InfinityFree paket gratis tidak menjalankan queue worker (`php artisan queue:work`) secara permanen. Karena itu aplikasi punya endpoint:

```
GET https://domainanda/cron/queue?token=QUEUE_CRON_TOKEN
```

- Setiap panggilan memproses **satu job yang sudah jatuh tempo** lalu berhenti (aman untuk batas waktu hosting dan menjaga jeda antar pesan).
- Daftarkan URL tersebut di layanan cron eksternal (mis. cron-job.org) setiap **1 menit**.
- Jika InfinityFree/akun Anda menyediakan fitur Cron Jobs di panel, Anda juga bisa memakai perintah (sesuaikan path):
  `php /home/vol.../htdocs/laravel/artisan queue:work --once --tries=1 --timeout=120`
- Uji manual di browser: buka URL di atas, hasilnya JSON `{"ok":true,...}`. Jika `404`, token belum diisi di `.env` atau tidak sama (token minimal 16 karakter).
- Tanpa cron, campaign akan tersimpan dengan status Berjalan tetapi pesan tidak terkirim.

## 6. Pengaturan aplikasi setelah login

1. Buka **Pengaturan**:
   - **URL Gateway**: isi URL HTTPS publik gateway, mis. `https://xxxx.trycloudflare.com` (tanpa `/` di akhir).
   - **API Key**: samakan persis dengan `API_KEY` di `wa-gateway/.env`.
   - **Auto-start**: biarkan nonaktif (fitur ini hanya untuk Windows/Laragon).
   - Atur delay, batch, dan kuota harian sesuai kebutuhan.
2. Simpan, lalu uji lewat menu **Koneksi WhatsApp** (status harus `ready`) dan **Pesan Tes**.
3. Pastikan gateway tetap menyala selama pengiriman. Jika gateway mati saat job berjalan, penerima ditandai gagal dan bisa dikirim ulang dari halaman Detail.

## 7. Catatan penting

- Tunnel gratis (trycloudflare/ngrok) bisa berganti URL saat restart; perbarui URL Gateway di Pengaturan bila berubah.
- Halaman bantuan di dalam aplikasi masih memuat panduan lokal Windows/Laragon; untuk hosting ikuti dokumen ini.
- Jangan pernah membagikan `.env`, token cron, atau API key gateway.
- Jika terjadi error 500, sementara ubah `APP_DEBUG=true` untuk melihat pesan, lalu kembalikan ke `false` setelah selesai. Cek juga log di `htdocs/laravel/storage/logs/laravel.log`.

# Panduan Deployment & Operasional Produksi — SmartAkademik (MAN 4 Jombang)

Dokumen ini memandu tim IT Madrasah dan administrator server untuk men-deploy, memverifikasi, mencadangkan, dan memperbarui **SmartAkademik** di lingkungan produksi (VPS Nginx/PHP-FPM maupun cPanel / Shared Hosting).

---

## 1. Prasyarat Server & Ekstensi

| Komponen | Versi / Spesifikasi Minimum | Keterangan |
|---|---|---|
| **PHP** | `^8.3` (`8.3.x` / `8.4.x` / `8.5.x`) | Target platform di `composer.json`: PHP `8.3.6` |
| **Composer** | `>= 2.6` | Diperlukan saat instalasi/build dependensi PHP |
| **Node.js & NPM** | Node.js `>= 20.19` atau `>= 22.12` | Diperlukan Vite `^8.0.0` untuk `npm run build` |
| **Database** | MySQL `>= 8.0` / MariaDB `>= 10.6` (atau SQLite untuk uji lokal) | Disarankan MySQL/MariaDB untuk produksi |
| **Web Server** | Nginx + PHP-FPM atau Apache 2.4 (`mod_rewrite`) | Wajib mengarahkan Document Root ke folder `public/` |

### Ekstensi PHP Wajib (sesuai `composer.lock`)
Pastikan ekstensi PHP berikut aktif (`php -m`):
- Inti Laravel & Keamanan: `ctype`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `phar`, `session`, `tokenizer`
- Database Driver: `pdo` beserta `pdo_mysql` (produksi MySQL/MariaDB) atau `pdo_sqlite` (SQLite)
- Ekspor & Import Excel (`maatwebsite/excel` / PhpSpreadsheet): `dom`, `gd`, `iconv`, `json`, `libxml`, `simplexml`, `xml`, `xmlreader`, `xmlwriter`, `zip`, `zlib`

---

## 2. Konfigurasi Web Root & Izin Berkas

**PENTING:** Document root HTTP web server **wajib menunjuk langsung ke subdirektori `public/`**, bukan root repositori, agar berkas `.env`, `storage/`, `vendor/`, dan `database/` tidak dapat diakses dari browser.

### Opsi A — VPS (Nginx + PHP-FPM)
Contoh blok server Nginx minimal:
```nginx
server {
    listen 443 ssl http2;
    server_name akademik.man4jombang.sch.id;
    root /var/www/smartakademik/public;
    index index.php;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Atur kepemilikan & izin direktori di VPS:
```bash
chown -R www-data:www-data /var/www/smartakademik
find /var/www/smartakademik -type d -exec chmod 755 {} \;
find /var/www/smartakademik -type f -exec chmod 644 {} \;
chmod -R ug+rwx /var/www/smartakademik/storage /var/www/smartakademik/bootstrap/cache
```

### Opsi B — Shared Hosting / cPanel
1. Letakkan kode aplikasi di direktori di luar `public_html`, misalnya `/home/<user>/smartakademik`.
2. Pada cPanel **Domains / Subdomains**, arahkan **Document Root** domain/subdomain (misal `akademik.man4jombang.sch.id`) ke `/home/<user>/smartakademik/public`.
3. Pastikan modul Apache `mod_rewrite` aktif; aturan rewrite Laravel sudah tersedia di `public/.htaccess`.
4. Jika server shared tidak memiliki Node.js untuk menjalankan `npm run build`, jalankan `npm ci && npm run build` di lingkungan CI atau mesin build tepercaya lalu unggah direktori `public/build/` ke server.

---

## 3. Variabel Lingkungan Produksi (`.env`)

Salin `.env.example` ke `.env`, lalu sesuaikan nilai berikut untuk produksi (lihat juga bagian `# PRODUCTION OVERRIDES` di `.env.example`):

```ini
APP_NAME=SmartAkademik
APP_ENV=production
APP_KEY=                # diisi oleh php artisan key:generate
APP_DEBUG=false
APP_URL=https://akademik.man4jombang.sch.id

APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartakademik_prod
DB_USERNAME=smartakademik_user
DB_PASSWORD=GANTI_DENGAN_PASSWORD_KUAT

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
SESSION_ENCRYPT=true

CACHE_STORE=database
QUEUE_CONNECTION=sync

FEATURE_PUBLIC_MARKETING=false
```

> **Catatan `FEATURE_PUBLIC_MARKETING`:** Di produksi bernilai `false` secara default agar beranda `/` langsung mengarah ke `/portal`. Jika diaktifkan (`true`), halaman publik (`/`, `/tentang`, `/fitur`, `/prestasi`, `/kalender`, `/bantuan`, `/kontak`) membaca data nyata dari `event_ujian`, `prestasi_siswa`, `pengaturan_akademik`, dan menyimpan aduan ke `support_tickets` dengan pembatasan laju (*rate limit*) `5` tiket per `10` menit per IP.

---

## 4. Prosedur Instalasi Pertama (First Deploy)

Jalankan perintah berikut secara berurutan dari root proyek (`/var/www/smartakademik`):

```bash
# 1. Pasang dependensi PHP produksi (tanpa dev packages)
composer install --no-dev --optimize-autoloader

# 2. Bangun aset CSS/JS Vite
npm ci
npm run build

# 3. Siapkan environment & kunci aplikasi
cp .env.example .env
# (Edit .env sesuai bagian 3 di atas sebelum melanjutkan)
php artisan key:generate --force

# 4. Jalankan migrasi struktur tabel database (termasuk audit_logs, support_tickets, prestasi_siswa)
php artisan migrate --force

# 5. Seed role RBAC produksi SAJA (admin_tu, waka_kurikulum, guru, siswa)
# PERINGATAN: JANGAN jalankan DemoSeeder di produksi!
php artisan db:seed --class=RoleSeeder --force

# 6. Buat akun Administrator TU pertama secara interaktif (password >= 8 karakter huruf + angka)
php artisan app:create-admin admin@man4jombang.sch.id --name="Admin TU MAN 4 Jombang"

# 7. Jalankan verifikasi pra-produksi (wajib exit code 0 sebelum melayani trafik)
php artisan app:preflight

# 8. Buat symlink storage publik & aktifkan cache produksi
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### Catatan Gerbang Keamanan `app:preflight`
Perintah `php artisan app:preflight` otomatis menolak status siap tayang (exit code `1`) jika:
- `APP_DEBUG=true` saat `APP_ENV=production`
- `APP_KEY` kosong
- `APP_TIMEZONE` bukan `Asia/Jakarta`
- `storage/` atau `bootstrap/cache/` tidak writable
- `SESSION_SECURE_COOKIE` bukan `true` saat `APP_ENV=production`
- Koneksi database gagal
- Masih terdapat akun pengujian berdomain `@smartakademik.test` di tabel `users`.

---

## 5. Prosedur Pembaruan Rilis & Rollback

### Pembaruan (Release Update)
```bash
# 1. Aktifkan halaman pemeliharaan (HTTP 503 ramah berbahasa Indonesia)
php artisan down --retry=60

# 2. Cadangkan database terlebih dahulu sebelum migrasi
mysqldump --single-transaction --routines --triggers -u "$DB_USERNAME" -p "$DB_DATABASE" | gzip > /var/backups/smartakademik_pre_update_$(date +%F_%H%M).sql.gz

# 3. Tarik pembaruan kode & perbarui dependensi + aset
git pull --ff-only origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build

# 4. Bersihkan cache lama, migrasikan DB, lalu bangun ulang cache produksi
php artisan optimize:clear
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 5. Verifikasi kesiapan & akhiri maintenance
php artisan app:preflight
php artisan up
```

### Rollback Aman
Jika rilis baru mengalami kendala setelah deploy:
```bash
php artisan down --retry=60
git checkout <commit-atau-tag-stabil-sebelumnya>
composer install --no-dev --optimize-autoloader

# Jika rilis yang gagal menyertakan perubahan skema DB, pulihkan backup sebelum update:
# gunzip -c /var/backups/smartakademik_pre_update_YYYY-MM-DD_HHMM.sql.gz | mysql -u "$DB_USERNAME" -p "$DB_DATABASE"

php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan app:preflight
php artisan up
```

---

## 6. Backup Database, Cron Scheduler & Pemantauan Log

### Backup Otomatis Harian (Cron)
Simpan skrip atau baris cron berikut (misal pukul 01:30 WIB setiap hari, retensi 14 hari):
```cron
30 1 * * * mysqldump --single-transaction --routines --triggers --defaults-extra-file=/root/.my.cnf smartakademik_prod | gzip > /var/backups/smartakademik_$(date +\%F).sql.gz && find /var/backups -name "smartakademik_*.sql.gz" -mtime +14 -delete
```

### Laravel Task Scheduler (Cron)
```cron
* * * * * cd /var/www/smartakademik && php artisan schedule:run >> /dev/null 2>&1
```

### Lokasi Log & Jejak Audit
- **Log Aplikasi Laravel:** `storage/logs/laravel.log`
- **Log Web Server:** `/var/log/nginx/error.log` (VPS) atau menu *Errors / Metrics* di cPanel
- **Jejak Audit Aksi Sensitif:** Tersimpan di tabel database `audit_logs` (`App\Models\AuditLog`), mencatat pembuatan/penghapusan akun admin & RBAC, perubahan pengaturan akademik, impor Excel, mutasi buat/edit/hapus jadwal & event ujian, serta `resetAll` presensi.

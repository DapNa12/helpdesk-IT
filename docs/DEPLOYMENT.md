# Deployment — KB IT RS Melati

Dokumen ini menjelaskan langkah rilis aplikasi ke server produksi.

## Prasyarat

- PHP 8.2+ dengan ekstensi standar Laravel (`mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`).
- Composer 2, Node.js 20+, MySQL 8.
- Web server (Nginx/Apache) dengan document root ke folder `public/`.
- HTTPS aktif (wajib untuk cookie aman).

## 1. Ambil kode & dependency

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

## 2. Konfigurasi environment

```bash
cp .env.production.example .env
php artisan key:generate
```

Sesuaikan minimal nilai berikut di `.env`:

- `APP_URL` → domain produksi (HTTPS).
- `APP_DEBUG=false`, `APP_ENV=production`.
- `DB_*` → kredensial database produksi.
- `SESSION_SECURE_COOKIE=true` (hanya jika HTTPS).
- `MAIL_*` → SMTP jika notifikasi email akan dipakai.
- `APP_KEY` wajib baru untuk produksi.

## 3. Database & storage

> Back up database terlebih dahulu: `mysqldump -u USER -p DATABASE > backup.sql`

```bash
php artisan migrate --force
php artisan storage:link
```

Jangan pernah menjalankan `migrate:fresh` atau `db:seed` di produksi.

## 4. Permission

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## 5. Optimasi

```bash
php artisan optimize
```

Setelah mengubah `.env` atau konfigurasi, jalankan `php artisan optimize:clear` lalu `php artisan optimize` kembali.

## 6. Verifikasi

- `GET /` → 200
- `GET /sitemap.xml` → 200 (`application/xml`)
- `GET /dashboard` tanpa login → redirect `/login`
- Header keamanan muncul: `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`.
- Coba login salah 7 kali → respons `429 Too Many Requests`.
- Pastikan `public/robots.txt` memakai URL sitemap domain produksi (ganti `http://localhost/sitemap.xml`).

## 7. Update rilis berikutnya

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize
```

## Catatan keamanan

- Jangan commit `.env`.
- Konten artikel disanitasi otomatis saat disimpan; jangan mematikan `ArticleHtmlSanitizer`.
- Login dibatasi 6 percobaan/menit per kombinasi identitas + IP.
- Password baru minimal 8 karakter.

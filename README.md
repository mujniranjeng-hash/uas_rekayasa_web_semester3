# KlinikQ – Sistem Reservasi Poliklinik

## Deskripsi
Aplikasi web berbasis Laravel untuk manajemen reservasi poliklinik dengan dua role: **Admin** dan **Pasien**.

## Fitur
- Autentikasi multi-role (Admin, Pasien)
- CRUD Poli, Dokter, Jadwal, Reservasi
- Upload surat rujukan (PDF/JPG, maks 2MB, disk privat)
- Aturan bisnis: kuota harian, anti-duplikasi slot, status reservasi
- REST API dengan Laravel Sanctum
- Dashboard terintegrasi API
- Buat surat rujukan (cetak/simpan PDF via browser) untuk diunggah ke reservasi
- Automated test (PHPUnit)

## Instalasi
```bash
composer install
cp .env.example .env
php artisan key:generate
# Konfigurasi database di .env
php artisan migrate --seed
php artisan db:seed --class=JadwalSeeder
npm install && npm run build
php artisan serve
```

## Akun Uji

| Role   | Email                 | Password |
|--------|-----------------------|----------|
| Admin  | admin@klinikq.test    | password |
| Pasien | pasien@klinikq.test   | password |

## Koleksi Postman
File koleksi tersedia di:
```
docs/KlinikQ.postman_collection.json
```
Berisi 9 request (Login + 8 request wajib: daftar, detail, tambah, ubah status, hapus, cek slot, kuota penuh 422, tanpa token 401).

## Automated Test
Jalankan:
```bash
php artisan test
```
Hasil: 6 test lulus (Unit ExampleTest + 5 Feature ReservasiTest).

## Debugging Log
1. **N+1 Query** – Diperbaiki dengan eager loading `with(['pasien', 'dokter', 'jadwalDokter'])` pada controller reservasi.
2. **Validasi file** – Ditambahkan rule `max:2048` dan `mimes:pdf,jpg,jpeg` untuk `surat_rujukan`.
3. **Foreign key constraint** – Diperbaiki dengan `cascadeOnDelete()` pada foreign key `jadwal_dokter_id`.

## Deployment
Aplikasi di-deploy ke [URL hosting].

### Langkah Deployment (Contoh: Railway/Render)
1. Push ke GitHub.
2. Buat database MySQL di hosting (Railway/PlanetScale).
3. Set environment variables (`APP_KEY`, `DB_*`, `APP_ENV=production`, `APP_DEBUG=false`).
4. Jalankan `php artisan migrate --force`.
5. Set document root ke `public/`.

## Ringkasan Perintah Penting
```bash
# Setup
composer install
php artisan migrate --seed
php artisan db:seed --class=JadwalSeeder

# Jalankan
php artisan serve
php artisan test
npm run build
```
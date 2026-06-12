# Andi Pratama Kurniawan - 411232015
# Dashboard Analisis Penjualan Ritel

Aplikasi tugas visualisasi data berbasis Laravel 13. Dashboard membaca data
simulasi penjualan Januari-Desember 2025, menghitung KPI secara otomatis,
menampilkan segmentasi, mendeteksi anomali, dan menyusun insight dengan format:

`Temuan -> Penyebab -> Dampak -> Rekomendasi`

## Menjalankan aplikasi

```powershell
composer install
npm.cmd install
Copy-Item .env.example .env
php artisan key:generate
npm.cmd run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Struktur utama

- `config/dashboard.php`: sumber data simulasi.
- `app/Services/DashboardAnalyticsService.php`: perhitungan KPI dan insight.
- `app/Http/Controllers/DashboardController.php`: halaman dan ekspor CSV.
- `resources/views/dashboard/index.blade.php`: tampilan dashboard.
- `resources/css/app.css`: desain responsif.
- `resources/js/app.js`: grafik pendapatan.
- `tests/Feature/DashboardTest.php`: pengujian dashboard dan ekspor.

## Verifikasi

```powershell
php artisan test
npm.cmd run build
```

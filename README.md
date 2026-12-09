# PilahSampah

Platform digital edukasi dan panduan pemilahan sampah berbasis Laravel untuk membantu masyarakat mengenali jenis sampah, memahami cara memilah dan mengolahnya, serta menemukan lokasi penyaluran sampah.

## Teknologi Utama
- **Backend:** Laravel (PHP 8.3)
- **Database:** MySQL 8 (dan kompatibel SQLite untuk pengujian cepat)
- **Frontend:** Laravel Blade, Tailwind CSS v4 (Vite), Vanilla JavaScript
- **Peta Lokasi:** Leaflet.js + OpenStreetMap
- **Integrasi Scan Opsional:** FastAPI + Ultralytics YOLO (`yolo_service/`)

## Instalasi Lokal (Windows / Laragon)

1. Pastikan PHP 8.3, Composer, Node.js, dan MySQL 8 tersedia di Laragon.
   Jika belum ada di PATH global PowerShell, jalankan pada awal sesi:
   ```powershell
   $env:Path = "C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64;C:\laragon\bin\nodejs\node-v22;" + $env:Path
   ```

2. Salin `.env.example` ke `.env`, lalu sesuaikan konfigurasi database MySQL 8 (buat database `pilahsampah` di MySQL/HeidiSQL Laragon):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pilahsampah
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Pasang dependensi dan jalankan migrasi + seeder + storage link + build frontend:
   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm.cmd install
   npm.cmd run build
   ```

4. Jalankan server lokal Laravel:
   ```powershell
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` (atau virtual host Laragon seperti `http://pilahsampah.test`).

## Fitur & Rute Utama
- `/` — Beranda (Hero, pencarian cepat, kategori utama, panduan pilihan, lokasi penyaluran, manfaat memilah sampah)
- `/kategori` & `/kategori/{slug}` — 4 Kategori utama (Organik, Anorganik, B3, Residu), filter daur ulang, legenda kode warna bak KLHK
- `/sampah/{slug}` — Detail sampah (deskripsi, karakteristik, status daur ulang, bak tujuan, persiapan, pengolahan, rekomendasi lokasi)
- `/pencarian` — Pencarian jenis sampah tanpa login beserta saran kata kunci
- `/panduan` & `/panduan/{slug}` — Panduan pemilahan praktis (alat/bahan, langkah-langkah, tips keselamatan)
- `/scan` — Scan sampah via kamera (`getUserMedia`) atau unggah foto + **Mode Simulasi Demo** yang transparan bila layanan AI belum aktif
- `/lokasi` & `/lokasi/{slug}` — Direktori & peta interaktif Leaflet.js (OpenStreetMap) dengan pencarian wilayah manual dan penanda `DATA DEMO`
- `/tentang-kami` — Latar belakang, tujuan, transparansi implementasi, dan sumber edukasi
- `/kuis/{phase}` & `/metrik` — Kuis evaluasi sebelum/sesudah dan ringkasan metrik penggunaan anonim

## Layanan YOLO Opsional (`yolo_service`)
Jika ingin mengaktifkan deteksi gambar YOLO lokal:
```powershell
cd yolo_service
python -m venv venv
.\venv\Scripts\Activate.ps1
pip install -r requirements.txt
# Jika memiliki model hasil training di yolo_service\models\best.pt:
uvicorn app:app --host 127.0.0.1 --port 8001
# Atau mode fallback demonstrasi COCO:
$env:USE_COCO_FALLBACK="1"; uvicorn app:app --host 127.0.0.1 --port 8001
```
Jika layanan YOLO tidak dijalankan, halaman `/scan` tetap aman digunakan melalui status offline yang transparan, Mode Simulasi Demo, dan tautan pencarian manual.

## Menjalankan Pengujian
```powershell
$env:Path = "C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64;" + $env:Path
php artisan test --compact
```

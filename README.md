# QA Bug Tracker (Laravel 13 + Blade + Tailwind CSS + MySQL)

Aplikasi **Sistem Manajemen Laporan Bug (QA Bug Tracker)** untuk proyek sidang PKL QA & Implementator dengan desain **Clean White Utility** sesuai `DESIGN.md`.

## Tech Stack
- **Backend & Frontend:** Laravel 13 (PHP 8.3+), Blade Templating, Tailwind CSS v4, MySQL
- **Autentikasi & RBAC:** Session Auth bawaan + Custom `RoleMiddleware` (`admin` & `staff`)
- **Ekspor Laporan:** `barryvdh/laravel-dompdf` (`^3.1`) dan `maatwebsite/excel` (`^4.0`)

## Cara Menjalankan di Lokal (Laragon / XAMPP / Herd)

1. Pastikan **PHP 8.3+**, **Composer**, **MySQL**, dan **Node.js** terpasang.
2. Instal dependensi PHP & frontend:
   ```bash
   composer install
   npm install
   ```
3. Salin `.env.example` menjadi `.env`, buat database MySQL `qa_bug_tracker`, lalu generate key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Jalankan migrasi, seeder, dan storage link untuk upload screenshot:
   ```bash
   php artisan storage:link
   php artisan migrate:fresh --seed
   ```
5. Jalankan server pengembangan:
   ```bash
   npm run dev
   php artisan serve
   ```

## Akun Demo Siap Sidang (Database Seeder)
- **Admin (Lead QA / PM):** `admin@qa.test` / `password`
- **Staff (QA Tester / Implementator):** `tester@qa.test` / `password`

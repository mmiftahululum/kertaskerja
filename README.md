# Lembar Kerja

Aplikasi manajemen tugas (*task management*), hierarki sub-tugas, timesheet, to-do list, master data karyawan/aplikasi, dan log aktivitas berbasis **Laravel 10 + Inertia.js + Vue 3 (SPA)**.

---

## Tech Stack

- **Backend:** PHP `^8.1`, Laravel `^10.10`, Laravel Breeze, Laravel Sanctum, Spatie Activitylog
- **Frontend SPA:** Inertia.js (`@inertiajs/vue3`), Vue 3, Vite 5, Tailwind CSS 3, Ziggy, Quill, SortableJS

---

## Prasyarat

Pastikan perangkat sudah terpasang:
- **PHP >= 8.1** (ekstensi standar Laravel: `pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`)
- **Composer**
- **Node.js** (disarankan v20+ / v22) & **npm**
- **Database** (MySQL / MariaDB atau PostgreSQL)

---

## Instalasi & Setup Awal

1. **Masuk ke direktori proyek dan install dependency backend:**
   ```bash
   composer install
   ```

2. **Install dependency frontend:**
   ```bash
   npm install
   ```

3. **Konfigurasi file `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database pada `.env` (contoh untuk MySQL atau PostgreSQL):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lembarkerja
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan migrasi database:**
   ```bash
   php artisan migrate
   ```

5. **Buat symlink storage (untuk file lampiran tugas):**
   ```bash
   php artisan storage:link
   ```

---

## Cara Menjalankan Aplikasi

### 1. Mode Development (Hot Reload / Vite HMR)
Jalankan **2 terminal** secara bersamaan:

- **Terminal 1 (Backend Laravel):**
  ```bash
  php artisan serve
  ```
- **Terminal 2 (Frontend Vite):**
  ```bash
  npm run dev
  ```
Lalu buka `http://127.0.0.1:8000` di browser.

> Jika menggunakan **Laragon** (virtual host seperti `http://private_lembarkerja.test`), Anda cukup menjalankan `npm run dev` di terminal tanpa `php artisan serve`, pastikan versi PHP aktif di Laragon adalah **PHP 8.1+**.

### 2. Mode Build / Tanpa `npm run dev`
Jika tidak menjalankan `npm run dev`, compile aset frontend terlebih dahulu:
```bash
npm run build
php artisan serve
```

---

## Catatan Lingkungan Windows / Laragon (Jika Default `php` Masih 7.4)

Jika command `php -v` di terminal masih menunjuk ke PHP 7.4, jalankan `artisan` dan `composer.phar` secara eksplisit menggunakan binary PHP 8.1+:

```powershell
# Menjalankan server Laravel
C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe artisan serve

# Menjalankan migrasi
C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe artisan migrate

# Menjalankan Composer dengan PHP 8.1
C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe C:\laragon\bin\composer\composer.phar install
```

---

## Menjalankan Pengujian (Testing)

```bash
php artisan test
```
Atau dengan PHP 8.1 secara eksplisit di Windows/Laragon:
```powershell
C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe artisan test
```

---

## Daftar URL Utama

| Halaman | URL | Akses |
|---|---|---|
| Halaman Utama | `/` | Publik |
| Daftar Tugas Publik | `/pub/tasks` | Publik |
| Login | `/login` | Guest |
| Dashboard | `/dashboard` | Login |
| Daftar Tugas (SPA + Drag & Drop) | `/tasks` | Login |
| To-Do List | `/todo-list` | Login |
| Timesheet Saya / Karyawan | `/my-timesheet`, `/timesheets` | Login |
| Karyawan | `/karyawans` | Login |
| Manajemen Aplikasi & Status | `/aplikasi`, `/head-statuses` | Login |
| Activity Log | `/activity-logs` | Login |

---

## Dokumentasi Migrasi SPA

Progres dan checklist migrasi SPA terdokumentasi di [`task.md`](task.md).

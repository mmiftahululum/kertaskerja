# Migration Plan: `private_lembarkerja` ke Single Page Application (SPA)

> **Tujuan Dokumen:** Checklist migrasi bertahap dari Laravel Blade SSR (`private_lembarkerja`) menjadi SPA yang **resumable** (bisa dilanjutkan kapan saja oleh AI agent atau developer baru jika token/sesi habis).

---

## Panduan Resume (Wajib Dibaca Saat Melanjutkan Sesi Baru)

Jika token/konteks habis dan sesi baru dimulai:
1. Baca bagian **Status Sesi & Handover** di bawah ini terlebih dahulu.
2. Cari item pertama yang masih berstatus `[/]` (in progress) atau `[ ]` (belum dikerjakan).
3. **Setiap kali menyelesaikan 1 sub-task:**
   - Ubah `[ ]` menjadi `[x]` langsung di file `task.md` ini.
   - Update bagian **Status Sesi & Handover** (task aktif, file terakhir disentuh, catatan error/temuan, dan langkah berikutnya).
4. Jangan mengerjakan beberapa fase sekaligus sebelum memverifikasi checklist verifikasi fase berjalan.

### Status Sesi & Handover
- **Arsitektur Terpilih:** `Opsi A — Inertia.js + Vue 3 (@inertiajs/vue3)` (Laravel 10 + Vite 5 + Tailwind CSS 3)
- **Branch Git:** `feat/spa-migration`
- **PHP/Composer Catatan Lingkungan:** Default `php` di PATH adalah `7.4.33`; gunakan `C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe` untuk menjalankan `artisan` dan `C:\laragon\bin\composer\composer.phar`. Baseline test awal (`php artisan test`): **25 passed (61 assertions)**.
- **Phase Aktif:** `Phase 7 - Cleanup & Verifikasi Manual Browser`
- **Task Terakhir Selesai:** `Phase 5 & Phase 6 (Tasks Index/Create/Edit/View + Public Tasks + SpaRoutesTest 27/27 PASS)`
- **Task Sedang Berjalan:** `7.1 Cleanup Legacy & 7.3 Uji Manual Browser`
- **Catatan / Blocker:**
  - `app/Http/Middleware/VerifyCsrfToken.php` saat ini masih mengecualikan `'tasks'` dan `'tasks/*'`; pertahankan sementara atau hapus di Phase 7.1 setelah verifikasi manual.
  - File `.blade.php` lama dan entry `resources/js/app.js` masih dipertahankan sebagai fallback/referensi hingga uji manual di browser selesai.
  - Seluruh route aplikasi yang aktif (`82` routes) sudah diverifikasi lewat `php artisan route:list --except-vendor`, `npm run build` sukses (dengan code-splitting per halaman + `RichTextEditor` + `TaskBoard`), dan `php artisan test` lulus **27/27 tests (261 assertions)**.
- **Next Action:** Uji manual seluruh fitur di browser (terutama Drag & Drop SortableJS, Quill RichTextEditor, upload/download file, filter & bookmark), lalu bersihkan `.blade.php` lama di Phase 7.1 jika sudah aman.

---

## Ringkasan Codebase Saat Ini (Hasil Observasi)

- **Backend:** Laravel 10 (`laravel/framework: ^10.10`), PHP `^8.1`, `laravel/breeze: ^1.29`, `laravel/sanctum: ^3.3`, `spatie/laravel-activitylog: ^4.10`.
- **Frontend Saat Ini:** Vite 5, Tailwind CSS 3, Alpine.js `^3.4.2`, Axios `^1.6.4`, jQuery 3.7.1 (CDN), Quill 2.0.3 + `quill-resize-module`, SortableJS, Select2, Tom-Select.
- **Controller & Modul Utama (`app/Http/Controllers/`):**
  - Auth & Profile: `Auth\*`, `ProfileController`
  - Dashboard: `routes/web.php` (`/dashboard`)
  - Tasks (Core): `TaskController`, `TaskCommentController`, `TaskFilterBookmarkController`
  - Public Tasks (Tanpa Login): `TaskPublicController` (`/pub/tasks`, `/pub/tasks/view/{task}`)
  - Todo List: `UserTodoController`
  - Timesheets: `TimesheetController`
  - Master Data: `KaryawanController`, `MasterAppController`, `HeadStatusController`, `ChildStatusController`
  - Activity Log: `ActivityLogController`
- **Shared Data Layout:** `app/Providers/AppServiceProvider.php` menyuntikkan `$bookmarks` ke `layouts.navigation` via `View::composer`.

---

## Phase 0: Keputusan Arsitektur & Persiapan Awal

- [x] **0.1 Penentuan Stack SPA**
  - Inertia.js + Vue 3
- [x] **0.2 Audit Endpoint & Response Controller**
  - Catat semua controller yang masih `return view(...)` vs sudah `return response()->json(...)` (seperti `TaskController::getStatusTimeline`, `getChildrenAjax`, `searchTasks`, `getBreadcrumbsApi`, `/tasks/{task}/comments`, `/api-child-statuses/{headStatusId}`).
  - Pastikan semua fitur public (`/pub/tasks`, `/pub/tasks/view/{task}`) masuk cakupan SPA atau dipisahkan shell-nya.
- [x] **0.3 Backup / Branching Git**
  - Buat branch baru (`feat/spa-migration`) dan pastikan kondisi awal clean serta aplikasi berjalan normal (`php artisan test`: 25 passed).

---

## Phase 1: Setup Fondasi SPA & Build Pipeline

- [x] **1.1 Install Dependencies Frontend & Backend**
  - Install `inertiajs/inertia-laravel` (`^2.0`) dan `tightenco/ziggy` (`^2.7`) via Composer.
  - Install `@inertiajs/vue3`, `vue`, `@vitejs/plugin-vue` via `npm install`.
  - Buat middleware `App\Http\Middleware\HandleInertiaRequests` dan daftarkan di `app/Http/Kernel.php` (`web` group).
- [x] **1.2 Konfigurasi Vite (`vite.config.js`) & Entry Point (`resources/js/inertia.js`)**
  - Update `vite.config.js` dengan `@vitejs/plugin-vue` dan entry `resources/js/inertia.js`.
  - Buat root template `resources/views/app.blade.php` dengan `@routes`, `@vite(...)`, `@inertiaHead`, `@inertia`.
- [x] **1.3 Setup App Shell, Shared State & CSRF**
  - Shared navigation data (`auth.user`, `bookmarks`, `flash`) disalurkan via `HandleInertiaRequests::share()`.
  - Axios CSRF cookie handling aktif lewat `resources/js/bootstrap.js`.
- [x] **1.4 Layout Utama & Navigasi SPA**
  - Dibuat `AppLayout.vue`, `GuestLayout.vue`, `PublicLayout.vue`, serta komponen navigasi & UI dasar (`ApplicationLogo.vue`, `Dropdown.vue`, `DropdownLink.vue`, `NavLink.vue`, `ResponsiveNavLink.vue`, `FlashBanner.vue`).

---

## Phase 2: Migrasi Auth, Profile & Dashboard

- [x] **2.1 Auth Flows (`routes/auth.php`, `app/Http/Controllers/Auth/*`)**
  - Migrasi `Login.vue`, `Register.vue`, `ForgotPassword.vue`, `ResetPassword.vue`, `ConfirmPassword.vue`, `VerifyEmail.vue` beserta controller terkait.
- [x] **2.2 Profile (`ProfileController`)**
  - Migrasi `Profile/Edit.vue` + 3 partial (`UpdateProfileInformationForm.vue`, `UpdatePasswordForm.vue`, `DeleteUserForm.vue`) dengan `errorBag` support.
- [x] **2.3 Dashboard & Welcome (`Welcome.vue`, `Dashboard.vue`)**
  - Migrasi route `/` dan `/dashboard` ke `Inertia::render(...)`.
  - **Verifikasi Phase 1 & 2:** `npm run build` sukses & `php artisan test` lulus 25/25 test.

---

## Phase 3: Migrasi Modul Ringan & Master Data (Quick Wins)

> Modul-modul ini lebih sederhana dibanding `tasks`, cocok untuk memantapkan pola komponen tabel, form, modal, pagination, dan toast notification sebelum menyentuh `tasks`.

- [x] **3.1 Siapkan Komponen UI Reusable**
  - Dibuat `Modal.vue`, `ConfirmModal.vue`, `Pagination.vue`, `CopyButton.vue`, `FlashBanner.vue`, `InputError.vue`, `InputLabel.vue`, `TextInput.vue`, `Checkbox.vue`, dan tombol dasar (`PrimaryButton`, `SecondaryButton`, `DangerButton`). *(Catatan: `SearchableSelect` & `RichTextEditor` dibuat di awal Phase 5 saat migrasi Tasks).*
- [x] **3.2 Modul Master Aplikasi (`MasterAppController`)**
  - Migrasi `Pages/MasterApps/Index.vue` & `Form.vue` (create/edit) + update `MasterAppController`.
- [x] **3.3 Modul Head Status & Child Status (`HeadStatusController`, `ChildStatusController`)**
  - Migrasi `Pages/HeadStatus/{Index,Create,Edit}.vue` dan `Pages/ChildStatus/{Index,Create,Edit}.vue` + controller terkait.
- [x] **3.4 Modul Karyawan (`KaryawanController`)**
  - Migrasi `Pages/Karyawans/{Index,Create,Edit,Show}.vue`, tambah pencarian `q`, perbaiki `show($id)`.
- [x] **3.5 Modul Activity Logs (`ActivityLogController`)**
  - Migrasi `Pages/Logs/Index.vue` (`/activity-logs`).
- [x] **Verifikasi Phase 3:** Seluruh CRUD Master Data dan Activity Logs terkompilasi di Vite build.

---

## Phase 4: Migrasi Modul Timesheets & ToDo List

- [x] **4.1 Modul ToDo List (`UserTodoController`)**
  - Migrasi `Pages/Todos/Index.vue` (`/todo-list`) dan aksi complete (`/todo-list/{todo}/complete`).
- [x] **4.2 Modul Timesheets (`TimesheetController`)**
  - Migrasi `Pages/Timesheets/{Index,Mine,Create}.vue` termasuk kalkulasi durasi real-time & prefill `task_id`.
- [x] **Verifikasi Phase 4:** Build Vite sukses & seluruh modul Timesheets + ToDo List terhubung ke Inertia.

---

## Phase 5: Migrasi Modul Inti — Tasks (Dipecah Bertahap)

> **Perhatian:** `resources/views/tasks/index.blade.php` (2074 baris) + `task-row.blade.php` + `create`/`edit`/`view` adalah jantung aplikasi. Jangan dimigrasi sekaligus dalam 1 langkah; kerjakan per sub-modul di bawah ini.

- [x] **5.1 Standarisasi Data & API Kontrak Task**
  - Eager loading `links`, safe `TaskFile` attributes (`file_type`, `formatted_size` di `app/Models/TaskFile.php`), dan konsolidasi props `filters` di `TaskController`.
- [x] **5.2 Task List Tree & Column Manager (`tasks/index`)**
  - Dibuat `TaskBoard.vue` + `Pages/Tasks/Index.vue` dengan tree flattening rekursif, expand/collapse anak tugas, dan `columnManager` yang tersimpan di `localStorage` (`task_columns_visibility`).
- [x] **5.3 Filter Multi-Kriteria, Pencarian & Filter Bookmarks (`TaskFilterBookmarkController`)**
  - Dibuat `SearchableSelect.vue` (pengganti Select2 & Tom-Select tanpa jQuery/CDN), filter bar lengkap (`search_ids[]`, `filter_close`, `filter_mytask`, `filter_assigned_to`, `q`, `operator`, `status_ids[]`), serta `SaveBookmarkModal.vue` + daftar/hapus bookmark.
- [x] **5.4 Drag & Drop Reorder dan Reparent (`SortableJS`)**
  - Integrasi `sortablejs` npm package di `TaskBoard.vue` (`reorder` & `reparent` dengan `router.reload({ preserveScroll: true })`).
- [x] **5.5 Modal Interaktif di Halaman Task Index**
  - Dibuat `CreateChildTaskModal.vue` (termasuk `RichTextEditor.vue` berbasis `quill`), update status inline (`tasks.updateStatus`), `AssignmentModal.vue`, `CommentModal.vue`, `StatusTimelineModal.vue`, dan right-click context menu.
- [x] **5.6 Halaman Create, Edit, dan View Task (`tasks/create`, `tasks/edit`, `tasks/view`)**
  - Migrasi `Pages/Tasks/Create.vue`, `Pages/Tasks/Edit.vue` (parent breadcrumbs preview, hapus file lampiran via XHR, upload multiple `files[]`), dan `Pages/Tasks/View.vue` + `TaskDetailView.vue`.
- [ ] **5.7 Fitur Pendukung Task: Export & Trash** *(Opsional — belum ada view `tasks/trash.blade.php` atau UI tombol export aktif di view lama; endpoint JSON `tasks.export-filtered` tetap tersedia)*
- [x] **Verifikasi Otomatis Phase 5:** Build Vite sukses & `SpaRoutesTest` memverifikasi render Inertia untuk `tasks.index`, `tasks.create`, `tasks.edit`, `tasks.view`.

---

## Phase 6: Migrasi Public Tasks (`/pub/tasks`)

- [x] **6.1 Public Task List (`TaskPublicController@index`, `Public/Tasks/Index.vue`)**
  - Migrasi `/pub/tasks` memakai `PublicLayout.vue` + `TaskBoard.vue` (`isPublic = true`, read-only tree, filter, expand/collapse, column manager).
- [x] **6.2 Public Task Detail (`TaskPublicController@show`, `Public/Tasks/View.vue`)**
  - Migrasi `/pub/tasks/view/{task}` memakai `PublicLayout.vue` + `TaskDetailView.vue` (breadcrumbs diarahkan ke `public.tasks.view`).
- [x] **Verifikasi Phase 6:** `SpaRoutesTest::test_public_pages_render_inertia_components` lulus tanpa login.

---

## Phase 7: Cleanup, Optimasi & Final Verification

- [ ] **7.1 Hapus Aset & Kode Legacy yang Tidak Terpakai**
  - *(Menunggu konfirmasi uji manual browser)* Hapus CDN jQuery/Select2/Tom-Select dan file `.blade.php` lama (`auth/*`, `tasks/*`, `public/*`, `masterdata/*`, `timesheets/*`, `todos/*`, `logs/*`, `profile/*`, `dashboard.blade.php`, `welcome.blade.php`, `layouts/app|guest|navigation|tiny.blade.php`), lalu satukan `inertia.js` ke `app.js` & hapus `alpinejs`.
  - Tinjau kembali `VerifyCsrfToken.php` (`'tasks'`, `'tasks/*'`).
- [x] **7.2 Optimasi Performa & Bundle**
  - Code-splitting per halaman + chunk terpisah `RichTextEditor` (`quill`) & `TaskBoard` (`sortablejs`) terkompilasi via `npm run build` (`15.65s`).
- [/] **7.3 End-to-End Smoke Test & Regression Check**
  - [x] `php artisan route:list --except-vendor` (82 routes bersih).
  - [x] `php artisan test` (**27 passed, 261 assertions** termasuk `SpaRoutesTest`).
  - [ ] Uji manual interaktif di browser (Drag & Drop reorder/reparent, Quill editor, upload/download/hapus file, bookmark, inline status, comment, timeline, timesheet, todo).

---

## Template Prompt Untuk Melanjutkan Sesi Baru

Salin prompt ini jika memulai chat baru setelah token habis:

```text
Lanjutkan migrasi SPA pada proyek ini berdasarkan file task.md.
Baca bagian "Status Sesi & Handover" terlebih dahulu, cek task yang sedang berjalan atau checklist [ ] berikutnya, lalu kerjakan secara bertahap dan selalu update checklist + Status Sesi & Handover di task.md setelah selesai setiap sub-task.
```

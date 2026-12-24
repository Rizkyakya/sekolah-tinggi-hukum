# Log Prompt - Project 9: Sekolah Tinggi Hukum
Nama: Rizkya Febrianti 
NIM: C030325042
No. Absen: 9

## 1. Prompt PRD
Alat: Antigravity
Prompt:
Kamu adalah system analyst. Buat docs/PRD.md dalam bahasa Indonesia untuk portal Sekolah Tinggi Hukum. Jangan tulis kode dulu.

Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL lokal, lalu PostgreSQL Supabase dan Vercel.

Halaman publik: hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, footer, layanan bantuan hukum (tabel legal_services), dan artikel hukum (daftar, pencarian, detail).

Admin: login dan CRUD untuk berita, pengumuman, program studi, fasilitas, legal_services, dan articles.

PRD harus memuat: tujuan, pengguna, fitur publik, fitur admin, tabel hak akses, struktur tabel beserta relasinya, daftar halaman, kebutuhan nonfungsional (rapi di 360 px dan 1366 px, kompatibel MySQL dan PostgreSQL), dan kriteria selesai yang bisa diuji.

## 2. Prompt AGENTS.md dan prompt desain
Alat: Antigravity
Prompt:
Baca docs/PRD.md. Buat dua berkas.
1. AGENTS.md: ringkasan proyek, stack, struktur folder, aturan kode, aturan keamanan (jangan commit .env, validasi input, CSRF), kerja bertahap, dan penjelasan setiap perubahan.
2. docs/prompt-desain.md: prompt untuk Google Stitch berisi gaya visual, palet, tipografi, daftar halaman, dan isi tiap halaman sesuai PRD.

## 3. Prompt desain Stitch dan revisi
Alat: Google Stitch
Prompt:
Revisi 1: Tonjolkan layanan bantuan hukum: tambahkan tombol di hero dan bagian alur konsultasi. Samakan warna dan tipografi semua halaman.
Revisi 2: Samakan gaya panel admin dengan portal publik, tambah status draft/published, konfirmasi hapus/simpan, dan indikator update.

## 4. Prompt MCP dan ekspor desain
Alat: Antigravity
Prompt: Tampilkan daftar proyek Stitch saya.
Ekspor semua halaman proyek portal Sekolah Tinggi Hukum dari Stitch ke folder design/ dan sebutkan file yang dibuat.

## 5. Prompt OpenCode
Alat: OpenCode
Prompt: npm install -g opencode-ai
opencode --version
Buat proyek HTML sederhana di folder latihan-html/ berisi index.html tentang profil singkat Sekolah Tinggi Hukum, responsif, tanpa framework. Jelaskan strukturnya.

## 6. Prompt frontend
Alat: Antigravity
Prompt: Baca AGENTS.md, docs/PRD.md, dan folder design/. Bangun portal sesuai desain dengan Laravel 13, Blade, Tailwind, dan Alpine.js.

Kerjakan bertahap dan berhenti di akhir tiap tahap untuk saya periksa:
1. Layout dan komponen Blade, lalu halaman publik.
2. Migration, model, dan seeder dengan data contoh.
3. Login admin dan CRUD sesuai PRD.
4. Uji tampilan 360 px dan 1366 px.

Di tiap tahap, jelaskan file yang diubah dan alur route, controller, model, view.

Lanjutkan pengerjaan proyek Laravel 13 di `C:\laragon\www\sekolah-tinggi-hukum` (repo Git yang sudah ada) untuk menyelesaikan bagian portal admin yang masih kosong (`404` pada `/admin/login`), sambil tetap mematuhi `AGENTS.md`, `docs/PRD.md`, `design/`, dan `app/Support/SamplePortalData.php`.

Tugasmu:
1. Periksa kondisi repo saat ini (`routes/web.php`, `bootstrap/app.php`, `app/Http/Controllers/`, `app/Http/Middleware/`, `resources/views/`, migrasi `users` dengan kolom `role`, dan `AdminUserSeeder`).
2. Daftarkan rute autentikasi dan CRUD admin (minimal `/admin/login` GET & POST, logout, dashboard admin, serta CRUD untuk `legal_services` dan `articles` dengan status draft/published dan `is_active` sesuai skema MySQL yang sudah ada: `users`, `news`, `announcements`, `study_programs`, `facilities`, `legal_services`, `articles`).
3. Buat atau lengkapi controller, middleware/cek `role` admin, dan view Blade yang konsisten dengan estetika portal yang sudah ada tanpa merusak rute publik yang sudah berjalan.
4. Pastikan `AdminUserSeeder` idempotent (`updateOrCreate` / `firstOrCreate`) agar akun admin siap dipakai login.
5. Jalankan verifikasi: `php artisan route:clear`, `php artisan route:list` (pastikan `/admin/login` muncul), dan cek sintaks/uji akses dasar.
6. Rapikan commit Git hanya setelah verifikasi lolos (jangan sentuh file yang tidak relevan).

Di akhir, ringkas file yang diubah/ditambah, kredensial seed admin (jika ada), dan hasil `php artisan route:list` untuk rute admin.

## 7. Prompt libraries dan diagram
Alat: Antigravity
Prompt: Buat libraries.txt di folder utama berisi semua library yang dipakai (Laravel 13, Tailwind CSS, Alpine.js, dll.) beserta versi dan fungsinya, diambil dari composer.json dan package.json.
Buat docs/diagram.md berisi ERD database (Mermaid) dan alur navigasi halaman publik dan admin sesuai PRD.

## 8. Prompt deploy
Alat: Antigravity
Prompt: Siapkan proyek ini untuk deploy ke Vercel mengikuti panduan https://vercel.com/kb/guide/laravel-php-with-docker. Buat Dockerfile (FrankenPHP, PHP 8.4, tambah ekstensi pdo_pgsql), Caddyfile, .dockerignore, dan vercel.json. Penting: tambahkan tahap build Node di Dockerfile (npm ci lalu npm run build) supaya folder public/build berisi aset Tailwind dan Alpine. Atur SESSION_DRIVER=cookie, CACHE_STORE=array, LOG_CHANNEL=stderr, APP_DEBUG=false. Buat route /health yang mengembalikan JSON, dan jangan menulis nilai rahasia ke repositori.
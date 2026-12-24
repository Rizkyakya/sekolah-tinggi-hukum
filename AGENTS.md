# AGENTS.md — Panduan Kerja Agen untuk Portal Sekolah Tinggi Hukum

## 1. Ringkasan Proyek
**Portal Sekolah Tinggi Hukum** adalah aplikasi web resmi kampus yang menyediakan informasi profil institusi, berita, pengumuman, program studi, fasilitas, **Layanan Bantuan Hukum** (`legal_services`), dan **Artikel Hukum** (`articles`) dengan fitur daftar, pencarian, dan detail untuk publik, serta panel **Admin** (login + CRUD lengkap) untuk pengelola konten.

Dokumen kebutuhan lengkap tersedia di `docs/PRD.md`.

---

## 2. Stack Teknologi
- **Backend & Routing:** Laravel 13 (`^13.17`), PHP `^8.3`
- **Template Engine:** Blade
- **Styling:** Tailwind CSS (`^4.0.0`) + Vite (`^8.0.0`)
- **Interaktivitas Frontend:** Alpine.js
- **Database Pengembangan (Lokal):** MySQL
- **Database Produksi:** PostgreSQL (Supabase)
- **Hosting / Deployment:** Vercel

---

## 3. Struktur Folder Utama
```text
sekolah-tinggi-hukum/
├── app/
│   ├── Http/               # Controller, Middleware, Form Request
│   ├── Models/             # Model Eloquent (User, News, Announcement, StudyProgram, Facility, LegalService, Article)
│   └── Providers/          # Service Provider aplikasi
├── bootstrap/              # Bootstrap framework & konfigurasi app
├── config/                 # Konfigurasi Laravel (database, auth, session, dll.)
├── database/
│   ├── factories/          # Factory untuk pengujian
│   ├── migrations/         # Skema tabel portabel (MySQL & PostgreSQL)
│   └── seeders/            # Seeder data awal & akun admin
├── docs/                   # Dokumentasi proyek (PRD.md, prompt-desain.md, dll.)
├── public/                 # Entry point publik (index.php) & asset build
├── resources/
│   ├── css/                # Sumber CSS Tailwind
│   ├── js/                 # Sumber JS & inisialisasi Alpine.js
│   └── views/              # Template Blade (layout, publik, admin, komponen)
├── routes/                 # Definisi rute web, admin, dan console
├── storage/                # Log, cache, dan file runtime lokal
└── tests/                  # Pengujian otomatis (Feature & Unit / PHPUnit)
```

---

## 4. Aturan Kode
1. **Standar Laravel & Kebersihan Kode:**
   - Ikuti standar PSR-12 dan konvensi Laravel (`php artisan pint` jika tersedia).
   - Jaga fungsi/method tetap ringkas, fokus pada satu tanggung jawab, dan hindari duplikasi logika.
   - Gunakan *Eloquent* dan *Form Request* / validasi terstruktur daripada query SQL mentah yang tidak perlu.
2. **Kompatibilitas MySQL & PostgreSQL:**
   - Gunakan tipe kolom standar Laravel Schema Builder (`id()`, `string()`, `text()`, `boolean()`, `integer()`, `timestamp()`, `foreignId()`).
   - **Jangan** gunakan tipe `ENUM` native database pada migrasi; gunakan `string()` dengan validasi di level aplikasi.
   - Gunakan boolean eksplisit pada query (`where('is_published', true)`), bukan `1`/`0`.
   - Untuk pencarian *case-insensitive* (misalnya pada Artikel Hukum), gunakan pola portabel seperti `LOWER(kolom) LIKE LOWER(?)` agar berjalan identik di MySQL dan PostgreSQL.
3. **Frontend & Responsivitas:**
   - Gunakan Tailwind CSS dan Alpine.js secara ringan untuk komponen interaktif (drawer navigasi mobile, modal konfirmasi hapus, notifikasi).
   - Pastikan seluruh halaman publik dan admin rapi serta bebas *horizontal overflow* pada viewport **360 px** (mobile) dan **1366 px** (desktop).
4. **Kesiapan Serverless (Vercel):**
   - Jangan bergantung pada penulisan file lokal persisten di runtime produksi untuk session, cache, atau upload media; gunakan driver dan konfigurasi berbasis `.env`.

---

## 5. Aturan Keamanan
1. **Jangan Commit `.env` atau Rahasia:**
   - File `.env`, kunci API, kredensial database Supabase/MySQL, dan token apa pun **tidak boleh** di-commit ke Git atau ditulis langsung (*hardcode*) di dalam kode. Gunakan `.env.example` sebagai templat tanpa nilai rahasia.
2. **Validasi Input Server-Side:**
   - Setiap request masuk (terutama form login dan seluruh operasi `store`/`update` admin) wajib divalidasi di server menggunakan aturan validasi Laravel yang ketat (tipe data, panjang maksimum, keunikan `slug`, dan format file/URL).
3. **Proteksi CSRF:**
   - Setiap form HTML dengan metode `POST`, `PUT`, `PATCH`, atau `DELETE` wajib menyertakan direktif `@csrf` (dan `@method(...)` bila diperlukan).
4. **Pencegahan XSS & Akses Tidak Sah:**
   - Gunakan escaping default Blade `{{ ... }}` untuk menampilkan data pengguna/konten; hindari `{!! ... !!}` kecuali untuk konten yang benar-benar terpercaya/tersanitasi.
   - Seluruh rute `/admin/*` (kecuali `/admin/login`) wajib dilindungi middleware `auth` dan pemeriksaan peran admin.
   - Terapkan *rate limiting* pada endpoint login admin serta hashing password menggunakan `Hash::make`.

---

## 6. Kerja Bertahap
Kerjakan implementasi secara bertahap dan terverifikasi; selesaikan dan uji satu tahap sebelum melangkah ke tahap berikutnya:
1. **Tahap 1 — Fondasi Data:** Migrasi seluruh tabel (`users`, `news`, `announcements`, `study_programs`, `facilities`, `legal_services`, `articles`), model Eloquent beserta relasinya, serta seeder awal.
2. **Tahap 2 — Halaman Publik:** Rute, controller, dan tampilan Blade untuk Beranda (Hero, Sambutan, Berita, Pengumuman, Visi-Misi, Program Studi, Fasilitas, Sorotan Layanan Bantuan Hukum, Footer) serta halaman daftar/detail Berita, Pengumuman, Program Studi, Fasilitas, Layanan Bantuan Hukum, dan Artikel Hukum (termasuk pencarian).
3. **Tahap 3 — Autentikasi & Panel Admin:** Login/logout admin, dashboard, dan CRUD lengkap untuk 6 modul (`news`, `announcements`, `study_programs`, `facilities`, `legal_services`, `articles`) lengkap dengan validasi dan CSRF.
4. **Tahap 4 — Verifikasi & Pengujian:** Uji fitur sesuai `AC-01` s.d. `AC-10` pada `docs/PRD.md`, cek responsivitas `360 px` & `1366 px`, serta verifikasi kompatibilitas migrasi/query di MySQL lokal dan PostgreSQL.

---

## 7. Penjelasan Setiap Perubahan
Setiap kali selesai membuat atau mengubah berkas:
1. Sebutkan daftar berkas yang dibuat atau dimodifikasi.
2. Jelaskan secara ringkas **apa** yang diubah dan **mengapa** perubahan tersebut dilakukan.
3. Laporkan hasil verifikasi atau pengujian yang benar-benar dijalankan setelah perubahan terakhir (misalnya hasil `php artisan test`, `php artisan migrate:fresh`, atau pemeriksaan tampilan), tanpa mengklaim hasil yang belum diuji.

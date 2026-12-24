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

## 5. Prompt OpenCode
Alat: OpenCode

## 6. Prompt frontend
Alat: Antigravity
Prompt: Baca AGENTS.md, docs/PRD.md, dan folder design/. Bangun portal sesuai desain dengan Laravel 13, Blade, Tailwind, dan Alpine.js.

Kerjakan bertahap dan berhenti di akhir tiap tahap untuk saya periksa:
1. Layout dan komponen Blade, lalu halaman publik.
2. Migration, model, dan seeder dengan data contoh.
3. Login admin dan CRUD sesuai PRD.
4. Uji tampilan 360 px dan 1366 px.

Di tiap tahap, jelaskan file yang diubah dan alur route, controller, model, view.

## 7. Prompt libraries dan diagram
Alat: Antigravity
Prompt: Buat libraries.txt di folder utama berisi semua library yang dipakai (Laravel 13, Tailwind CSS, Alpine.js, dll.) beserta versi dan fungsinya, diambil dari composer.json dan package.json.
Buat docs/diagram.md berisi ERD database (Mermaid) dan alur navigasi halaman publik dan admin sesuai PRD.

## 8. Prompt deploy
Alat: Antigravity
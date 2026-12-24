# Prompt Desain Google Stitch — Portal Sekolah Tinggi Hukum

Dokumen ini berisi prompt siap pakai untuk **Google Stitch** guna menghasilkan desain UI/UX seluruh halaman **Portal Sekolah Tinggi Hukum** sesuai `docs/PRD.md`.

---

## 1. Panduan Gaya Visual, Palet Warna & Tipografi (Design System)

### Gaya Visual
- **Karakter:** Akademik hukum yang berwibawa, modern, bersih, formal namun tetap ramah diakses masyarakat (*authoritative institutional-editorial*).
- **Layout:** Grid rapi dengan *whitespace* lega, kartu berkontur halus (*subtle border* + bayangan ringan), navigasi jelas, dan mudah dibaca di layar **desktop (1366 px)** maupun **mobile (360 px)** tanpa *horizontal overflow*.

### Palet Warna
| Peran Warna | Nama & Kode Hex | Penggunaan |
| :--- | :--- | :--- |
| **Primary** | Deep Navy (`#0F2342`) | Header, tombol utama, latar hero/footer, aksen struktural |
| **Secondary / Accent** | Legal Gold (`#C59B27`) | Aksen garis, badge akreditasi, sorotan CTA, ikon timbangan/hukum |
| **Surface / Background** | Warm Ivory (`#F8FAFC`) & Pure White (`#FFFFFF`) | Latar halaman bersih dan kartu konten |
| **Text Primary** | Deep Slate (`#1E293B`) | Judul dan teks isi utama |
| **Text Muted** | Muted Slate (`#64748B`) | Tanggal, metadata penulis, caption |
| **Border** | Soft Gray (`#E2E8F0`) | Garis pemisah kartu, tabel admin, dan input form |
| **Semantic Status** | Emerald (`#059669`), Amber (`#D97706`), Rose (`#DC2626`) | Status aktif/published, draft, dan tombol/pesan hapus |

### Tipografi
- **Heading (Judul Halaman & Section):** `Merriweather` atau `Playfair Display` (serif akademik yang tegas dan klasik).
- **Body & UI (Paragraf, Navigasi, Tabel, Form):** `Plus Jakarta Sans` atau `Inter` (sans-serif modern dengan keterbacaan tinggi).
- **Skala Ukuran:**
  - Desktop (`1366 px`): H1 `36px–44px`, H2 `26px–30px`, Body `16px`.
  - Mobile (`360 px`): H1 `26px–30px`, H2 `22px`, Body `15px–16px`.

---

## 2. Daftar Halaman yang Didesain

### Halaman Publik (10 Halaman)
1. **Beranda (`/`)**
2. **Daftar Berita (`/berita`)**
3. **Detail Berita (`/berita/{slug}`)**
4. **Daftar Pengumuman (`/pengumuman`)**
5. **Detail Pengumuman (`/pengumuman/{slug}`)**
6. **Program Studi (`/program-studi`)**
7. **Fasilitas (`/fasilitas`)**
8. **Layanan Bantuan Hukum (`/layanan-bantuan-hukum`)**
9. **Daftar & Pencarian Artikel Hukum (`/artikel-hukum`)**
10. **Detail Artikel Hukum (`/artikel-hukum/{slug}`)**

### Halaman Admin (Panel Pengelola)
11. **Login Admin (`/admin/login`)**
12. **Dashboard Admin (`/admin`)**
13. **Kelola Data CRUD Admin** (Templat Daftar Tabel + Form Tambah/Ubah untuk: Berita, Pengumuman, Program Studi, Fasilitas, Layanan Bantuan Hukum, dan Artikel Hukum)

---

## 3. Prompt Siap Pakai untuk Google Stitch

### A. Prompt Global (Design System & Halaman Beranda Publik)
Salin prompt di bawah ini ke Google Stitch sebagai fondasi proyek:

> Design a responsive web portal for an Indonesian Law College ("Sekolah Tinggi Hukum") with an authoritative, modern, and trustworthy academic-editorial aesthetic.
>
> **Design System:**
> - Primary color: Deep Navy `#0F2342`
> - Accent color: Legal Gold `#C59B27`
> - Background: `#F8FAFC` and `#FFFFFF` cards with `#E2E8F0` borders
> - Text: `#1E293B` (primary), `#64748B` (secondary/metadata)
> - Typography: `Merriweather` for headings, `Inter` for body text and UI controls.
> - Responsive targets: Clean single-column mobile layout at `360px` width (with hamburger drawer navigation, zero horizontal overflow) and multi-column desktop layout at `1366px` width.
>
> **Page 1: Public Home Page (`/`)**
> Include these exact sections from top to bottom:
> 1. **Sticky Top Navbar:** Campus logo + "Sekolah Tinggi Hukum", horizontal links (Beranda, Profil, Program Studi, Fasilitas, Berita, Pengumuman, Bantuan Hukum, Artikel Hukum) on desktop, hamburger menu on mobile.
> 2. **Hero Section:** Deep Navy background with subtle architectural/law motif, bold serif headline, concise subtitle about legal education & justice, and 2 CTA buttons ("Lihat Program Studi" in Gold, "Layanan Bantuan Hukum" outlined).
> 3. **Sambutan Pimpinan (Chairman's Welcome):** Two-column layout with portrait photo of the Dean/Chairman on the left, official welcome message, name, and title on the right.
> 4. **Visi & Misi:** Clean split card or highlighted section showing the Vision statement and numbered Mission points.
> 5. **Program Studi (Study Programs Summary):** Grid of program cards showing degree badge (`S1`, `S2`), program name, accreditation badge (`Unggul`), short description, and "Selengkapnya" link.
> 6. **Fasilitas Kampus (Facilities Summary):** 3-column image cards (e.g., Ruang Peradilan Semu, Perpustakaan Hukum, Klinik Bantuan Hukum) with photo, title, and short description.
> 7. **Berita & Pengumuman Terbaru:** Asymmetric 2-column section — Left: latest News cards with thumbnail, date, title, excerpt; Right: compact Announcement list with date badges and "Lihat Semua" link.
> 8. **Layanan Bantuan Hukum (Legal Aid Highlight):** Highlighted banner/cards showcasing free legal aid services from `legal_services` (service name, short description, schedule, contact) with CTA to `/layanan-bantuan-hukum`.
> 9. **Footer:** Deep Navy footer with campus address, official email & phone, quick links, social media icons, and copyright notice.

---

### B. Prompt Halaman Publik Sekunder (Berita, Pengumuman, Prodi, Fasilitas, Bantuan Hukum, Artikel Hukum)

> Using the same Sekolah Tinggi Hukum design system (`#0F2342` Navy, `#C59B27` Gold, `Merriweather` + `Inter`, responsive `360px` & `1366px`), design the following public pages:
>
> 1. **Daftar Berita (`/berita`) & Daftar Pengumuman (`/pengumuman`):**
>    - Page header with breadcrumb, grid/list of published items with date, title, excerpt (for news), and clean pagination controls.
> 2. **Detail Berita (`/berita/{slug}`) & Detail Pengumuman (`/pengumuman/{slug}`):**
>    - Readable single-column article layout (max-width 768px), breadcrumb, title, publication date, author/publisher info, featured image (for news), full formatted body text, and "Kembali ke Daftar" button.
> 3. **Halaman Program Studi (`/program-studi`):**
>    - Page header + detailed cards/sections for each study program showing degree (`S1`/`S2`), accreditation status, full description, and graduate profile highlights.
> 4. **Halaman Fasilitas (`/fasilitas`):**
>    - Page header + responsive photo-first cards for each campus facility with image, name, and full description.
> 5. **Halaman Layanan Bantuan Hukum (`/layanan-bantuan-hukum`):**
>    - Informative hero banner explaining campus Legal Aid Clinic, followed by structured cards for each active service (`legal_services`): service name, description, eligibility/requirements (`requirements`), operating schedule (`schedule`), and contact person/phone (`contact_info`).
> 6. **Daftar & Pencarian Artikel Hukum (`/artikel-hukum`):**
>    - Page header + prominent search bar ("Cari judul, topik, atau isi artikel hukum...") with search button and reset link.
>    - Grid of legal article cards (`articles`) showing category badge (e.g., Hukum Pidana, Hukum Perdata), title, excerpt, author name, publication date, optional cover image, and pagination.
>    - Include an empty-state design for "Artikel tidak ditemukan".
> 7. **Detail Artikel Hukum (`/artikel-hukum/{slug}`):**
>    - Clean editorial reading view: category badge, full title, author name, publication date, optional cover image, full article content with comfortable line-height, and back-to-list / related articles section.

---

### C. Prompt Halaman Admin (Login, Dashboard & CRUD)

> Using the same Sekolah Tinggi Hukum color palette (`#0F2342` Navy sidebar/accents, `#C59B27` Gold highlights, `#F8FAFC` workspace background, `Inter` UI font), design a clean, secure Admin Panel responsive at `360px` and `1366px`:
>
> 1. **Admin Login (`/admin/login`):**
>    - Centered card on `#F8FAFC` background with campus emblem, "Portal Admin Sekolah Tinggi Hukum", Email input, Password input, error validation alert state, and full-width Navy "Masuk" button.
> 2. **Admin Layout & Dashboard (`/admin`):**
>    - Persistent left sidebar on desktop (collapsible drawer on `360px` mobile) with navigation links: Dashboard, Berita, Pengumuman, Program Studi, Fasilitas, Layanan Bantuan Hukum, Artikel Hukum, and Logout button.
>    - Top bar showing admin name and "Lihat Situs Publik" link.
>    - Dashboard summary cards showing total counts for all 6 modules + quick "Tambah Baru" action buttons.
> 3. **Admin CRUD List & Form Template (for `news`, `announcements`, `study_programs`, `facilities`, `legal_services`, `articles`):**
>    - **List View:** Page title, "+ Tambah Data" primary button, flash success/error alert banner, responsive table wrapped in horizontal-scroll container on `360px` mobile, status badges (`Published`/`Draft` or `Aktif`/`Nonaktif`), Edit & Delete action buttons, and a clean Delete Confirmation Modal.
>    - **Create/Edit Form View:** Clean two-column or stacked form with clear labels, inline validation error messages, slug preview field, status toggle/select, rich textarea for content/description, and "Simpan" + "Batal" buttons.

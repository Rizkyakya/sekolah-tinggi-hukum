# Diagram Arsitektur Data & Navigasi — Portal Sekolah Tinggi Hukum

Dokumen ini berisi **Entity Relationship Diagram (ERD)** database serta **Alur Navigasi Halaman Publik dan Admin** berdasarkan `docs/PRD.md` dan implementasi `routes/web.php`.

---

## 1. Entity Relationship Diagram (ERD) Database

Seluruh skema tabel dirancang portabel untuk **MySQL** (pengembangan lokal) dan **PostgreSQL Supabase** (produksi).

```mermaid
erDiagram
    USERS ||--o{ NEWS : "mengelola / menulis"
    USERS ||--o{ ANNOUNCEMENTS : "mengelola / menerbitkan"
    USERS ||--o{ ARTICLES : "mengelola / menyunting"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
        timestamp email_verified_at
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    NEWS {
        bigint id PK
        bigint user_id FK
        string title
        string slug UK
        text excerpt
        text content
        string image_path
        boolean is_published
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }

    ANNOUNCEMENTS {
        bigint id PK
        bigint user_id FK
        string title
        string slug UK
        text content
        boolean is_published
        timestamp published_at
        timestamp expired_at
        timestamp created_at
        timestamp updated_at
    }

    STUDY_PROGRAMS {
        bigint id PK
        string name
        string slug UK
        string degree
        string accreditation
        text description
        integer sort_order
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    FACILITIES {
        bigint id PK
        string name
        string slug UK
        text description
        string image_path
        integer sort_order
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    LEGAL_SERVICES {
        bigint id PK
        string name
        string slug UK
        text description
        text requirements
        string schedule
        string contact_info
        integer sort_order
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    ARTICLES {
        bigint id PK
        bigint user_id FK
        string title
        string slug UK
        string category
        string author_name
        text excerpt
        text content
        string image_path
        boolean is_published
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }
```

### Catatan Relasi
- **`users` (1) — (N) `news`:** `news.user_id` merujuk ke `users.id` dengan `nullOnDelete`.
- **`users` (1) — (N) `announcements`:** `announcements.user_id` merujuk ke `users.id` dengan `nullOnDelete`.
- **`users` (1) — (N) `articles`:** `articles.user_id` merujuk ke `users.id` dengan `nullOnDelete`.
- **`study_programs`, `facilities`, `legal_services`:** Entitas master mandiri yang difilter berdasarkan `is_active` dan diurutkan berdasarkan `sort_order`.

---

## 2. Alur Navigasi Halaman Publik

Pengunjung publik (`Guest`) dapat mengakses seluruh halaman informasi tanpa autentikasi melalui navbar, tautan bagian Beranda, dan footer.

```mermaid
flowchart TD
    Home["Beranda (/)<br/>Hero, Sambutan, Visi-Misi, Ringkasan, Footer"]

    Home -->|"Menu / Lihat Semua Berita"| NewsList["Daftar Berita (/berita)"]
    NewsList -->|"Pilih Berita"| NewsDetail["Detail Berita (/berita/{slug})"]
    Home -->|"Klik Kartu Berita"| NewsDetail

    Home -->|"Menu / Lihat Semua Pengumuman"| AnnList["Daftar Pengumuman (/pengumuman)"]
    AnnList -->|"Pilih Pengumuman"| AnnDetail["Detail Pengumuman (/pengumuman/{slug})"]
    Home -->|"Klik Item Pengumuman"| AnnDetail

    Home -->|"Menu / Selengkapnya"| Prodi["Program Studi (/program-studi)"]
    Home -->|"Menu / Lihat Fasilitas"| Facilities["Fasilitas Kampus (/fasilitas)"]
    Home -->|"Menu / Ajukan Konsultasi"| LegalAid["Layanan Bantuan Hukum (/layanan-bantuan-hukum)"]

    Home -->|"Menu / Baca Kajian"| ArticlesList["Daftar & Pencarian Artikel Hukum (/artikel-hukum)"]
    ArticlesList -->|"Cari Kata Kunci (?q=...)"| ArticlesList
    ArticlesList -->|"Pilih Artikel"| ArticlesDetail["Detail Artikel Hukum (/artikel-hukum/{slug})"]

    Home -->|"Footer: Portal Admin"| AdminLogin["Login Admin (/admin/login)"]
```

---

## 3. Alur Navigasi & Autentikasi Panel Admin

Seluruh rute `/admin/*` (kecuali `/admin/login`) dilindungi middleware `auth` dan `admin` (`role === 'admin'`).

```mermaid
flowchart TD
    Guest(["Pengguna Akses /admin/*"]) -->|"Belum Login"| LoginPage["Halaman Login Admin (/admin/login)"]
    LoginPage -->|"POST /admin/login (Valid & Role Admin)"| Dashboard["Dashboard Admin (/admin)<br/>Statistik 6 Modul"]
    LoginPage -->|"Kredensial Salah / Rate Limit"| LoginPage
    Guest -->|"Sudah Login tapi Bukan Admin"| Forbidden["403 Forbidden"]

    Dashboard -->|"Kelola Modul"| CrudList["Daftar Data Modul (/admin/{module})<br/>Filter: Semua / Aktif / Draft"]
    CrudList -->|"Klik Tambah Data"| CrudCreate["Form Tambah (/admin/{module}/create)"]
    CrudCreate -->|"POST /admin/{module}"| CrudList

    CrudList -->|"Klik Ubah"| CrudEdit["Form Ubah (/admin/{module}/{id}/edit)"]
    CrudEdit -->|"PUT /admin/{module}/{id}"| CrudList

    CrudList -->|"Klik Hapus (Modal Konfirmasi)"| CrudDelete["DELETE /admin/{module}/{id}"]
    CrudDelete --> CrudList

    Dashboard -->|"POST /admin/logout"| LoginPage
    Dashboard -->|"Lihat Situs Publik"| PublicHome["Beranda Publik (/)"]
```

### Daftar Nilai `{module}` pada Panel Admin
- `berita` (`news`)
- `pengumuman` (`announcements`)
- `program-studi` (`study_programs`)
- `fasilitas` (`facilities`)
- `layanan-bantuan-hukum` (`legal_services`)
- `artikel-hukum` (`articles`)

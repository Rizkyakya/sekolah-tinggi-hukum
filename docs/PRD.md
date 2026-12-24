# Product Requirements Document (PRD): Portal Sekolah Tinggi Hukum

**Versi Dokumen:** 1.0  
**Tanggal:** 24 Desember 2026  
**Peran Penyusun:** System Analyst  
**Status:** Draft Final untuk Review

---

## 1. Ringkasan Eksekutif & Tujuan

### 1.1 Latar Belakang
Sekolah Tinggi Hukum membutuhkan portal web resmi yang informatif, kredibel, dan mudah diakses oleh calon mahasiswa, civitas akademika, serta masyarakat umum. Selain menyajikan profil institusi, program studi, berita, dan pengumuman akademik, portal ini juga berperan sebagai sarana publikasi **Artikel Hukum** dan informasi **Layanan Bantuan Hukum** bagi masyarakat.

### 1.2 Tujuan Produk
1. **Pusat Informasi Institusi:** Menyediakan informasi resmi mengenai profil, sambutan pimpinan, visi-misi, program studi, dan fasilitas kampus dalam satu portal terpadu.
2. **Publikasi Akademik & Kemahasiswaan:** Memudahkan penyampaian berita terkini, pengumuman resmi, dan artikel hukum yang dapat dicari oleh publik.
3. **Akses Layanan Bantuan Hukum:** Menyediakan daftar layanan bantuan hukum (LBH/klinik hukum kampus) yang jelas beserta persyaratan, jadwal, dan kontak layanan.
4. **Kemudahan Pengelolaan Konten:** Menyediakan panel admin yang aman dan intuitif bagi pengelola kampus untuk melakukan pengelolaan data (CRUD) secara mandiri tanpa campur tangan pengembang.
5. **Kesiapan Lintas Lingkungan:** Memastikan aplikasi berjalan mulus pada lingkungan pengembangan lokal (**MySQL**) serta siap dideploy ke produksi (**PostgreSQL Supabase** dan **Vercel**).

### 1.3 Stack Teknologi
| Komponen | Teknologi |
| :--- | :--- |
| Framework Backend & Routing | Laravel 13 (`^13.17`, PHP `^8.3`) |
| Template Engine | Blade |
| Styling | Tailwind CSS (`^4.0.0`) |
| Interaktivitas Frontend | Alpine.js |
| Database Lokal (Development) | MySQL |
| Database Produksi | PostgreSQL (Supabase) |
| Hosting / Deployment | Vercel |

---

## 2. Pengguna (User Personas)

| ID | Peran Pengguna | Deskripsi | Kebutuhan Utama |
| :--- | :--- | :--- | :--- |
| **U-01** | **Pengunjung Publik** (Calon Mahasiswa, Mahasiswa, Masyarakat Umum, Praktisi) | Pengguna tidak terautentikasi yang mengakses portal melalui browser desktop maupun seluler. | Melihat profil kampus, visi-misi, program studi, fasilitas, berita, pengumuman, mencari & membaca artikel hukum, serta melihat informasi layanan bantuan hukum. |
| **U-02** | **Admin** (Staf Humas / Operator Akademik) | Pengelola resmi yang memiliki akun terautentikasi untuk mengelola seluruh konten portal. | Login ke panel admin secara aman, serta membuat, membaca, memperbarui, dan menghapus (CRUD) data berita, pengumuman, program studi, fasilitas, layanan bantuan hukum, dan artikel hukum. |

---

## 3. Fitur Publik

Seluruh fitur publik dapat diakses tanpa login (`Guest`):

### 3.1 Beranda (Landing Page)
1. **Hero Section:**
   - Menampilkan judul utama institusi, subjudul/tagline singkat, gambar latar atau ilustrasi kampus yang responsif, serta tombol aksi utama (*Call to Action*, misalnya menuju Program Studi atau Layanan Bantuan Hukum).
2. **Sambutan Pimpinan:**
   - Menampilkan foto, nama, jabatan (misalnya Ketua Sekolah Tinggi Hukum), dan teks sambutan resmi.
3. **Visi & Misi:**
   - Menampilkan pernyataan Visi institusi dan daftar poin Misi secara terstruktur dan mudah dibaca.
4. **Ringkasan Program Studi:**
   - Menampilkan daftar program studi unggulan (nama prodi, jenjang, akreditasi, dan ringkasan deskripsi) dengan tautan menuju halaman/detail program studi.
5. **Ringkasan Fasilitas:**
   - Menampilkan daftar fasilitas kampus (misalnya Ruang Peradilan Semu, Perpustakaan Hukum, Klinik Bantuan Hukum) beserta foto/ikon dan deskripsi singkat.
6. **Berita Terbaru:**
   - Menampilkan cuplikan berita terbaru (judul, tanggal terbit, gambar thumbnail, ringkasan) beserta tautan ke halaman daftar dan detail berita.
7. **Pengumuman Terbaru:**
   - Menampilkan daftar pengumuman aktif terbaru (judul, tanggal, kategori/prioritas jika ada) beserta tautan ke halaman daftar dan detail pengumuman.
8. **Layanan Bantuan Hukum (Sorotan):**
   - Menampilkan ringkasan layanan bantuan hukum yang tersedia (dari tabel `legal_services`) beserta tautan ke halaman lengkap layanan bantuan hukum.
9. **Footer:**
   - Menampilkan identitas institusi, alamat kampus, kontak resmi (email, telepon), tautan navigasi cepat, tautan media sosial, dan informasi hak cipta.

### 3.2 Halaman Daftar & Detail Berita
- Menampilkan seluruh berita yang berstatus dipublikasikan dengan urutan terbaru dan *pagination*.
- Halaman detail menampilkan judul, tanggal terbit, penulis/admin, gambar utama, dan isi berita lengkap.

### 3.3 Halaman Daftar & Detail Pengumuman
- Menampilkan seluruh pengumuman yang dipublikasikan dengan urutan terbaru dan *pagination*.
- Halaman detail menampilkan judul, tanggal terbit, isi pengumuman, serta informasi lampiran/tautan eksternal jika tersedia.

### 3.4 Halaman Program Studi
- Menampilkan daftar lengkap program studi (jenjang, kode/nama prodi, akreditasi, deskripsi, prospek lulusan/kurikulum ringkas).

### 3.5 Halaman Fasilitas
- Menampilkan daftar lengkap fasilitas kampus beserta gambar, lokasi/kapasitas (jika ada), dan deskripsi.

### 3.6 Halaman Layanan Bantuan Hukum (`legal_services`)
- Menampilkan seluruh layanan bantuan hukum yang aktif dari tabel `legal_services`.
- Informasi per layanan meliputi: nama layanan, deskripsi layanan, sasaran/persyaratan penerima bantuan, jadwal operasional, kontak/penanggung jawab, dan status ketersediaan.

### 3.7 Halaman Artikel Hukum (`articles`) — Daftar, Pencarian, dan Detail
1. **Daftar Artikel Hukum:**
   - Menampilkan daftar artikel hukum yang berstatus dipublikasikan, diurutkan dari yang terbaru, dilengkapi *pagination*.
   - Setiap kartu artikel menampilkan judul, ringkasan (*excerpt*), nama penulis, kategori/topik hukum, tanggal publikasi, dan gambar sampul (opsional).
2. **Pencarian Artikel Hukum:**
   - Menyediakan kolom pencarian berdasarkan kata kunci (mencocokkan judul, ringkasan, atau isi/topik artikel) yang bekerja secara *case-insensitive* baik di MySQL maupun PostgreSQL.
   - Mendukung reset pencarian dan menampilkan pesan yang informatif apabila hasil tidak ditemukan.
3. **Detail Artikel Hukum:**
   - Menampilkan judul lengkap, penulis, tanggal publikasi, kategori/topik, gambar sampul (jika ada), dan isi artikel hukum secara utuh, serta tombol kembali ke daftar artikel atau artikel terkait.

---

## 4. Fitur Admin

Seluruh fitur admin berada di bawah rute `/admin/*` dan dilindungi oleh autentikasi serta otorisasi peran admin.

### 4.1 Autentikasi Admin
- **Login (`/admin/login`):** Formulir login menggunakan `email` dan `password`, dilengkapi proteksi CSRF, pesan error validasi yang jelas, dan pembatasan percobaan login (*rate limiting*).
- **Logout (`/admin/logout`):** Mengakhiri sesi admin dengan metode `POST` dan mengarahkan kembali ke halaman login atau beranda publik.
- **Dashboard Admin (`/admin`):** Ringkasan jumlah data per modul (Berita, Pengumuman, Program Studi, Fasilitas, Layanan Bantuan Hukum, Artikel Hukum) dan navigasi cepat ke seluruh modul CRUD.

### 4.2 Modul CRUD Konten
Admin memiliki kemampuan **Create, Read (Daftar + Pencarian/Filter), Update, dan Delete** untuk 6 entitas berikut:

1. **CRUD Berita (`news`):**
   - Field utama: judul, slug (otomatis/dapat disesuaikan), ringkasan, isi berita, gambar thumbnail (opsional), status publikasi (`draft` / `published`), tanggal terbit.
2. **CRUD Pengumuman (`announcements`):**
   - Field utama: judul, slug, isi pengumuman, status aktif/publikasi, tanggal terbit, tanggal kedaluwarsa (opsional).
3. **CRUD Program Studi (`study_programs`):**
   - Field utama: nama program studi, jenjang (mis. S1, S2), kode/slug, akreditasi, deskripsi, urutan tampil, status aktif.
4. **CRUD Fasilitas (`facilities`):**
   - Field utama: nama fasilitas, slug, deskripsi, gambar (opsional), urutan tampil, status aktif.
5. **CRUD Layanan Bantuan Hukum (`legal_services`):**
   - Field utama: nama layanan, slug, deskripsi, persyaratan, jadwal layanan, kontak/narahubung, urutan tampil, status aktif.
6. **CRUD Artikel Hukum (`articles`):**
   - Field utama: judul, slug, kategori/topik hukum, nama penulis, ringkasan, isi artikel, gambar sampul (opsional), status publikasi (`draft` / `published`), tanggal terbit.

### 4.3 Aturan Umum Pengelolaan Admin
- Validasi server-side pada setiap form (field wajib, batas panjang karakter, format URL/gambar, keunikan `slug`).
- Konfirmasi penghapusan data (menggunakan dialog konfirmasi Alpine.js) sebelum request `DELETE` dikirim.
- Notifikasi umpan balik (*flash message*) untuk setiap aksi berhasil/gagal (simpan, ubah, hapus).

---

## 5. Tabel Hak Akses (Access Control Matrix)

| Modul / Fitur | Aksi | Pengunjung Publik (`Guest`) | Admin (`Authenticated`) |
| :--- | :--- | :---: | :---: |
| **Halaman Publik** (Hero, Sambutan, Visi-Misi, Footer) | Lihat halaman | Ya | Ya |
| **Berita** (status `published`) | Lihat daftar & detail | Ya | Ya |
| **Berita** (termasuk `draft`) | Tambah, ubah, hapus, lihat daftar admin | Tidak | Ya |
| **Pengumuman** (status aktif/terbit) | Lihat daftar & detail | Ya | Ya |
| **Pengumuman** | Tambah, ubah, hapus, lihat daftar admin | Tidak | Ya |
| **Program Studi** (status aktif) | Lihat daftar & detail | Ya | Ya |
| **Program Studi** | Tambah, ubah, hapus, lihat daftar admin | Tidak | Ya |
| **Fasilitas** (status aktif) | Lihat daftar & detail | Ya | Ya |
| **Fasilitas** | Tambah, ubah, hapus, lihat daftar admin | Tidak | Ya |
| **Layanan Bantuan Hukum** (`legal_services`) | Lihat daftar layanan aktif | Ya | Ya |
| **Layanan Bantuan Hukum** (`legal_services`) | Tambah, ubah, hapus, lihat daftar admin | Tidak | Ya |
| **Artikel Hukum** (`articles`, status `published`) | Lihat daftar, cari, baca detail | Ya | Ya |
| **Artikel Hukum** (`articles`, termasuk `draft`) | Tambah, ubah, hapus, lihat daftar admin | Tidak | Ya |
| **Panel & Autentikasi Admin** | Login, Logout, akses `/admin/*` | Hanya `/admin/login` | Ya (seluruh `/admin/*`) |

*Catatan: Pengunjung publik yang mengakses rute `/admin/*` (selain `/admin/login`) tanpa sesi valid akan otomatis diarahkan ke `/admin/login`.*

---

## 6. Struktur Tabel dan Relasi Database

Seluruh skema dirancang agar **100% portabel antara MySQL lokal dan PostgreSQL (Supabase)**:
- Menggunakan tipe standar Laravel Schema Builder (`id()`, `string()`, `text()`, `boolean()`, `integer()`, `timestamp()`, `foreignId()`).
- Menghindari tipe `ENUM` native database pada level migrasi (gunakan `string` dengan validasi aplikasi/konstanta agar tidak terjadi perbedaan perilaku migrasi antara MySQL dan PostgreSQL).
- Menggunakan `boolean` dengan nilai default `true`/`false`.

### 6.1 Diagram Relasi (ERD Konseptual)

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

### 6.2 Rincian Struktur Tabel

#### 1. `users`
| Kolom | Tipe Data | Constraint / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto increment) | Primary Key | ID unik pengguna |
| `name` | `varchar(255)` | Not Null | Nama lengkap admin |
| `email` | `varchar(255)` | Not Null, Unique | Email untuk login |
| `password` | `varchar(255)` | Not Null | Hash password (bcrypt/argon2) |
| `role` | `varchar(50)` | Not Null, Default `'admin'` | Peran pengguna (`admin`) |
| `remember_token` | `varchar(100)` | Nullable | Token sesi remember me |
| `created_at` | `timestamp` | Nullable | Waktu pembuatan |
| `updated_at` | `timestamp` | Nullable | Waktu pembaruan |

#### 2. `news` (Berita)
| Kolom | Tipe Data | Constraint / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto increment) | Primary Key | ID unik berita |
| `user_id` | `bigint` | Foreign Key -> `users.id` (`nullOnDelete`), Nullable | Admin pembuat berita |
| `title` | `varchar(255)` | Not Null | Judul berita |
| `slug` | `varchar(255)` | Not Null, Unique | Slug URL SEO-friendly |
| `excerpt` | `text` | Nullable | Ringkasan berita |
| `content` | `text` | Not Null | Isi lengkap berita |
| `image_path` | `varchar(500)` | Nullable | Path atau URL gambar berita |
| `is_published` | `boolean` | Not Null, Default `false`, Index | Status publikasi |
| `published_at` | `timestamp` | Nullable, Index | Tanggal & waktu publikasi |
| `created_at` | `timestamp` | Nullable | Waktu pembuatan |
| `updated_at` | `timestamp` | Nullable | Waktu pembaruan |

#### 3. `announcements` (Pengumuman)
| Kolom | Tipe Data | Constraint / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto increment) | Primary Key | ID unik pengumuman |
| `user_id` | `bigint` | Foreign Key -> `users.id` (`nullOnDelete`), Nullable | Admin pembuat pengumuman |
| `title` | `varchar(255)` | Not Null | Judul pengumuman |
| `slug` | `varchar(255)` | Not Null, Unique | Slug URL |
| `content` | `text` | Not Null | Isi pengumuman |
| `is_published` | `boolean` | Not Null, Default `false`, Index | Status publikasi |
| `published_at` | `timestamp` | Nullable, Index | Tanggal terbit |
| `expired_at` | `timestamp` | Nullable | Batas waktu tampil (opsional) |
| `created_at` | `timestamp` | Nullable | Waktu pembuatan |
| `updated_at` | `timestamp` | Nullable | Waktu pembaruan |

#### 4. `study_programs` (Program Studi)
| Kolom | Tipe Data | Constraint / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto increment) | Primary Key | ID unik program studi |
| `name` | `varchar(255)` | Not Null | Nama program studi |
| `slug` | `varchar(255)` | Not Null, Unique | Slug URL |
| `degree` | `varchar(50)` | Not Null | Jenjang (mis. `S1`, `S2`) |
| `accreditation` | `varchar(50)` | Nullable | Status akreditasi (mis. `Unggul`, `B`) |
| `description` | `text` | Not Null | Deskripsi program studi |
| `sort_order` | `integer` | Not Null, Default `0` | Urutan tampilan |
| `is_active` | `boolean` | Not Null, Default `true`, Index | Status aktif |
| `created_at` | `timestamp` | Nullable | Waktu pembuatan |
| `updated_at` | `timestamp` | Nullable | Waktu pembaruan |

#### 5. `facilities` (Fasilitas)
| Kolom | Tipe Data | Constraint / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto increment) | Primary Key | ID unik fasilitas |
| `name` | `varchar(255)` | Not Null | Nama fasilitas |
| `slug` | `varchar(255)` | Not Null, Unique | Slug URL |
| `description` | `text` | Not Null | Deskripsi fasilitas |
| `image_path` | `varchar(500)` | Nullable | Path atau URL gambar fasilitas |
| `sort_order` | `integer` | Not Null, Default `0` | Urutan tampilan |
| `is_active` | `boolean` | Not Null, Default `true`, Index | Status aktif |
| `created_at` | `timestamp` | Nullable | Waktu pembuatan |
| `updated_at` | `timestamp` | Nullable | Waktu pembaruan |

#### 6. `legal_services` (Layanan Bantuan Hukum)
| Kolom | Tipe Data | Constraint / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto increment) | Primary Key | ID unik layanan |
| `name` | `varchar(255)` | Not Null | Nama layanan bantuan hukum |
| `slug` | `varchar(255)` | Not Null, Unique | Slug URL |
| `description` | `text` | Not Null | Deskripsi layanan |
| `requirements` | `text` | Nullable | Persyaratan/sasaran penerima bantuan |
| `schedule` | `varchar(255)` | Nullable | Jadwal layanan |
| `contact_info` | `varchar(255)` | Nullable | Kontak/narahubung layanan |
| `sort_order` | `integer` | Not Null, Default `0` | Urutan tampilan |
| `is_active` | `boolean` | Not Null, Default `true`, Index | Status aktif |
| `created_at` | `timestamp` | Nullable | Waktu pembuatan |
| `updated_at` | `timestamp` | Nullable | Waktu pembaruan |

#### 7. `articles` (Artikel Hukum)
| Kolom | Tipe Data | Constraint / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto increment) | Primary Key | ID unik artikel |
| `user_id` | `bigint` | Foreign Key -> `users.id` (`nullOnDelete`), Nullable | Admin pengelola/pengunggah |
| `title` | `varchar(255)` | Not Null | Judul artikel hukum |
| `slug` | `varchar(255)` | Not Null, Unique | Slug URL |
| `category` | `varchar(100)` | Nullable, Index | Kategori/bidang hukum (mis. Pidana, Perdata, Tata Negara) |
| `author_name` | `varchar(255)` | Not Null | Nama penulis artikel |
| `excerpt` | `text` | Nullable | Ringkasan artikel |
| `content` | `text` | Not Null | Isi lengkap artikel hukum |
| `image_path` | `varchar(500)` | Nullable | Path atau URL gambar sampul |
| `is_published` | `boolean` | Not Null, Default `false`, Index | Status publikasi |
| `published_at` | `timestamp` | Nullable, Index | Tanggal & waktu publikasi |
| `created_at` | `timestamp` | Nullable | Waktu pembuatan |
| `updated_at` | `timestamp` | Nullable | Waktu pembaruan |

### 6.3 Ringkasan Relasi
- **`users` (1) — (N) `news`:** Satu admin dapat mengelola/menulis banyak berita; jika user dihapus, `user_id` menjadi `NULL` (`nullOnDelete`) agar arsip berita tetap terjaga.
- **`users` (1) — (N) `announcements`:** Satu admin dapat menerbitkan banyak pengumuman dengan perilaku `nullOnDelete`.
- **`users` (1) — (N) `articles`:** Satu admin dapat mengunggah/menyunting banyak artikel hukum dengan perilaku `nullOnDelete`.
- **`study_programs`, `facilities`, `legal_services`:** Entitas master/referensi mandiri yang dikelola oleh admin melalui panel admin dan ditampilkan ke publik berdasarkan `is_active` dan `sort_order`.

*(Catatan: Untuk profil statis terstruktur seperti teks Hero, Sambutan Ketua, Visi-Misi, dan informasi Footer dapat disimpan melalui konfigurasi/tabel pengaturan ringan atau konten terstruktur sesuai kebutuhan fase implementasi.)*

---

## 7. Daftar Halaman

### 7.1 Halaman Publik
| No | Nama Halaman | URL Path | Konten / Fitur Utama |
| :--- | :--- | :--- | :--- |
| 1 | Beranda | `/` | Hero, Sambutan, Berita terbaru, Pengumuman terbaru, Visi-Misi, Program Studi, Fasilitas, Sorotan Layanan Bantuan Hukum, Footer |
| 2 | Daftar Berita | `/berita` | Daftar berita terpublikasi + pagination |
| 3 | Detail Berita | `/berita/{slug}` | Isi lengkap berita, gambar, tanggal terbit |
| 4 | Daftar Pengumuman | `/pengumuman` | Daftar pengumuman aktif + pagination |
| 5 | Detail Pengumuman | `/pengumuman/{slug}` | Isi lengkap pengumuman & tanggal |
| 6 | Program Studi | `/program-studi` | Daftar lengkap program studi, jenjang, akreditasi, deskripsi |
| 7 | Fasilitas | `/fasilitas` | Daftar lengkap fasilitas kampus beserta gambar & deskripsi |
| 8 | Layanan Bantuan Hukum | `/layanan-bantuan-hukum` | Daftar lengkap dari `legal_services` (deskripsi, syarat, jadwal, kontak) |
| 9 | Daftar & Pencarian Artikel Hukum | `/artikel-hukum` | Daftar `articles` terpublikasi, form pencarian kata kunci, pagination |
| 10 | Detail Artikel Hukum | `/artikel-hukum/{slug}` | Judul, penulis, kategori, tanggal, isi lengkap artikel |

### 7.2 Halaman Admin
| No | Nama Halaman | URL Path | Konten / Fitur Utama |
| :--- | :--- | :--- | :--- |
| 1 | Login Admin | `/admin/login` | Formulir login (`email`, `password`) |
| 2 | Dashboard Admin | `/admin` | Ringkasan statistik data & navigasi modul |
| 3 | Kelola Berita | `/admin/berita` (+ `/create`, `/{id}/edit`) | Tabel daftar + CRUD Berita |
| 4 | Kelola Pengumuman | `/admin/pengumuman` (+ `/create`, `/{id}/edit`) | Tabel daftar + CRUD Pengumuman |
| 5 | Kelola Program Studi | `/admin/program-studi` (+ `/create`, `/{id}/edit`) | Tabel daftar + CRUD Program Studi |
| 6 | Kelola Fasilitas | `/admin/fasilitas` (+ `/create`, `/{id}/edit`) | Tabel daftar + CRUD Fasilitas |
| 7 | Kelola Layanan Bantuan Hukum | `/admin/layanan-bantuan-hukum` (+ `/create`, `/{id}/edit`) | Tabel daftar + CRUD `legal_services` |
| 8 | Kelola Artikel Hukum | `/admin/artikel-hukum` (+ `/create`, `/{id}/edit`) | Tabel daftar + CRUD `articles` |

---

## 8. Kebutuhan Nonfungsional

### 8.1 Responsivitas & Antarmuka (UI/UX)
- **Mobile (`360 px`):** Tata letak 1 kolom yang rapi, menu navigasi menggunakan *hamburger drawer* berbasis Alpine.js, tabel admin mendukung *horizontal scroll* internal agar tidak merusak lebar halaman, serta **tidak ada horizontal overflow (`scrollWidth <= innerWidth`)**.
- **Desktop (`1366 px`):** Tata letak multi-kolom (grid) yang proporsional, navigasi header horizontal penuh, keterbacaan teks optimal (kontras warna memadai dan hierarki tipografi jelas).
- Seluruh komponen interaktif (menu mobile, modal konfirmasi hapus, alert dismiss) dibangun ringan dengan Tailwind CSS dan Alpine.js tanpa library JS berat tambahan.

### 8.2 Kompatibilitas Database (MySQL Lokal & PostgreSQL Supabase)
- Seluruh migrasi harus berhasil dieksekusi (`php artisan migrate:fresh`) tanpa error di **MySQL** maupun **PostgreSQL**.
- Query pencarian (seperti pencarian Artikel Hukum) wajib bersifat *case-insensitive* dan kompatibel di kedua mesin database (misalnya menggunakan ekspresi `LOWER(kolom) LIKE LOWER(?)` pada Eloquent, bukan operator spesifik seperti `ILIKE` saja yang hanya ada di PostgreSQL).
- Penulisan kondisi boolean wajib menggunakan tipe boolean Eloquent (`where('is_published', true)`), bukan integer mentah `1`/`0` yang berisiko di PostgreSQL.
- Pengurutan dan agregasi `GROUP BY` mematuhi mode ketat SQL (*strict mode* MySQL dan standar SQL PostgreSQL).

### 8.3 Kesiapan Deployment (Vercel & Supabase)
- Aplikasi bersifat *stateless* pada sisi server web Vercel:
  - Session dan cache tidak bergantung pada penyimpanan file lokal yang persisten antar-request (konfigurasi driver via `.env`, misalnya `database` atau `cookie` untuk session).
  - Asset frontend (Tailwind CSS & Alpine.js) dibundel melalui Vite (`npm run build`).
  - Media/gambar diunggah ke penyimpanan eksternal/objek atau menggunakan URL/asset publik yang kompatibel dengan lingkungan *serverless* Vercel (tidak mengandalkan writable local disk `storage/app/public` pada produksi Vercel).

### 8.4 Keamanan
- Autentikasi menggunakan hashing password standar Laravel (`Hash::make` / bcrypt).
- Seluruh form `POST`, `PUT`/`PATCH`, `DELETE` dilindungi token CSRF (`@csrf`).
- Output HTML di Blade menggunakan escaping default `{{ ... }}` untuk mencegah XSS.
- Rute `/admin/*` dilindungi middleware `auth`.
- Endpoint login dilengkapi *rate limiting* untuk mencegah *brute-force*.

### 8.5 Performa & SEO Dasar
- Halaman publik menggunakan eager loading atau query terindeks (`is_published`, `published_at`, `slug`, `is_active`) untuk mencegah masalah *N+1 query*.
- Setiap halaman publik memiliki tag `<title>` dan meta deskripsi yang relevan serta URL berbasis `slug`.

---

## 9. Kriteria Selesai yang Bisa Diuji (Testable Acceptance Criteria)

Suatu implementasi dinyatakan **Selesai (Done)** apabila seluruh skenario pengujian berikut lulus:

| ID | Kategori | Skenario Uji | Hasil yang Diharapkan |
| :--- | :--- | :--- | :--- |
| **AC-01** | **Beranda Publik** | Buka `/` sebagai pengunjung tanpa login. | Seluruh bagian tampil lengkap: Hero, Sambutan, Berita terbaru, Pengumuman terbaru, Visi-Misi, Program Studi, Fasilitas, Layanan Bantuan Hukum, dan Footer tanpa error HTTP (`200 OK`). |
| **AC-02** | **Layanan Bantuan Hukum** | Buka `/layanan-bantuan-hukum` dengan data aktif dan nonaktif di `legal_services`. | Hanya data `is_active = true` yang tampil beserta nama, deskripsi, persyaratan, jadwal, dan kontak. |
| **AC-03** | **Artikel Hukum — Daftar & Detail** | Buka `/artikel-hukum`, lalu klik salah satu artikel. | Daftar hanya menampilkan `is_published = true`; halaman detail `/artikel-hukum/{slug}` menampilkan judul, penulis, kategori, tanggal, dan isi lengkap (`200 OK`). Artikel `draft` mengembalikan `404`. |
| **AC-04** | **Artikel Hukum — Pencarian** | Masukkan kata kunci (huruf besar/kecil campuran) pada form pencarian di `/artikel-hukum`. | Sistem menampilkan artikel yang cocok secara *case-insensitive*; jika tidak ada kecocokan, tampil pesan "Artikel tidak ditemukan" tanpa error. |
| **AC-05** | **Berita, Pengumuman, Prodi, Fasilitas Publik** | Akses `/berita`, `/berita/{slug}`, `/pengumuman`, `/pengumuman/{slug}`, `/program-studi`, dan `/fasilitas`. | Seluruh halaman merespons `200 OK` dan hanya menampilkan data yang berstatus terpublikasi/aktif. |
| **AC-06** | **Proteksi Akses Admin** | Akses `/admin` dan `/admin/berita` tanpa login. | Pengguna otomatis diarahkan (*redirect*) ke `/admin/login`. |
| **AC-07** | **Login & Logout Admin** | Login di `/admin/login` dengan kredensial valid, lalu klik Logout. | Login valid mengarahkan ke `/admin`; kredensial salah menampilkan pesan error; Logout mengakhiri sesi dan akses ulang ke `/admin` kembali diarahkan ke `/admin/login`. |
| **AC-08** | **CRUD Admin Lengkap** | Login sebagai admin, lalu lakukan Tambah, Ubah, dan Hapus pada keenam modul (`news`, `announcements`, `study_programs`, `facilities`, `legal_services`, `articles`). | Setiap operasi tersimpan di database, perubahan langsung tercermin di halaman publik (sesuai status aktif/published), dan validasi form menolak input wajib yang kosong. |
| **AC-09** | **Responsivitas 360 px & 1366 px** | Uji seluruh halaman publik dan admin pada viewport lebar `360 px` dan `1366 px`. | Tidak ada elemen terpotong, teks tumpang tindih, atau *horizontal scroll* pada body halaman (`document.documentElement.scrollWidth <= window.innerWidth`). |
| **AC-10** | **Kompatibilitas MySQL & PostgreSQL** | Jalankan `php artisan migrate:fresh --seed` dan jalankan suite pengujian (termasuk pencarian artikel & CRUD admin) pada **MySQL lokal** dan **PostgreSQL (Supabase)**. | Migrasi, seeding, query pencarian *case-insensitive*, filter boolean, dan seluruh operasi CRUD berjalan sukses tanpa error SQL di kedua database. |

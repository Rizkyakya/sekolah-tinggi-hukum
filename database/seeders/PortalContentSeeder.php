<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Article;
use App\Models\Facility;
use App\Models\LegalService;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class PortalContentSeeder extends Seeder
{
    /**
     * Seed data contoh awal untuk seluruh modul portal secara idempotent.
     */
    public function run(): void
    {
        $adminId = User::where('email', 'admin@sth-nusantara.ac.id')->value('id');

        foreach ($this->studyPrograms() as $item) {
            StudyProgram::updateOrCreate(['slug' => $item['slug']], $item);
        }

        foreach ($this->facilities() as $item) {
            Facility::updateOrCreate(['slug' => $item['slug']], $item);
        }

        foreach ($this->legalServices() as $item) {
            LegalService::updateOrCreate(['slug' => $item['slug']], $item);
        }

        foreach ($this->news($adminId) as $item) {
            News::updateOrCreate(['slug' => $item['slug']], $item);
        }

        foreach ($this->announcements($adminId) as $item) {
            Announcement::updateOrCreate(['slug' => $item['slug']], $item);
        }

        foreach ($this->articles($adminId) as $item) {
            Article::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }

    private function studyPrograms(): array
    {
        return [
            [
                'name' => 'Sarjana Ilmu Hukum',
                'slug' => 'sarjana-ilmu-hukum',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Program Sarjana Hukum (S.H.) selama 8 semester yang membekali mahasiswa dengan fondasi hukum pidana, perdata, tata negara, serta praktik peradilan semu dan magang di lembaga peradilan.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Magister Ilmu Hukum',
                'slug' => 'magister-ilmu-hukum',
                'degree' => 'S2',
                'accreditation' => 'Unggul',
                'description' => 'Program Magister Hukum (M.H.) selama 4 semester dengan konsentrasi Hukum Bisnis, Hukum Pidana Korporasi, dan Kebijakan Publik bagi praktisi dan akademisi.',
                'sort_order' => 2,
                'is_active' => true,
            ],
        ];
    }

    private function facilities(): array
    {
        return [
            [
                'name' => 'Ruang Peradilan Semu (Moot Court)',
                'slug' => 'ruang-peradilan-semu',
                'description' => 'Dirancang menyerupai ruang sidang pengadilan negeri lengkap dengan meja majelis hakim, kursi jaksa, penasihat hukum, serta sistem audio-visual.',
                'image_path' => '/images/facility_moot_court.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Perpustakaan Hukum & Pusat Jurnal',
                'slug' => 'perpustakaan-hukum',
                'description' => 'Menyediakan ribuan koleksi buku teks hukum, himpunan yurisprudensi, lembaran negara, serta akses basis data jurnal hukum nasional dan internasional.',
                'image_path' => '/images/facility_law_library.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Klinik Bantuan Hukum Kampus',
                'slug' => 'klinik-bantuan-hukum',
                'description' => 'Ruang konsultasi hukum privat yang nyaman dan profesional bagi dosen pembimbing, mahasiswa paralegal, dan masyarakat pencari keadilan.',
                'image_path' => '/images/facility_legal_aid.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];
    }

    private function legalServices(): array
    {
        return [
            [
                'name' => 'Konsultasi Hukum Pidana & Perdata',
                'slug' => 'konsultasi-hukum-pidana-perdata',
                'description' => 'Layanan nasihat hukum langsung terkait sengketa keluarga, ketenagakerjaan, pertanahan, maupun perkara pidana ringan.',
                'requirements' => 'Membawa fotokopi KTP dan dokumen pendukung terkait permasalahan hukum yang dihadapi.',
                'schedule' => 'Senin – Jumat, 09.00 – 15.00 WIB',
                'contact_info' => '(021) 555-0192 • Ruang Klinik Hukum Lt. 1',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Pendampingan Litigasi Pro Bono',
                'slug' => 'pendampingan-litigasi-pro-bono',
                'description' => 'Pendampingan penyusunan gugatan, jawaban, dan pembelaan di pengadilan bagi pemohon yang memenuhi syarat tidak mampu.',
                'requirements' => 'Fotokopi KTP, Kartu Keluarga, dan Surat Keterangan Tidak Mampu (SKTM) dari kelurahan setempat.',
                'schedule' => 'Senin – Kamis, 10.00 – 14.00 WIB',
                'contact_info' => '(021) 555-0193 • Klinik Bantuan Hukum',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Penyuluhan & Mediasi Masyarakat',
                'slug' => 'penyuluhan-dan-mediasi',
                'description' => 'Program edukasi kesadaran hukum bagi warga, karang taruna, dan UMKM serta fasilitasi mediasi sengketa secara damai.',
                'requirements' => 'Surat permohonan resmi dari perwakilan komunitas, RT/RW, atau organisasi masyarakat.',
                'schedule' => 'Sesuai Perjanjian (Sabtu tersedia)',
                'contact_info' => '(021) 555-0194 • Sekretariat Pengabdian',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];
    }

    private function news(?int $adminId): array
    {
        return [
            [
                'user_id' => $adminId,
                'title' => 'Seminar Nasional Implementasi KUHP Baru dalam Praktik Peradilan',
                'slug' => 'seminar-nasional-kuhp-baru',
                'excerpt' => 'Pakar hukum pidana dan hakim agung membahas kesiapan aparat penegak hukum menghadapi berlakunya kodifikasi pidana nasional.',
                'content' => "Sekolah Tinggi Hukum Nusantara sukses menyelenggarakan Seminar Nasional bertajuk Implementasi KUHP Baru dalam Praktik Peradilan di Aula Utama Kampus.\n\nKegiatan ini dihadiri lebih dari 300 peserta dari kalangan akademisi, hakim, jaksa, advokat, dan mahasiswa ilmu hukum. Para narasumber menekankan pentingnya pemahaman paradigma keadilan restoratif dan korektif agar penerapan pasal-pasal baru berjalan selaras dengan perlindungan hak asasi manusia.",
                'image_path' => '/images/news_seminar_kuhp.jpg',
                'is_published' => true,
                'published_at' => '2026-12-22 10:00:00',
            ],
            [
                'user_id' => $adminId,
                'title' => 'Delegasi Peradilan Semu Raih Piala Bergilir Kompetisi Nasional',
                'slug' => 'delegasi-moot-court-juara-nasional',
                'excerpt' => 'Tim mahasiswa S1 Ilmu Hukum berhasil meraih penghargaan Berkas Terbaik dan Penasihat Hukum Terbaik di Jakarta.',
                'content' => "Tim Delegasi Peradilan Semu (Moot Court) Sekolah Tinggi Hukum Nusantara kembali menorehkan prestasi membanggakan pada ajang Kompetisi Peradilan Semu Tingkat Nasional.\n\nMelalui persiapan intensif selama empat bulan di Ruang Peradilan Semu kampus, delegasi berhasil menyisihkan 24 perguruan tinggi hukum lainnya dan membawa pulang Piala Bergilir serta kategori Berkas Terbaik.",
                'image_path' => '/images/news_moot_victory.jpg',
                'is_published' => true,
                'published_at' => '2026-12-18 14:30:00',
            ],
            [
                'user_id' => $adminId,
                'title' => 'Kerja Sama Perpustakaan Hukum Digital dengan Mahkamah Agung RI',
                'slug' => 'kerja-sama-perpustakaan-hukum-digital',
                'excerpt' => 'Mahasiswa dan dosen kini memperoleh akses terintegrasi ke ribuan putusan yurisprudensi dan literatur hukum terkini.',
                'content' => "Sekolah Tinggi Hukum Nusantara resmi menandatangani nota kesepahaman integrasi repositori putusan dan literatur hukum digital.\n\nFasilitas baru ini mempermudah mahasiswa S1 dan S2 dalam menyusun tugas akhir, penelitian hukum normatif, serta kajian yurisprudensi secara cepat dan akurat.",
                'image_path' => '/images/news_mou.jpg',
                'is_published' => true,
                'published_at' => '2026-12-10 09:00:00',
            ],
        ];
    }

    private function announcements(?int $adminId): array
    {
        return [
            [
                'user_id' => $adminId,
                'title' => 'Jadwal Ujian Akhir Semester (UAS) Ganjil Tahun Akademik 2026/2027',
                'slug' => 'jadwal-uas-ganjil-2026',
                'content' => "Diberitahukan kepada seluruh mahasiswa Program Studi Sarjana Ilmu Hukum (S1) dan Magister Ilmu Hukum (S2) bahwa Ujian Akhir Semester (UAS) Ganjil akan dilaksanakan pada tanggal 11–22 Januari 2027.\n\nMahasiswa wajib mencetak Kartu Ujian melalui bagian Akademik paling lambat tiga hari sebelum ujian berlangsung dan hadir 15 menit sebelum jadwal dimulai.",
                'is_published' => true,
                'published_at' => '2026-12-23 08:00:00',
                'expired_at' => '2027-01-31 23:59:59',
            ],
            [
                'user_id' => $adminId,
                'title' => 'Pendaftaran Magang Klinik Bantuan Hukum Gelombang II Dibuka',
                'slug' => 'pendaftaran-magang-lbh-gelombang-2',
                'content' => "Klinik Bantuan Hukum Sekolah Tinggi Hukum Nusantara membuka kesempatan bagi mahasiswa semester 5 ke atas untuk mengikuti program magang paralegal gelombang II.\n\nBerkas pendaftaran meliputi transkrip nilai sementara dan surat rekomendasi dosen wali yang diserahkan ke Sekretariat Klinik Hukum Lt. 1.",
                'is_published' => true,
                'published_at' => '2026-12-20 09:00:00',
                'expired_at' => '2027-01-15 17:00:00',
            ],
            [
                'user_id' => $adminId,
                'title' => 'Pengumuman Libur Hari Raya Natal dan Tahun Baru 2027',
                'slug' => 'libur-natal-dan-tahun-baru-2027',
                'content' => "Sesuai kalender akademik dan ketetapan pemerintah, kegiatan perkuliahan dan layanan administrasi kampus diliburkan pada tanggal 25 Desember 2026 hingga 1 Januari 2027.\n\nSeluruh layanan akademik akan aktif kembali pada hari Senin, 4 Januari 2027 pukul 08.00 WIB.",
                'is_published' => true,
                'published_at' => '2026-12-19 08:00:00',
                'expired_at' => '2027-01-05 17:00:00',
            ],
            [
                'user_id' => $adminId,
                'title' => 'Pembayaran SPP dan Registrasi Ulang Semester Genap 2026/2027',
                'slug' => 'registrasi-ulang-semester-genap',
                'content' => "Masa pembayaran SPP dan pengisian Kartu Rencana Studi (KRS) Semester Genap dibuka mulai 25 Januari hingga 6 Februari 2027.\n\nInformasi lebih lanjut dapat menghubungi Bagian Keuangan Akademik pada jam kerja.",
                'is_published' => true,
                'published_at' => '2026-12-15 08:00:00',
                'expired_at' => '2027-02-10 17:00:00',
            ],
        ];
    }

    private function articles(?int $adminId): array
    {
        return [
            [
                'user_id' => $adminId,
                'title' => 'Penerapan Asas Keadilan Restoratif dalam Sistem Pemidanaan Nasional',
                'slug' => 'penerapan-asas-keadilan-restoratif',
                'category' => 'Hukum Pidana',
                'author_name' => 'Dr. Budi Santoso, S.H., M.H.',
                'excerpt' => 'Analisis pergeseran paradigma pemidanaan dari pembalasan menuju pemulihan hak korban dalam pembaruan hukum pidana Indonesia.',
                'content' => "Perkembangan hukum pidana modern menunjukkan pergeseran signifikan dari paradigma keadilan retributif yang semata-mata menitikberatkan pada penghukuman pelaku, menuju keadilan restoratif (restorative justice) yang menempatkan pemulihan hak korban sebagai tujuan utama.\n\nDalam konteks pembaruan hukum pidana di Indonesia, pengakuan terhadap penyelesaian perkara di luar pengadilan untuk tindak pidana tertentu memberikan ruang bagi terciptanya harmoni sosial tanpa mengabaikan kepastian hukum.\n\nMeski demikian, penerapan keadilan restoratif wajib memenuhi syarat formil dan materiil yang ketat: tidak menimbulkan keresahan masyarakat, bukan merupakan pengulangan tindak pidana, serta adanya kesepakatan sukarela tanpa paksaan dari pihak korban maupun pelaku.",
                'image_path' => '/images/article_constitution.jpg',
                'is_published' => true,
                'published_at' => '2026-12-21 10:00:00',
            ],
            [
                'user_id' => $adminId,
                'title' => 'Kekuatan Pembuktian Akta Elektronik dalam Sengketa Perdata Bisnis',
                'slug' => 'kekuatan-pembuktian-akta-elektronik',
                'category' => 'Hukum Perdata',
                'author_name' => 'Prof. Dr. Ratna Wijaya, S.H., LL.M.',
                'excerpt' => 'Menelaah kedudukan kontrak elektronik dan tanda tangan digital tersertifikasi di hadapan majelis hakim perdata.',
                'content' => "Transformasi digital dalam transaksi bisnis menuntut kepastian hukum mengenai keabsahan kontrak elektronik dan tanda tangan digital.\n\nBerdasarkan kerangka peraturan perundang-undangan informasi dan transaksi elektronik, dokumen elektronik merupakan alat bukti hukum yang sah sepanjang sistem elektroniknya dapat dijamin keutuhan dan keautentikannya.\n\nPara pelaku usaha dianjurkan menggunakan penyelenggara sertifikasi elektronik terdaftar agar kekuatan pembuktiannya setara dengan akta tertulis di muka persidangan.",
                'image_path' => '/images/facility_law_library.jpg',
                'is_published' => true,
                'published_at' => '2026-12-16 11:00:00',
            ],
            [
                'user_id' => $adminId,
                'title' => 'Prinsip Good Governance dalam Pengujian Keputusan Tata Usaha Negara',
                'slug' => 'good-governance-keputusan-tun',
                'category' => 'Hukum Tata Negara',
                'author_name' => 'Hendra Kusuma, S.H., M.H.',
                'excerpt' => 'Mengukur batas kewenangan diskresi pejabat publik melalui asas-asas umum pemerintahan yang baik (AUPB).',
                'content' => "Asas-Asas Umum Pemerintahan yang Baik (AUPB) berfungsi sebagai tolok ukur penting bagi hakim Peradilan Tata Usaha Negara dalam menguji keabsahan keputusan administrasi pejabat publik.\n\nPenggunaan diskresi tetap sah sepanjang bertujuan menyelenggarakan kepentingan umum, tidak melampaui wewenang, dan tidak mengandung penyalahgunaan wewenang.\n\nTransparansi serta partisipasi publik menjadi instrumen pencegahan sengketa tata usaha negara yang efektif.",
                'image_path' => '/images/article_tata_negara.jpg',
                'is_published' => true,
                'published_at' => '2026-12-12 09:30:00',
            ],
        ];
    }
}

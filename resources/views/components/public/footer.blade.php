<footer class="bg-primary text-on-primary border-t border-primary-hover">
    <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop py-section">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
            <div class="md:col-span-5 flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <div class="w-9 h-9 rounded bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">balance</span>
                    </div>
                    <span class="font-headline text-title-lg font-bold text-on-primary">Sekolah Tinggi Hukum Nusantara</span>
                </div>
                <p class="font-body text-body-sm text-primary-container max-w-sm">
                    Jl. Rasuna Said Kav. 42, Kuningan, Jakarta Selatan 12940, DKI Jakarta, Indonesia.
                </p>
                <div class="flex flex-col gap-gutter-xs font-body text-body-sm text-primary-container tabular-nums">
                    <span>Email: info@sth-nusantara.ac.id</span>
                    <span>Telepon: (021) 555-0188</span>
                </div>
            </div>

            <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                <h3 class="font-label text-label-lg font-semibold text-secondary">Tautan Akademik</h3>
                <ul class="flex flex-col gap-gutter-xs">
                    <li><a href="{{ route('study-programs.index') }}" class="font-body text-body-sm text-primary-container hover:text-on-primary">Program Studi S1 &amp; S2</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="font-body text-body-sm text-primary-container hover:text-on-primary">Fasilitas Kampus</a></li>
                    <li><a href="{{ route('articles.index') }}" class="font-body text-body-sm text-primary-container hover:text-on-primary">Artikel &amp; Jurnal Hukum</a></li>
                    <li><a href="{{ route('legal-services.index') }}" class="font-body text-body-sm text-primary-container hover:text-on-primary">Klinik Bantuan Hukum</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 flex flex-col gap-gutter-sm">
                <h3 class="font-label text-label-lg font-semibold text-secondary">Informasi &amp; Media</h3>
                <ul class="flex flex-col gap-gutter-xs">
                    <li><a href="{{ route('news.index') }}" class="font-body text-body-sm text-primary-container hover:text-on-primary">Berita Kampus</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="font-body text-body-sm text-primary-container hover:text-on-primary">Pengumuman Resmi</a></li>
                    <li><a href="{{ url('/admin/login') }}" class="font-body text-body-sm text-primary-container hover:text-on-primary">Portal Admin</a></li>
                </ul>
                <div class="flex items-center gap-gutter-sm pt-gutter-sm">
                    <a href="{{ route('home') }}" aria-label="Website Resmi" class="w-9 h-9 rounded bg-primary-hover text-on-primary flex items-center justify-center hover:bg-secondary hover:text-on-secondary transition-colors duration-150">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">language</span>
                    </a>
                    <a href="mailto:info@sth-nusantara.ac.id" aria-label="Email Resmi" class="w-9 h-9 rounded bg-primary-hover text-on-primary flex items-center justify-center hover:bg-secondary hover:text-on-secondary transition-colors duration-150">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span>
                    </a>
                    <a href="{{ route('legal-services.index') }}" aria-label="Lokasi Kampus" class="w-9 h-9 rounded bg-primary-hover text-on-primary flex items-center justify-center hover:bg-secondary hover:text-on-secondary transition-colors duration-150">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">location_on</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-gutter-xl pt-gutter-lg border-t border-primary-hover flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
            <p class="font-body text-body-sm text-primary-container">
                © {{ date('Y') }} Sekolah Tinggi Hukum Nusantara. Hak Cipta Dilindungi Undang-Undang.
            </p>
        </div>
    </div>
</footer>

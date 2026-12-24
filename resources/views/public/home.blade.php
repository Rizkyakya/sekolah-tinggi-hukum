@extends('layouts.public')

@section('title', 'Beranda — Portal Sekolah Tinggi Hukum')

@section('content')
    <!-- 1. Hero Section -->
    <section class="relative bg-primary text-on-primary overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary-hover to-primary opacity-95"></div>

        <div class="relative max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop py-section lg:py-24">
            <div class="max-w-3xl flex flex-col gap-gutter-lg">
                <div class="inline-flex items-center self-start">
                    <x-public.badge variant="gold" icon="verified">
                        Institusi Terakreditasi Unggul BAN-PT
                    </x-public.badge>
                </div>

                <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold text-on-primary text-balance">
                    Menegakkan Keadilan Melalui Pendidikan Hukum Berintegritas
                </h1>

                <p class="font-body text-body-md md:text-body-lg text-primary-container max-w-prose text-pretty">
                    Sekolah Tinggi Hukum Nusantara membina calon yuris, akademisi, dan praktisi hukum yang kritis terhadap pembaruan hukum nasional serta berpihak pada keadilan masyarakat.
                </p>

                <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
                    <a href="{{ route('study-programs.index') }}"
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-secondary text-on-secondary font-label text-label-lg font-semibold hover:opacity-90 transition-opacity duration-150">
                        <span>Lihat Program Studi</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('legal-services.index') }}"
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded border border-secondary text-secondary font-label text-label-lg font-semibold hover:bg-primary-hover transition-colors duration-150">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">balance</span>
                        <span>Layanan Bantuan Hukum</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Sambutan Pimpinan -->
    <section id="sambutan" class="py-section-lg bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-4">
                    <div class="rounded-xl overflow-hidden border border-outline-variant shadow-sm bg-surface-container-low">
                        <div class="aspect-[4/5] bg-gradient-to-br from-primary to-primary-hover flex flex-col items-center justify-center p-gutter-lg text-center gap-gutter-md">
                            <div class="w-24 h-24 rounded-full bg-secondary/20 border-2 border-secondary flex items-center justify-center text-secondary">
                                <span class="material-symbols-outlined text-[48px]" aria-hidden="true">person</span>
                            </div>
                            <div class="flex flex-col gap-gutter-xs">
                                <span class="font-headline text-title-lg font-bold text-on-primary">Prof. Dr. H. Ahmad Darmawan, S.H., M.H.</span>
                                <span class="font-label text-label-md font-semibold text-secondary">Ketua Sekolah Tinggi Hukum Nusantara</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                    <div class="inline-flex items-center gap-gutter-sm text-primary">
                        <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">format_quote</span>
                        <span class="font-label text-label-md font-semibold uppercase tracking-wider text-on-surface-variant">Sambutan Pimpinan</span>
                    </div>

                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg font-bold text-on-surface text-balance">
                        Mencetak Sarjana Hukum yang Cakap Secara Akademik dan Beretika Profesi
                    </h2>

                    <p class="font-body text-body-md md:text-body-lg text-on-surface-variant text-pretty">
                        Selamat datang di Portal Resmi Sekolah Tinggi Hukum Nusantara. Di tengah dinamika hukum nasional dan globalisasi ekonomi digital, pendidikan tinggi hukum dituntut tidak hanya mengajarkan teks peraturan perundang-undangan, tetapi juga menanamkan kepekaan nurani terhadap keadilan substantif.
                    </p>

                    <p class="font-body text-body-md text-on-surface-variant text-pretty">
                        Melalui kurikulum berbasis praktik peradilan semu, riset hukum empiris, serta pengabdian nyata melalui Klinik Bantuan Hukum gratis bagi masyarakat, kami berkomitmen melahirkan lulusan yang siap berkontribusi di lembaga peradilan, pemerintahan, maupun dunia advokasi.
                    </p>

                    <div class="pt-gutter-sm border-t border-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
                        <div>
                            <p class="font-headline text-title-md font-bold text-on-surface">Prof. Dr. H. Ahmad Darmawan, S.H., M.H.</p>
                            <p class="font-body text-body-sm text-on-surface-variant">Ketua Sekolah Tinggi Hukum Nusantara</p>
                        </div>
                        <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-primary hover:underline">
                            <span>Baca Kajian &amp; Artikel Hukum</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Visi & Misi -->
    <section class="py-section-lg bg-surface">
        <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
                <!-- Visi -->
                <div class="lg:col-span-5 bg-primary text-on-primary rounded-lg p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-md">
                        <div class="inline-flex items-center gap-gutter-sm text-secondary">
                            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">visibility</span>
                            <span class="font-label text-label-lg font-semibold text-secondary">Visi Institusi</span>
                        </div>
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg font-bold text-on-primary text-balance">
                            Menjadi Pusat Unggulan Pendidikan dan Riset Hukum yang Berintegritas pada Tahun 2030
                        </h2>
                    </div>
                    <p class="font-body text-body-md text-primary-container text-pretty">
                        Berlandaskan nilai keadilan substantif, profesionalisme advokasi, dan pengabdian nyata kepada masyarakat Indonesia.
                    </p>
                </div>

                <!-- Misi -->
                <div class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-[24px] text-primary" aria-hidden="true">fact_check</span>
                        <h2 class="font-headline text-headline-md font-bold text-on-surface">Misi Utama</h2>
                    </div>
                    <ol class="flex flex-col gap-gutter-md">
                        <li class="flex items-start gap-gutter-md">
                            <span class="w-7 h-7 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md font-semibold flex items-center justify-center shrink-0 tabular-nums">1</span>
                            <p class="font-body text-body-md text-on-surface">Menyelenggarakan pendidikan tinggi ilmu hukum yang adaptif terhadap perkembangan hukum nasional dan internasional.</p>
                        </li>
                        <li class="flex items-start gap-gutter-md">
                            <span class="w-7 h-7 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md font-semibold flex items-center justify-center shrink-0 tabular-nums">2</span>
                            <p class="font-body text-body-md text-on-surface">Mengembangkan penelitian hukum empiris dan normatif yang memberikan kontribusi nyata bagi pembaruan regulasi.</p>
                        </li>
                        <li class="flex items-start gap-gutter-md">
                            <span class="w-7 h-7 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md font-semibold flex items-center justify-center shrink-0 tabular-nums">3</span>
                            <p class="font-body text-body-md text-on-surface">Menyelenggarakan layanan bantuan hukum gratis dan penyuluhan kesadaran hukum bagi masyarakat luas melalui Klinik Bantuan Hukum.</p>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Program Studi (Study Programs Summary) -->
    <section class="py-section-lg bg-surface-container-lowest border-y border-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg font-bold text-on-surface">Program Studi</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Pilihan jenjang pendidikan akademik hukum yang terakreditasi nasional.</p>
                </div>
                <a href="{{ route('study-programs.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-primary hover:underline">
                    <span>Lihat Semua Program</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach ($studyPrograms as $program)
                    <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-xl shadow-sm flex flex-col justify-between gap-gutter-lg">
                        <div class="flex flex-col gap-gutter-md">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <x-public.badge variant="primary">{{ $program['degree'] }}</x-public.badge>
                                <x-public.badge variant="gold">Akreditasi {{ $program['accreditation'] }}</x-public.badge>
                            </div>
                            <header class="flex flex-col gap-gutter-xs">
                                <h3 class="font-headline text-headline-md font-bold text-on-surface">{{ $program->name }}</h3>
                            </header>
                            <p class="font-body text-body-md text-on-surface-variant text-pretty">
                                {{ $program['description'] }}
                            </p>
                        </div>
                        <footer class="pt-gutter-md border-t border-outline-variant flex items-center justify-between">
                            <a href="{{ route('study-programs.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-primary hover:underline">
                                <span>Selengkapnya</span>
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                            </a>
                        </footer>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. Fasilitas Kampus -->
    <section class="py-section-lg bg-surface">
        <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg font-bold text-on-surface">Fasilitas Kampus</h2>
                    <p class="font-body text-body-md text-on-surface-variant">Sarana penunjang praktik peradilan, riset hukum, dan layanan masyarakat.</p>
                </div>
                <a href="{{ route('facilities.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-primary hover:underline">
                    <span>Lihat Semua Fasilitas</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-sm flex flex-col">
                        <x-public.media-box :src="$facility->image_path" :alt="$facility->name" icon="apartment" class="w-full h-44" />
                        <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                            <h3 class="font-headline text-title-lg font-bold text-on-surface">{{ $facility['name'] }}</h3>
                            <p class="font-body text-body-sm text-on-surface-variant text-pretty">
                                {{ $facility['description'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 6. Berita & Pengumuman Terbaru -->
    <section class="py-section-lg bg-surface-container-lowest border-y border-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
                <!-- Left: Berita Terbaru (7 cols) -->
                <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                    <div class="flex items-center justify-between gap-gutter-md">
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg font-bold text-on-surface">Berita Terbaru</h2>
                        <a href="{{ route('news.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-primary hover:underline">
                            <span>Semua Berita</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg items-stretch">
                        @foreach ($latestNews as $item)
                            <a href="{{ route('news.show', $item['slug']) }}"
                               class="h-full bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-sm hover:border-primary transition-colors duration-150 flex flex-col">
                                <x-public.media-box :src="$item['image_path']" :alt="$item['title']" icon="newspaper" class="w-full h-44" />
                                <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                                    <span class="font-label text-label-md font-semibold text-on-surface-variant tabular-nums">{{ $item->published_at?->format('d M Y') ?? '-' }}</span>
                                    <h3 class="font-headline text-title-lg font-bold text-on-surface">{{ $item->title }}</h3>
                                    <p class="font-body text-body-sm text-on-surface-variant text-pretty">
                                        {{ $item['excerpt'] }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Right: Pengumuman Terbaru (5 cols) -->
                <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                    <div class="flex items-center justify-between gap-gutter-md">
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg font-bold text-on-surface">Pengumuman</h2>
                        <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-primary hover:underline">
                            <span>Lihat Semua</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>

                    <div class="bg-surface border border-outline-variant rounded-lg divide-y divide-outline-variant">
                        @foreach ($latestAnnouncements as $announcement)
                            <a href="{{ route('announcements.show', $announcement['slug']) }}"
                               class="p-gutter-md flex items-start gap-gutter-md hover:bg-surface-container-low transition-colors duration-150">
                                <div class="w-10 h-10 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">campaign</span>
                                </div>
                                <div class="flex flex-col gap-gutter-xs min-w-0">
                                    <span class="font-label text-label-md font-semibold text-on-surface-variant tabular-nums">{{ $announcement->published_at?->format('d M Y') ?? '-' }}</span>
                                    <h3 class="font-title text-title-md font-semibold text-on-surface leading-snug">{{ $announcement->title }}</h3>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Layanan Bantuan Hukum (Legal Aid Highlight) -->
    <section class="py-section-lg bg-surface">
        <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop flex flex-col gap-gutter-xl">
            <div class="bg-primary text-on-primary rounded-xl p-gutter-xl flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-sm max-w-2xl">
                    <div class="inline-flex items-center gap-gutter-sm text-secondary">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">balance</span>
                        <span class="font-label text-label-md font-semibold text-secondary uppercase tracking-wider">Pengabdian Masyarakat</span>
                    </div>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg font-bold text-on-primary">Layanan Bantuan Hukum Gratis</h2>
                    <p class="font-body text-body-md text-primary-container text-pretty">
                        Klinik Bantuan Hukum Sekolah Tinggi Hukum Nusantara menyediakan konsultasi dan pendampingan hukum cuma-cuma bagi masyarakat kurang mampu yang membutuhkan akses keadilan.
                    </p>
                </div>
                <div class="shrink-0 flex flex-wrap items-center gap-gutter-sm">
                    <a href="{{ route('legal-services.index') }}"
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-secondary text-on-secondary font-label text-label-lg font-semibold hover:opacity-90 transition-opacity duration-150">
                        <span>Ajukan Konsultasi Hukum</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($legalServices as $service)
                    <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-sm">
                            <h3 class="font-headline text-title-lg font-bold text-on-surface">{{ $service['name'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $service['description'] }}</p>
                        </div>
                        <div class="pt-gutter-sm border-t border-outline-variant flex flex-col gap-gutter-xs text-on-surface-variant">
                            <div class="flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">schedule</span>
                                <span class="font-body text-body-sm tabular-nums">{{ $service['schedule'] }}</span>
                            </div>
                            <div class="flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">call</span>
                                <span class="font-body text-body-sm tabular-nums">{{ $service['contact_info'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection

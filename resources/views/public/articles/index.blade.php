@extends('layouts.public')

@section('title', 'Artikel Hukum — Portal Sekolah Tinggi Hukum')

@section('content')
    <x-public.page-header
        title="Artikel &amp; Kajian Hukum"
        description="Kumpulan tulisan ilmiah, opini hukum, dan analisis putusan pengadilan oleh dosen dan peneliti Sekolah Tinggi Hukum Nusantara."
        :breadcrumb="[['label' => 'Artikel Hukum']]"
    />

    <section class="py-section-lg">
        <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop flex flex-col gap-gutter-xl">
            <!-- Search Bar -->
            <form method="GET" action="{{ route('articles.index') }}" class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined text-[20px] text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                    <input type="text"
                           name="q"
                           value="{{ $keyword }}"
                           placeholder="Cari judul, topik, atau isi artikel hukum..."
                           aria-label="Cari artikel hukum"
                           class="w-full pl-10 pr-4 py-2.5 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:outline-none focus:border-primary">
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg font-semibold hover:bg-primary-hover transition-colors duration-150">
                        <span>Cari</span>
                    </button>
                    @if ($keyword !== '')
                        <a href="{{ route('articles.index') }}"
                           class="inline-flex items-center justify-center px-gutter-md py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-label text-label-lg font-semibold hover:bg-surface-container-low transition-colors duration-150">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if ($keyword !== '')
                <p class="font-body text-body-sm text-on-surface-variant">
                    Menampilkan hasil pencarian untuk: <strong class="text-on-surface">"{{ $keyword }}"</strong> ({{ $articles->total() }} artikel ditemukan)
                </p>
            @endif

            <!-- Articles Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($articles as $article)
                    <a href="{{ route('articles.show', $article->slug) }}"
                       class="h-full bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-sm hover:border-primary transition-colors duration-150 flex flex-col justify-between">
                        <div>
                            <x-public.media-box :src="$article->image_path" :alt="$article->title" icon="menu_book" class="w-full h-44" />
                            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <x-public.badge variant="gold">{{ $article->category ?? 'Umum' }}</x-public.badge>
                                    <span class="font-label text-label-md font-semibold text-on-surface-variant tabular-nums">{{ $article->published_at?->format('d M Y') ?? '-' }}</span>
                                </div>
                                <h2 class="font-headline text-title-lg font-bold text-on-surface">{{ $article->title }}</h2>
                                <p class="font-body text-body-sm text-on-surface-variant text-pretty">{{ $article->excerpt }}</p>
                            </div>
                        </div>
                        <div class="px-gutter-lg py-gutter-md border-t border-outline-variant flex items-center gap-gutter-xs text-on-surface-variant">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">person</span>
                            <span class="font-label text-label-md font-semibold">{{ $article->author_name }}</span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
                        <span class="material-symbols-outlined text-[40px] text-on-surface-variant" aria-hidden="true">search_off</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <h2 class="font-headline text-title-lg font-bold text-on-surface">Artikel tidak ditemukan</h2>
                            <p class="font-body text-body-md text-on-surface-variant">
                                Tidak ada artikel hukum yang cocok dengan kata kunci yang Anda masukkan.
                            </p>
                        </div>
                        @if ($keyword !== '')
                            <a href="{{ route('articles.index') }}"
                               class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg font-semibold hover:bg-primary-hover transition-colors duration-150">
                                Tampilkan Semua Artikel
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            @if ($articles->hasPages())
                <div class="pt-gutter-md">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection

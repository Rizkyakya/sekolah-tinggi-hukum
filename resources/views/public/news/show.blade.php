@extends('layouts.public')

@section('title', $news['title'] . ' — Portal Sekolah Tinggi Hukum')

@section('content')
    <div class="py-section-lg">
        <article class="max-w-3xl mx-auto px-page-margin md:px-gutter-lg flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-gutter-xs font-label text-label-md font-semibold text-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <a href="{{ route('news.index') }}" class="hover:text-primary">Berita</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-on-surface">Detail Berita</span>
            </nav>

            <header class="flex flex-col gap-gutter-md">
                <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold text-on-surface text-balance">
                    {{ $news['title'] }}
                </h1>
                <div class="flex flex-wrap items-center gap-gutter-md text-on-surface-variant pb-gutter-md border-b border-outline-variant">
                    <div class="inline-flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
                        <span class="font-label text-label-md font-semibold">{{ $news->user?->name ?? 'Humas STH Nusantara' }}</span>
                    </div>
                    <div class="inline-flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_today</span>
                        <span class="font-label text-label-md font-semibold tabular-nums">{{ $news->published_at?->format('d M Y') ?? '-' }}</span>
                    </div>
                </div>
            </header>

            <x-public.media-box :src="$news['image_path']" :alt="$news['title']" icon="newspaper" class="w-full h-64 md:h-80 rounded-lg border border-outline-variant" />

            <div class="flex flex-col gap-gutter-md text-on-surface">
                @foreach (explode("\n\n", $news['content']) as $paragraph)
                    <p class="font-body text-body-lg text-pretty">{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="pt-gutter-lg border-t border-outline-variant">
                <a href="{{ route('news.index') }}"
                   class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded border border-outline bg-surface-container-lowest text-on-surface font-label text-label-lg font-semibold hover:bg-surface-container-low transition-colors duration-150">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Berita</span>
                </a>
            </div>
        </article>
    </div>
@endsection

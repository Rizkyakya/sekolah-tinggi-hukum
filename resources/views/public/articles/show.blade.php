@extends('layouts.public')

@section('title', $article['title'] . ' — Portal Sekolah Tinggi Hukum')

@section('content')
    <div class="py-section-lg">
        <article class="max-w-3xl mx-auto px-page-margin md:px-gutter-lg flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-gutter-xs font-label text-label-md font-semibold text-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <a href="{{ route('articles.index') }}" class="hover:text-primary">Artikel Hukum</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-on-surface">Detail Artikel</span>
            </nav>

            <header class="flex flex-col gap-gutter-md">
                <x-public.badge variant="gold" class="self-start">{{ $article['category'] }}</x-public.badge>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold text-on-surface text-balance">
                    {{ $article['title'] }}
                </h1>
                <div class="flex flex-wrap items-center gap-gutter-md text-on-surface-variant pb-gutter-md border-b border-outline-variant">
                    <div class="inline-flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
                        <span class="font-label text-label-md font-semibold">{{ $article['author_name'] }}</span>
                    </div>
                    <div class="inline-flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_today</span>
                        <span class="font-label text-label-md font-semibold tabular-nums">{{ $article->published_at?->format('d M Y') ?? '-' }}</span>
                    </div>
                </div>
            </header>

            <x-public.media-box :src="$article['image_path']" :alt="$article['title']" icon="menu_book" class="w-full h-64 md:h-80 rounded-lg border border-outline-variant" />

            <div class="flex flex-col gap-gutter-md text-on-surface">
                @foreach (explode("\n\n", $article['content']) as $paragraph)
                    <p class="font-body text-body-lg text-pretty">{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="pt-gutter-lg border-t border-outline-variant flex flex-col gap-gutter-lg">
                <div>
                    <a href="{{ route('articles.index') }}"
                       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded border border-outline bg-surface-container-lowest text-on-surface font-label text-label-lg font-semibold hover:bg-surface-container-low transition-colors duration-150">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Daftar Artikel</span>
                    </a>
                </div>

                @if (count($relatedArticles) > 0)
                    <div class="flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-md font-bold text-on-surface">Artikel Terkait</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                            @foreach ($relatedArticles as $related)
                                <a href="{{ route('articles.show', $related['slug']) }}"
                                   class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md hover:border-primary transition-colors duration-150 flex flex-col gap-gutter-xs">
                                    <span class="font-label text-label-sm font-semibold text-secondary">{{ $related['category'] }}</span>
                                    <h3 class="font-headline text-title-md font-bold text-on-surface">{{ $related['title'] }}</h3>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </article>
    </div>
@endsection

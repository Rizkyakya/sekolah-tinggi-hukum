@extends('layouts.public')

@section('title', 'Berita Kampus — Portal Sekolah Tinggi Hukum')

@section('content')
    <x-public.page-header
        title="Berita Kampus"
        description="Kabar terbaru seputar kegiatan akademik, seminar nasional, prestasi mahasiswa, dan kerja sama kelembagaan Sekolah Tinggi Hukum Nusantara."
        :breadcrumb="[['label' => 'Berita']]"
    />

    <section class="py-section-lg">
        <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($newsList as $item)
                    <a href="{{ route('news.show', $item['slug']) }}"
                       class="h-full bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-sm hover:border-primary transition-colors duration-150 flex flex-col">
                        <x-public.media-box :src="$item['image_path']" :alt="$item['title']" icon="newspaper" class="w-full h-48" />
                        <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                            <span class="font-label text-label-md font-semibold text-on-surface-variant tabular-nums">{{ $item->published_at?->format('d M Y') ?? '-' }}</span>
                            <h2 class="font-headline text-title-lg font-bold text-on-surface">{{ $item->title }}</h2>
                            <p class="font-body text-body-sm text-on-surface-variant text-pretty">
                                {{ $item->excerpt }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-xl text-center">
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada berita yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>

            @if ($newsList->hasPages())
                <div class="pt-gutter-md">
                    {{ $newsList->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection

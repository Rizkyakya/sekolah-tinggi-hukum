@extends('layouts.public')

@section('title', 'Pengumuman Resmi — Portal Sekolah Tinggi Hukum')

@section('content')
    <x-public.page-header
        title="Pengumuman Resmi"
        description="Informasi jadwal akademik, registrasi ulang, magang klinik hukum, dan pemberitahuan resmi Sekolah Tinggi Hukum Nusantara."
        :breadcrumb="[['label' => 'Pengumuman']]"
    />

    <section class="py-section-lg">
        <div class="max-w-4xl mx-auto px-page-margin md:px-page-margin-desktop flex flex-col gap-gutter-md">
            @forelse ($announcements as $item)
                <a href="{{ route('announcements.show', $item['slug']) }}"
                   class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg shadow-sm hover:border-primary transition-colors duration-150 flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex items-start gap-gutter-md">
                        <div class="w-11 h-11 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">campaign</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md font-semibold text-on-surface-variant tabular-nums">
                                Diterbitkan {{ $item->published_at?->format('d M Y') ?? '-' }}
                            </span>
                            <h2 class="font-headline text-title-lg font-bold text-on-surface">{{ $item->title }}</h2>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-primary shrink-0">
                        <span>Baca</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </span>
                </a>
            @empty
                <div class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-xl text-center">
                    <p class="font-body text-body-md text-on-surface-variant">Belum ada pengumuman aktif saat ini.</p>
                </div>
            @endforelse

            @if ($announcements->hasPages())
                <div class="pt-gutter-md">
                    {{ $announcements->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection

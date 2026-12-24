@extends('layouts.admin')

@section('title', 'Dashboard Admin — Portal Sekolah Tinggi Hukum')
@section('page_title', 'Dashboard Admin')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-display text-headline-lg-mobile md:text-headline-lg font-bold text-on-surface">Ringkasan Modul Portal</h1>
            <div class="w-16 h-1 bg-secondary rounded-full"></div>
            <p class="font-body text-body-md text-on-surface-variant">
                Kelola seluruh konten publik Sekolah Tinggi Hukum Nusantara dari satu panel terpadu.
            </p>
        </div>
        <div class="inline-flex items-center gap-gutter-xs px-3 py-1.5 rounded-full bg-success-container text-on-success-container self-start lg:self-auto">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified_user</span>
            <span class="font-label text-label-sm font-semibold">Sesi Admin Aktif</span>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-gutter-lg items-stretch">
        @foreach ($modules as $mod)
            <article class="bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-start justify-between gap-gutter-sm">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md font-semibold text-on-surface-variant">{{ $mod['title'] }}</span>
                            <span class="font-headline text-display-lg-mobile font-bold text-on-surface tabular-nums">{{ $mod['total'] }}</span>
                        </div>
                        <div class="w-10 h-10 rounded bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $mod['icon'] }}</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-gutter-xs">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm font-semibold tabular-nums">
                            {{ $mod['activeCount'] }} {{ $mod['activeLabel'] }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm font-semibold tabular-nums">
                            {{ $mod['inactiveCount'] }} {{ $mod['inactiveLabel'] }}
                        </span>
                    </div>
                </div>

                <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
                    <a href="{{ route('admin.crud.index', $mod['key']) }}"
                       class="font-label text-label-md font-semibold text-primary hover:underline">
                        Kelola Data
                    </a>
                    <a href="{{ route('admin.crud.create', $mod['key']) }}"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded bg-primary text-on-primary font-label text-label-sm font-semibold hover:bg-primary-hover transition-colors">
                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">add</span>
                        <span>Tambah</span>
                    </a>
                </div>
            </article>
        @endforeach
    </div>
@endsection

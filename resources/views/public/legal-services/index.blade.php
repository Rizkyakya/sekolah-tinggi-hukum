@extends('layouts.public')

@section('title', 'Layanan Bantuan Hukum — Portal Sekolah Tinggi Hukum')

@section('content')
    <x-public.page-header
        title="Layanan Bantuan Hukum"
        description="Klinik Bantuan Hukum Sekolah Tinggi Hukum Nusantara memberikan layanan konsultasi, pendampingan, dan penyuluhan hukum gratis bagi masyarakat."
        :breadcrumb="[['label' => 'Layanan Bantuan Hukum']]"
    />

    <section class="py-section-lg">
        <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($legalServices as $service)
                    <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-xl shadow-sm flex flex-col justify-between gap-gutter-lg">
                        <div class="flex flex-col gap-gutter-md">
                            <div class="w-11 h-11 rounded bg-primary text-secondary flex items-center justify-center">
                                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">balance</span>
                            </div>
                            <h2 class="font-headline text-title-lg font-bold text-on-surface">{{ $service['name'] }}</h2>
                            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $service['description'] }}</p>

                            @if (!empty($service['requirements']))
                                <div class="bg-surface-container-low rounded p-gutter-md flex flex-col gap-gutter-xs">
                                    <span class="font-label text-label-md font-semibold text-on-surface">Persyaratan / Sasaran:</span>
                                    <p class="font-body text-body-sm text-on-surface-variant">{{ $service['requirements'] }}</p>
                                </div>
                            @endif
                        </div>

                        <div class="pt-gutter-md border-t border-outline-variant flex flex-col gap-gutter-xs text-on-surface-variant">
                            @if (!empty($service['schedule']))
                                <div class="flex items-center gap-gutter-xs">
                                    <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">schedule</span>
                                    <span class="font-body text-body-sm tabular-nums">{{ $service['schedule'] }}</span>
                                </div>
                            @endif
                            @if (!empty($service['contact_info']))
                                <div class="flex items-center gap-gutter-xs">
                                    <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">call</span>
                                    <span class="font-body text-body-sm tabular-nums">{{ $service['contact_info'] }}</span>
                                </div>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-xl text-center">
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada layanan bantuan hukum yang aktif saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

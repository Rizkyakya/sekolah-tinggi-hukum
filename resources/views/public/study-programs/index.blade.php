@extends('layouts.public')

@section('title', 'Program Studi — Portal Sekolah Tinggi Hukum')

@section('content')
    <x-public.page-header
        title="Program Studi"
        description="Kurikulum hukum terakreditasi nasional yang memadukan penguasaan teori hukum normatif, riset empiris, dan kemahiran praktik peradilan."
        :breadcrumb="[['label' => 'Program Studi']]"
    />

    <section class="py-section-lg">
        <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop flex flex-col gap-gutter-lg">
            @foreach ($studyPrograms as $program)
                <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm pb-gutter-md border-b border-outline-variant">
                        <div class="flex items-center gap-gutter-sm">
                            <x-public.badge variant="primary">{{ $program['degree'] }}</x-public.badge>
                            <h2 class="font-headline text-headline-md font-bold text-on-surface">{{ $program['name'] }}</h2>
                        </div>
                        <x-public.badge variant="gold" icon="verified">Akreditasi {{ $program['accreditation'] }}</x-public.badge>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        @if (!empty($program->meta))
                            <p class="font-label text-label-md font-semibold text-on-surface-variant">{{ $program->meta }}</p>
                        @endif
                        <p class="font-body text-body-md text-on-surface text-pretty">{{ $program->description }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection

@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Portal Sekolah Tinggi Hukum')

@section('content')
    <x-public.page-header
        title="Fasilitas Kampus"
        description="Lingkungan belajar yang dirancang khusus untuk menunjang simulasi persidangan, riset kepustakaan hukum, serta pengabdian masyarakat."
        :breadcrumb="[['label' => 'Fasilitas']]"
    />

    <section class="py-section-lg">
        <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-sm flex flex-col">
                        <x-public.media-box :src="$facility->image_path" :alt="$facility->name" icon="apartment" class="w-full h-52" />
                        <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                            <h2 class="font-headline text-title-lg font-bold text-on-surface">{{ $facility['name'] }}</h2>
                            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $facility['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@props([
    'title',
    'description' => null,
    'breadcrumb' => [],
])

<section class="bg-primary text-on-primary py-section border-b border-primary-hover">
    <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop flex flex-col gap-gutter-sm">
        @if (count($breadcrumb) > 0)
            <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-gutter-xs font-label text-label-md font-semibold text-primary-container">
                <a href="{{ route('home') }}" class="hover:text-on-primary">Beranda</a>
                @foreach ($breadcrumb as $crumb)
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                    @if (!empty($crumb['url']) && !$loop->last)
                        <a href="{{ $crumb['url'] }}" class="hover:text-on-primary">{{ $crumb['label'] }}</a>
                    @else
                        <span class="text-secondary">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold text-on-primary text-balance">{{ $title }}</h1>

        @if ($description)
            <p class="font-body text-body-md md:text-body-lg text-primary-container max-w-2xl text-pretty">
                {{ $description }}
            </p>
        @endif
    </div>
</section>

@php
    $navItems = [
        ['label' => 'Beranda', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'href' => route('home') . '#sambutan', 'active' => false],
        ['label' => 'Program Studi', 'href' => route('study-programs.index'), 'active' => request()->routeIs('study-programs.*')],
        ['label' => 'Fasilitas', 'href' => route('facilities.index'), 'active' => request()->routeIs('facilities.*')],
        ['label' => 'Berita', 'href' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Pengumuman', 'href' => route('announcements.index'), 'active' => request()->routeIs('announcements.*')],
        ['label' => 'Bantuan Hukum', 'href' => route('legal-services.index'), 'active' => request()->routeIs('legal-services.*')],
        ['label' => 'Artikel Hukum', 'href' => route('articles.index'), 'active' => request()->routeIs('articles.*')],
    ];
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 bg-primary text-on-primary border-b border-primary-hover">
    <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop h-16 lg:h-20 flex items-center justify-between gap-gutter-md lg:gap-gutter-lg">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm shrink-0">
            <div class="w-9 h-9 lg:w-10 lg:h-10 rounded bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px] lg:text-[24px]" aria-hidden="true">balance</span>
            </div>
            <div class="flex flex-col">
                <span class="font-headline text-title-md lg:text-title-lg font-bold text-on-primary leading-tight">Sekolah Tinggi Hukum</span>
                <span class="font-label text-label-sm font-semibold text-primary-container">Nusantara Jakarta</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}"
                   class="font-label text-label-lg font-semibold transition-colors duration-150 {{ $item['active'] ? 'text-secondary border-b-2 border-secondary py-1' : 'text-on-primary hover:text-secondary' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <button type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-nav-drawer"
                aria-label="Buka menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-primary-hover text-on-primary hover:bg-primary-hover transition-colors">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    <!-- Mobile Hamburger Drawer -->
    <nav id="mobile-nav-drawer"
         x-show="open"
         x-cloak
         x-transition.opacity.duration.150ms
         @click.outside="open = false"
         aria-label="Navigasi seluler"
         class="lg:hidden bg-primary border-t border-primary-hover px-page-margin py-gutter-md flex flex-col gap-gutter-xs">
        @foreach ($navItems as $item)
            <a href="{{ $item['href'] }}"
               @click="open = false"
               class="py-2 px-3 rounded font-label text-label-lg font-semibold transition-colors {{ $item['active'] ? 'bg-primary-hover text-secondary' : 'text-on-primary hover:bg-primary-hover' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</header>

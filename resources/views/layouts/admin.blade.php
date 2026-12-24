@php
    $adminMenu = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Berita', 'icon' => 'newspaper', 'route' => route('admin.crud.index', 'berita'), 'active' => request()->route('module') === 'berita'],
        ['label' => 'Pengumuman', 'icon' => 'campaign', 'route' => route('admin.crud.index', 'pengumuman'), 'active' => request()->route('module') === 'pengumuman'],
        ['label' => 'Program Studi', 'icon' => 'school', 'route' => route('admin.crud.index', 'program-studi'), 'active' => request()->route('module') === 'program-studi'],
        ['label' => 'Fasilitas', 'icon' => 'apartment', 'route' => route('admin.crud.index', 'fasilitas'), 'active' => request()->route('module') === 'fasilitas'],
        ['label' => 'Bantuan Hukum', 'icon' => 'gavel', 'route' => route('admin.crud.index', 'layanan-bantuan-hukum'), 'active' => request()->route('module') === 'layanan-bantuan-hukum'],
        ['label' => 'Artikel Hukum', 'icon' => 'menu_book', 'route' => route('admin.crud.index', 'artikel-hukum'), 'active' => request()->route('module') === 'artikel-hukum'],
    ];

    $userName = auth()->user()?->name ?? 'Admin';
    $initials = collect(explode(' ', $userName))
        ->filter()
        ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin — Sekolah Tinggi Hukum')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased" x-data="{ mobileOpen: false }">
    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Persistent Left Sidebar (Desktop) -->
        <aside class="hidden lg:flex lg:w-64 lg:shrink-0 min-h-screen bg-primary text-on-primary flex-col justify-between border-r border-primary-hover">
            <div class="flex flex-col">
                <div class="h-16 px-gutter-lg flex items-center gap-gutter-sm border-b border-primary-hover">
                    <div class="w-9 h-9 rounded bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">balance</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-md font-bold text-on-primary leading-tight">Sekolah Tinggi Hukum</span>
                        <span class="font-label text-label-sm font-semibold text-primary-container">Panel Admin</span>
                    </div>
                </div>

                <nav aria-label="Menu Admin" class="p-gutter-md flex flex-col gap-gutter-xs">
                    @foreach ($adminMenu as $item)
                        <a href="{{ $item['route'] }}"
                           class="px-3 py-2.5 rounded flex items-center gap-gutter-sm font-label text-label-lg font-semibold transition-colors duration-150 {{ $item['active'] ? 'bg-primary-hover text-secondary' : 'text-on-primary hover:bg-primary-hover' }}">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="p-gutter-md border-t border-primary-hover">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full px-3 py-2.5 rounded text-primary-container hover:bg-primary-hover hover:text-on-primary flex items-center gap-gutter-sm font-label text-label-lg font-semibold transition-colors duration-150 cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Bar -->
            <header class="h-16 bg-surface-container-lowest border-b border-outline-variant px-page-margin md:px-gutter-xl flex items-center justify-between gap-gutter-md">
                <div class="flex items-center gap-gutter-sm min-w-0">
                    <button type="button"
                            @click="mobileOpen = !mobileOpen"
                            :aria-expanded="mobileOpen.toString()"
                            aria-controls="admin-mobile-drawer"
                            aria-label="Buka menu admin"
                            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant text-on-surface shrink-0">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true" x-text="mobileOpen ? 'close' : 'menu'">menu</span>
                    </button>
                    <span class="font-headline text-title-lg font-bold text-on-surface truncate">@yield('page_title', 'Dashboard Admin')</span>
                </div>

                <div class="flex items-center gap-gutter-md shrink-0">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 font-label text-label-md font-semibold text-primary hover:underline">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                        <span class="hidden sm:inline">Lihat Situs Publik</span>
                    </a>
                    <div class="h-6 w-px bg-outline-variant hidden sm:block"></div>
                    <div class="flex items-center gap-gutter-xs">
                        <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-label text-label-md font-semibold">
                            {{ $initials ?: 'AD' }}
                        </div>
                        <span class="hidden md:inline font-label text-label-md font-semibold text-on-surface">{{ $userName }}</span>
                    </div>
                </div>
            </header>

            <!-- Mobile Admin Drawer -->
            <nav id="admin-mobile-drawer"
                 x-show="mobileOpen"
                 x-cloak
                 @click.outside="mobileOpen = false"
                 aria-label="Navigasi admin seluler"
                 class="lg:hidden bg-primary text-on-primary px-page-margin py-gutter-md flex flex-col gap-gutter-xs">
                @foreach ($adminMenu as $item)
                    <a href="{{ $item['route'] }}"
                       @click="mobileOpen = false"
                       class="py-2 px-3 rounded font-label text-label-lg font-semibold {{ $item['active'] ? 'bg-primary-hover text-secondary' : 'text-on-primary hover:bg-primary-hover' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <form method="POST" action="{{ route('admin.logout') }}" class="pt-gutter-xs border-t border-primary-hover mt-gutter-xs">
                    @csrf
                    <button type="submit" class="w-full text-left py-2 px-3 rounded text-primary-container font-label text-label-lg font-semibold hover:bg-primary-hover">
                        Keluar
                    </button>
                </form>
            </nav>

            <!-- Workspace -->
            <main class="flex-1 p-page-margin md:p-gutter-xl flex flex-col gap-gutter-lg">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Portal Sekolah Tinggi Hukum</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <!-- Institutional Top Bar -->
        <header class="bg-primary text-on-primary border-b-4 border-secondary">
            <div class="max-w-7xl mx-auto px-page-margin md:px-page-margin-desktop h-16 flex items-center justify-between gap-gutter-md">
                <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm">
                    <div class="w-9 h-9 rounded bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">balance</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-md font-bold text-on-primary leading-tight">Sekolah Tinggi Hukum</span>
                        <span class="font-label text-label-sm font-semibold text-primary-container">Portal Pengelola Kampus</span>
                    </div>
                </a>

                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-md font-semibold text-primary-container hover:text-on-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </header>

        <!-- Login Card -->
        <main class="flex-1 flex items-center justify-center p-page-margin md:p-gutter-xl">
            <div class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
                <div class="flex flex-col items-center text-center gap-gutter-sm">
                    <div class="w-14 h-14 rounded-full bg-primary text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[28px]" aria-hidden="true">admin_panel_settings</span>
                    </div>
                    <h1 class="font-headline text-headline-md font-bold text-on-surface">Portal Admin</h1>
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Masuk menggunakan akun pengelola resmi Sekolah Tinggi Hukum Nusantara.
                    </p>
                </div>

                @if (session('status'))
                    <div role="status" class="bg-success-container border border-success rounded-lg p-gutter-md text-on-success-container font-label text-label-md font-semibold">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="bg-error-container border border-error rounded-lg p-gutter-md text-on-error-container flex items-start gap-gutter-sm">
                        <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">error</span>
                        <div class="flex flex-col gap-1 font-body text-body-sm">
                            @foreach ($errors->all() as $error)
                                <span>{{ $error }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" class="flex flex-col gap-gutter-md">
                    @csrf

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="email" class="font-label text-label-lg font-semibold text-on-surface">Email</label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               placeholder="admin@sth-nusantara.ac.id"
                               class="w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md focus:outline-none focus:border-primary">
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="password" class="font-label text-label-lg font-semibold text-on-surface">Kata Sandi</label>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md focus:outline-none focus:border-primary">
                    </div>

                    <label class="inline-flex items-center gap-gutter-xs cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded border-outline text-primary focus:ring-primary">
                        <span class="font-body text-body-sm text-on-surface-variant">Ingat sesi saya</span>
                    </label>

                    <button type="submit"
                            class="w-full mt-gutter-xs inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-primary text-on-primary font-label text-label-lg font-semibold hover:bg-primary-hover transition-colors duration-150 cursor-pointer">
                        <span>Masuk</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>

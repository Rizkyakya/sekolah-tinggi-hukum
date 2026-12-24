<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Portal resmi Sekolah Tinggi Hukum Nusantara — informasi program studi, fasilitas, berita, pengumuman, layanan bantuan hukum, dan artikel hukum.')">
    <title>@yield('title', 'Beranda — Portal Sekolah Tinggi Hukum')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <x-public.navbar />

        <main class="flex-1">
            @yield('content')
        </main>

        <x-public.footer />
    </div>
</body>
</html>

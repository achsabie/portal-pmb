<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Penerimaan Mahasiswa Baru — Politeknik Nusantara')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Penerimaan Mahasiswa Baru Politeknik Nusantara. Informasi jalur seleksi, program studi, berita, pengumuman, dan fasilitas kampus.')">

    @fonts
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        @php
            $navItems = [
                ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
                ['label' => 'Jalur Seleksi', 'route' => 'admission-paths.index', 'active' => request()->routeIs('admission-paths.*')],
                ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*') || request()->routeIs('announcements.*')],
                ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => request()->routeIs('study-programs.*')],
                ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
            ];
        @endphp

        <header x-data="{ open: false }" class="sticky top-0 z-30 bg-primary-container text-on-primary border-b border-primary">
            <div class="max-w-[1240px] mx-auto px-4 sm:px-6 py-3 lg:py-4 flex items-center justify-between gap-3 lg:gap-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 lg:gap-3 shrink-0 min-w-0">
                    <span class="w-9 h-9 lg:w-10 lg:h-10 rounded-lg bg-accent text-on-accent flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px] lg:text-[22px]" aria-hidden="true">school</span>
                    </span>
                    <span class="flex flex-col min-w-0">
                        <span class="font-headline text-title-md text-on-primary truncate">Politeknik Nusantara</span>
                        <span class="font-label text-label-sm text-on-primary-container truncate">
                            <span class="sm:hidden">Portal PMB 2026</span>
                            <span class="hidden sm:inline">Portal Penerimaan Mahasiswa Baru</span>
                        </span>
                    </span>
                </a>

                <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-7">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($item['active']) aria-current="page" @endif
                            class="font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'text-accent border-b-2 border-accent pb-1' : 'text-on-primary hover:text-accent' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ route('inquiries.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
                        Daftar Minat
                    </a>

                    <button
                        type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="menu-mobile"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-on-primary-container text-on-primary"
                    >
                        <span class="material-symbols-outlined text-[22px]" x-show="!open" aria-hidden="true">menu</span>
                        <span class="material-symbols-outlined text-[22px]" x-show="open" x-cloak aria-hidden="true">close</span>
                    </button>
                </div>
            </div>

            <div
                id="menu-mobile"
                x-show="open"
                x-cloak
                @keydown.escape.window="open = false"
                class="lg:hidden border-t border-primary bg-primary-container px-4 sm:px-6 py-4"
            >
                <nav aria-label="Navigasi Mobile" class="flex flex-col gap-1 max-w-[1240px] mx-auto">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @click="open = false"
                            @if ($item['active']) aria-current="page" @endif
                            class="px-3 py-3 rounded font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'bg-primary text-accent' : 'text-on-primary hover:bg-primary' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach

                    <div class="mt-3 pt-3 border-t border-primary flex flex-col gap-2">
                        <a href="{{ route('announcements.index') }}" @click="open = false" class="px-3 py-3 rounded font-label text-label-lg text-on-primary hover:bg-primary transition-colors duration-state-change">
                            Pengumuman
                        </a>
                        <a href="{{ route('inquiries.create') }}" @click="open = false" class="min-h-[48px] inline-flex items-center justify-center gap-2 px-4 py-3 rounded bg-accent text-on-accent font-label text-label-lg">
                            Isi Form Minat
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="bg-primary text-on-primary">
            <div class="max-w-[1240px] mx-auto px-4 sm:px-6 py-10 sm:py-12 grid grid-cols-1 md:grid-cols-12 gap-8 border-b border-primary-container">
                <div class="md:col-span-5 flex flex-col gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-lg bg-accent text-on-accent flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
                        </span>
                        <span class="font-headline text-title-lg text-on-primary">Politeknik Nusantara</span>
                    </div>
                    <p class="font-body text-body-md text-on-primary-container max-w-prose">
                        Jl. Pendidikan Vokasi No. 88, Kota Nusantara, Indonesia. Membentuk tenaga ahli terapan yang siap kerja dan berintegritas.
                    </p>
                </div>

                <div class="md:col-span-3 flex flex-col gap-2.5">
                    <h4 class="font-label text-label-lg text-accent mb-1">Navigasi Portal</h4>
                    <a href="{{ route('admission-paths.index') }}" class="font-body text-body-md text-on-primary-container hover:text-on-primary transition-colors duration-state-change">Daftar Jalur Seleksi</a>
                    <a href="{{ route('inquiries.create') }}" class="font-body text-body-md text-on-primary-container hover:text-on-primary transition-colors duration-state-change">Formulir Minat</a>
                    <a href="{{ route('news.index') }}" class="font-body text-body-md text-on-primary-container hover:text-on-primary transition-colors duration-state-change">Berita &amp; Pengumuman</a>
                    <a href="{{ route('study-programs.index') }}" class="font-body text-body-md text-on-primary-container hover:text-on-primary transition-colors duration-state-change">Program Studi</a>
                    <a href="{{ route('facilities.index') }}" class="font-body text-body-md text-on-primary-container hover:text-on-primary transition-colors duration-state-change">Fasilitas</a>
                </div>

                <div class="md:col-span-4 flex flex-col gap-2.5">
                    <h4 class="font-label text-label-lg text-accent mb-1">Layanan Admisi</h4>
                    <p class="font-body text-body-md text-on-primary-container flex items-start gap-2">
                        <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">call</span>
                        <span>(021) 5088-2026 (Senin&ndash;Sabtu, 08.00&ndash;16.00)</span>
                    </p>
                    <p class="font-body text-body-md text-on-primary-container flex items-start gap-2">
                        <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">mail</span>
                        <span>admisi@polinus.ac.id</span>
                    </p>
                </div>
            </div>
            <div class="max-w-[1240px] mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-2 text-on-primary-container">
                <span class="font-label text-label-sm">&copy; {{ now()->year }} Politeknik Nusantara. Hak Cipta Dilindungi.</span>
                <span class="font-label text-label-sm">Portal Resmi Penerimaan Mahasiswa Baru</span>
            </div>
        </footer>
    </div>
</body>
</html>

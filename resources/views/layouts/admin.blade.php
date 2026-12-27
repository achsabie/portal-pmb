<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin PMB — Politeknik Nusantara')</title>

    @fonts
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    @php
        $user = auth()->user();
        $initials = \Illuminate\Support\Str::upper(
            collect(preg_split('/\s+/', trim($user->name)))
                ->filter()
                ->take(2)
                ->map(fn ($word) => \Illuminate\Support\Str::substr($word, 0, 1))
                ->implode('')
        );
        $roleLabel = $user->isAdmin() ? 'Admin' : 'Editor';
        $navItems = [
            [
                'label' => 'Ringkasan',
                'icon' => 'dashboard',
                'route' => 'admin.dashboard',
                'active' => request()->routeIs('admin.dashboard'),
            ],
            [
                'label' => 'Berita',
                'icon' => 'newspaper',
                'route' => 'admin.news.index',
                'active' => request()->routeIs('admin.news.*'),
            ],
            [
                'label' => 'Pengumuman',
                'icon' => 'campaign',
                'route' => 'admin.announcements.index',
                'active' => request()->routeIs('admin.announcements.*'),
            ],
            [
                'label' => 'Fasilitas',
                'icon' => 'apartment',
                'route' => 'admin.facilities.index',
                'active' => request()->routeIs('admin.facilities.*'),
            ],
        ];

        if ($user->isAdmin()) {
            $navItems[] = [
                'label' => 'Jalur Seleksi',
                'icon' => 'alt_route',
                'route' => 'admin.admission-paths.index',
                'active' => request()->routeIs('admin.admission-paths.*'),
            ];

            $navItems[] = [
                'label' => 'Program Studi',
                'icon' => 'school',
                'route' => 'admin.study-programs.index',
                'active' => request()->routeIs('admin.study-programs.*'),
            ];

            $navItems[] = [
                'label' => 'Profil Kampus',
                'icon' => 'edit_note',
                'route' => 'admin.site-settings.edit',
                'active' => request()->routeIs('admin.site-settings.*'),
            ];

            $navItems[] = [
                'label' => 'Kelola Peminat',
                'icon' => 'group',
                'route' => 'admin.inquiries.index',
                'active' => request()->routeIs('admin.inquiries.*'),
            ];

            $navItems[] = [
                'label' => 'Pengguna',
                'icon' => 'manage_accounts',
                'route' => 'admin.users.index',
                'active' => request()->routeIs('admin.users.*'),
            ];
        }

        $navItems[] = [
            'label' => 'Lihat Portal',
            'icon' => 'open_in_new',
            'route' => 'home',
            'active' => false,
        ];
    @endphp

    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex flex-col lg:flex-row">
        <aside class="hidden lg:flex w-64 shrink-0 min-h-screen bg-primary text-on-primary flex-col justify-between p-5 border-r border-primary-container">
            <div class="flex flex-col gap-8">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded bg-accent text-on-accent flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">school</span>
                    </span>
                    <span class="flex flex-col">
                        <span class="font-headline text-title-md text-on-primary">Admin PMB</span>
                        <span class="font-label text-label-sm text-on-primary-container">Politeknik Nusantara</span>
                    </span>
                </a>

                <nav aria-label="Navigasi Admin" class="flex flex-col gap-1.5">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($item['active']) aria-current="page" @endif
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'bg-primary-container text-accent' : 'text-on-primary-container hover:bg-primary-container hover:text-on-primary' }}"
                        >
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="pt-4 border-t border-primary-container flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label text-label-sm shrink-0">{{ $initials }}</span>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label text-label-lg text-on-primary truncate">{{ $user->name }}</span>
                        <span class="font-label text-label-sm text-on-primary-container">{{ $roleLabel }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded border border-primary-container text-on-primary-container hover:text-on-primary hover:bg-primary-container font-label text-label-sm transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="lg:hidden sticky top-0 z-30 bg-primary text-on-primary px-4 py-3 flex items-center justify-between gap-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <span class="w-9 h-9 rounded bg-accent text-on-accent flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
                    </span>
                    <span class="flex flex-col min-w-0">
                        <span class="font-headline text-title-md text-on-primary truncate">Admin PMB</span>
                        <span class="font-label text-label-sm text-on-primary-container truncate">Politeknik Nusantara</span>
                    </span>
                </a>

                <button
                    type="button"
                    @click="sidebarOpen = !sidebarOpen"
                    :aria-expanded="sidebarOpen.toString()"
                    aria-controls="admin-menu-mobile"
                    aria-label="Buka menu admin"
                    class="w-10 h-10 rounded bg-primary-container border border-on-primary-container/25 inline-flex items-center justify-center text-on-primary shrink-0"
                >
                    <span class="material-symbols-outlined text-[22px]" x-show="!sidebarOpen" aria-hidden="true">menu</span>
                    <span class="material-symbols-outlined text-[22px]" x-show="sidebarOpen" x-cloak aria-hidden="true">close</span>
                </button>
            </header>

            <div
                id="admin-menu-mobile"
                x-show="sidebarOpen"
                x-cloak
                @keydown.escape.window="sidebarOpen = false"
                class="lg:hidden bg-primary text-on-primary border-b border-primary-container px-4 py-4 flex flex-col gap-4"
            >
                <nav aria-label="Navigasi Admin Mobile" class="flex flex-col gap-1">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @click="sidebarOpen = false"
                            @if ($item['active']) aria-current="page" @endif
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg {{ $item['active'] ? 'bg-primary-container text-accent' : 'text-on-primary-container hover:bg-primary-container hover:text-on-primary' }}"
                        >
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="pt-3 border-t border-primary-container flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label text-label-sm shrink-0">{{ $initials }}</span>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label text-label-lg text-on-primary truncate">{{ $user->name }}</span>
                            <span class="font-label text-label-sm text-on-primary-container">{{ $roleLabel }}</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="flex items-center gap-2 px-3 py-2 rounded border border-primary-container text-on-primary-container hover:text-on-primary hover:bg-primary-container font-label text-label-sm">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>

            @hasSection('header')
                <header class="bg-surface-container-lowest border-b border-outline-variant px-4 sm:px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
                    @yield('header')
                </header>
            @endif

            <main class="flex-1 p-4 sm:p-6 md:p-8 flex flex-col gap-6 md:gap-8">
                @if (session('success'))
                    <div role="status" class="p-4 rounded border border-success-container bg-success-container text-on-success-container font-body text-body-md">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="p-4 rounded border border-error-container bg-error-container text-on-error-container font-body text-body-md">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

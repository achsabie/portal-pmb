<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Portal PMB Politeknik Nusantara</title>

    @fonts
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-container-low text-on-surface font-body antialiased">
    @php
        $inputClass = 'w-full pl-10 pr-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container';
    @endphp

    <div class="min-h-screen flex flex-col justify-between p-4 sm:p-6">
        <div class="max-w-[1240px] w-full mx-auto">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-secondary hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Beranda Portal PMB</span>
            </a>
        </div>

        <main class="w-full max-w-md mx-auto my-8">
            <div class="p-6 sm:p-8 rounded-lg bg-surface-container-lowest border border-outline-variant shadow-sm flex flex-col gap-6">
                <div class="flex flex-col items-center text-center gap-3">
                    <span class="w-12 h-12 rounded-md bg-primary-container text-accent flex items-center justify-center">
                        <span class="material-symbols-outlined text-[26px]" aria-hidden="true">admin_panel_settings</span>
                    </span>
                    <div class="flex flex-col gap-1">
                        <h1 class="font-headline text-headline-md text-on-surface">Login Admin PMB</h1>
                        <p class="font-body text-body-md text-on-surface-variant">
                            Masuk untuk mengelola jalur seleksi, berita kampus, dan data peminat Politeknik Nusantara.
                        </p>
                    </div>
                </div>

                @if ($errors->any())
                    <div role="alert" class="p-4 rounded border border-error-container bg-error-container text-on-error-container font-body text-body-md">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
                    @csrf

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-on-surface">Email Institusi</span>
                        <span class="relative flex items-center">
                            <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="admin.pmb@polinus.ac.id"
                                inputmode="email"
                                autocomplete="email"
                                autofocus
                                required
                                class="{{ $inputClass }}"
                            >
                        </span>
                    </label>

                    <label class="flex flex-col gap-1.5" x-data="{ showPassword: false }">
                        <span class="font-label text-label-lg text-on-surface">Kata Sandi</span>
                        <span class="relative flex items-center">
                            <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                type="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                                class="{{ $inputClass }} pr-10"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute right-3 text-on-surface-variant hover:text-on-surface"
                            >
                                <span class="material-symbols-outlined text-[18px]" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                            </button>
                        </span>
                    </label>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-outline accent-primary-container">
                            <span class="font-body text-body-md text-on-surface-variant">Ingat sesi saya</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-primary-container text-on-primary font-label text-label-lg hover:bg-primary transition-colors duration-state-change mt-2">
                        <span>Masuk ke Dashboard</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                    </button>
                </form>
            </div>
        </main>

        <footer class="text-center">
            <span class="font-label text-label-sm text-on-surface-variant">
                &copy; {{ now()->year }} Politeknik Nusantara &bull; Sistem Informasi Admisi Terpadu
            </span>
        </footer>
    </div>
</body>
</html>

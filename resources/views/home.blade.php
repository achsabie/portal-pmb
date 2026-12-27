@extends('layouts.app')

@section('title', 'Beranda — Portal PMB Politeknik Nusantara')

@section('content')
    @php
        $sambutan = $settings['sambutan'] ?? null;
        $visi = $settings['visi'] ?? null;
        $misi = $settings['misi'] ?? null;
        $misiLines = filled($misi)
            ? array_values(array_filter(array_map('trim', preg_split('/\R+/', $misi)), fn ($line) => $line !== ''))
            : [];
    @endphp

    <section class="bg-primary text-on-primary">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 py-8 sm:py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-6 flex flex-col gap-5 sm:gap-6">
                <span class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-primary-container border border-on-primary-container">
                    <span class="w-2 h-2 rounded-full bg-accent" aria-hidden="true"></span>
                    <span class="font-label text-label-sm text-on-primary-container">Tahun Akademik 2026/2027 Telah Dibuka</span>
                </span>

                <h1 class="font-display text-display-lg-mobile sm:text-display-lg text-on-primary text-balance">
                    Mulai Karier Vokasi Unggul Bersama Politeknik Nusantara
                </h1>

                <p class="font-body text-body-md sm:text-body-lg text-on-primary-container text-pretty max-w-prose">
                    Pendidikan vokasi terapan berbasis proyek industri nyata. Pilih jalur seleksi yang sesuai dengan prestasimu dan bergabung dengan {{ $studyProgramCount }} program studi unggulan.
                </p>

                <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 sm:gap-4 pt-1 sm:pt-2">
                    <a href="{{ route('admission-paths.index') }}" class="w-full sm:w-auto min-h-[52px] sm:min-h-0 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded bg-accent text-on-accent font-label text-title-md sm:text-label-lg hover:opacity-95 transition-opacity duration-state-change">
                        Lihat Jalur Seleksi
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('inquiries.create') }}" class="w-full sm:w-auto min-h-[48px] sm:min-h-0 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded border border-on-primary-container text-on-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change">
                        Isi Form Minat
                    </a>
                </div>

                <div class="hidden sm:grid grid-cols-3 gap-6 pt-6 border-t border-primary-container">
                    <div>
                        <p class="font-headline text-headline-md text-accent tabular-nums">{{ number_format($totalQuota, 0, ',', '.') }}</p>
                        <p class="font-body text-body-md text-on-primary-container">Kuota Mahasiswa Baru</p>
                    </div>
                    <div>
                        <p class="font-headline text-headline-md text-accent tabular-nums">{{ $studyProgramCount }} Prodi</p>
                        <p class="font-body text-body-md text-on-primary-container">Jenjang D3 &amp; D4 Terapan</p>
                    </div>
                    <div>
                        <p class="font-headline text-headline-md text-accent tabular-nums">{{ $facilityCount }}</p>
                        <p class="font-body text-body-md text-on-primary-container">Fasilitas Penunjang</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-lg overflow-hidden border border-primary-container bg-primary-container">
                    <x-media-image
                        image="images/hero_campus.jpg"
                        fallback="images/hero_campus.jpg"
                        alt="Suasana kampus Politeknik Nusantara"
                        class="w-full h-48 sm:h-[320px] lg:h-[420px] object-cover"
                    />
                </div>
            </div>
        </div>
    </section>

    <section class="py-10 sm:py-section bg-surface-container-lowest border-b border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-center">
            <div class="hidden lg:block lg:col-span-4">
                <div class="rounded-lg overflow-hidden border border-outline-variant bg-surface-container-low">
                    <x-media-image
                        image="images/director_portrait.jpg"
                        fallback="images/director_portrait.jpg"
                        alt="Dr. Hendra Wijaya, M.T. — Direktur Politeknik Nusantara"
                        class="w-full h-[320px] object-cover"
                    />
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-4">
                <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface">Sambutan Direktur</h2>

                <div class="flex items-center gap-4 lg:hidden">
                    <x-media-image
                        image="images/director_portrait.jpg"
                        fallback="images/director_portrait.jpg"
                        alt="Dr. Hendra Wijaya, M.T."
                        class="w-16 h-16 rounded-full object-cover border border-outline-variant shrink-0"
                    />
                    <div>
                        <p class="font-title text-title-md text-on-surface">Dr. Hendra Wijaya, M.T.</p>
                        <p class="font-body text-body-md text-on-surface-variant">Direktur Politeknik Nusantara</p>
                    </div>
                </div>

                <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant text-pretty">
                    {{ filled($sambutan) ? $sambutan : 'Sambutan direktur belum tersedia.' }}
                </p>

                <div class="hidden lg:block pt-2">
                    <p class="font-title text-title-md text-on-surface">Dr. Hendra Wijaya, M.T.</p>
                    <p class="font-body text-body-md text-on-surface-variant">Direktur Politeknik Nusantara</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-10 sm:py-section bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            <div class="lg:col-span-5 flex flex-col gap-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-headline text-headline-lg-mobile sm:text-headline-md text-on-surface">Pengumuman Penting</h2>
                    <a href="{{ route('announcements.index') }}" class="font-label text-label-sm sm:text-label-lg text-secondary hover:underline whitespace-nowrap">Semua</a>
                </div>

                @forelse ($latestAnnouncements as $announcement)
                    <article class="p-5 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col gap-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono text-mono-md text-secondary tabular-nums">
                                {{ $announcement->published_at?->copy()->locale('id')->translatedFormat('d M Y') ?? '-' }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-accent-container text-on-accent-container font-label text-label-sm whitespace-nowrap">
                                Pengumuman
                            </span>
                        </div>
                        <h3 class="font-title text-title-md text-on-surface">
                            <a href="{{ route('announcements.show', $announcement) }}" class="hover:text-secondary transition-colors duration-state-change">
                                {{ $announcement->title }}
                            </a>
                        </h3>
                        <p class="font-body text-body-md text-on-surface-variant line-clamp-2">
                            {{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $announcement->body)), 140) }}
                        </p>
                    </article>
                @empty
                    <x-empty-state
                        icon="campaign"
                        title="Belum ada pengumuman"
                        description="Pengumuman terbaru dari kampus akan tampil di bagian ini."
                    />
                @endforelse
            </div>

            <div class="lg:col-span-7 flex flex-col gap-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-headline text-headline-lg-mobile sm:text-headline-md text-on-surface">Berita Kampus</h2>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1 font-label text-label-sm sm:text-label-lg text-secondary hover:underline whitespace-nowrap">
                        Semua Berita
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                @if ($latestNews->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                        @foreach ($latestNews as $item)
                            <x-article-card
                                :title="$item->title"
                                :url="route('news.show', $item)"
                                :published-at="$item->published_at"
                                :excerpt="\Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $item->body)), 130)"
                                :image="$item->image"
                            />
                        @endforeach
                    </div>
                @else
                    <x-empty-state
                        icon="newspaper"
                        title="Belum ada berita"
                        description="Kabar dan liputan terbaru kampus akan tampil di bagian ini."
                    />
                @endif
            </div>
        </div>
    </section>

    <section class="py-10 sm:py-section bg-surface-container-low border-y border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            <div class="lg:col-span-5 p-6 sm:p-8 rounded-lg bg-primary-container text-on-primary flex flex-col gap-4">
                <span class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-accent text-on-accent font-label text-label-sm">Visi Kampus</span>
                <h2 class="font-headline text-title-lg sm:text-headline-md text-on-primary">
                    {{ filled($visi) ? $visi : 'Visi kampus belum tersedia.' }}
                </h2>
            </div>

            <div class="lg:col-span-7 p-6 sm:p-8 rounded-lg bg-surface-container-lowest border border-outline-variant flex flex-col gap-5">
                <h3 class="font-headline text-title-lg sm:text-headline-md text-on-surface">Misi Politeknik Nusantara</h3>

                @if (count($misiLines) > 0)
                    <ul class="grid grid-cols-1 gap-4">
                        @foreach ($misiLines as $line)
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-[22px] text-secondary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <span class="font-body text-body-md sm:text-body-lg text-on-surface-variant">{{ $line }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="font-body text-body-md text-on-surface-variant">Misi kampus belum tersedia.</p>
                @endif
            </div>
        </div>
    </section>

    <section class="py-10 sm:py-section bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 flex flex-col gap-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 sm:gap-6">
                <div>
                    <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface mb-2">Program Studi Pilihan</h2>
                    <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant">
                        Pilihan program Diploma 3 dan Sarjana Terapan (D4) yang selaras dengan kebutuhan industri masa depan.
                    </p>
                </div>
                <a href="{{ route('study-programs.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded border border-outline bg-surface-container-lowest text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change shrink-0">
                    Lihat Semua {{ $studyProgramCount }} Prodi
                </a>
            </div>

            @if ($studyPrograms->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
                    @foreach ($studyPrograms as $program)
                        <x-study-program-card :program="$program" />
                    @endforeach
                </div>
            @else
                <x-empty-state
                    icon="school"
                    title="Belum ada program studi"
                    description="Daftar program studi akan tampil setelah data ditambahkan."
                />
            @endif
        </div>
    </section>

    <section class="py-10 sm:py-section bg-surface-container-lowest border-t border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 flex flex-col gap-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 sm:gap-6">
                <div>
                    <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface mb-2">Fasilitas Penunjang Belajar</h2>
                    <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant">
                        Lingkungan belajar berstandar industri untuk mendukung praktik dan kolaborasi mahasiswa.
                    </p>
                </div>
                <a href="{{ route('facilities.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded border border-outline bg-surface-container-lowest text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change shrink-0">
                    Lihat Semua Fasilitas
                </a>
            </div>

            @if ($facilities->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                    @foreach ($facilities as $facility)
                        <x-facility-card :facility="$facility" />
                    @endforeach
                </div>
            @else
                <x-empty-state
                    icon="apartment"
                    title="Belum ada fasilitas"
                    description="Informasi fasilitas kampus akan tampil setelah data ditambahkan."
                />
            @endif
        </div>
    </section>
@endsection

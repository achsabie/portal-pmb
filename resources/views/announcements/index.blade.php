@extends('layouts.app')

@section('title', 'Pengumuman — Portal PMB Politeknik Nusantara')

@section('content')
    @php
        $excerpt = fn ($text, $limit = 160) => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($text))), $limit);
    @endphp

    <section class="bg-surface-container-low border-b border-outline-variant py-8 sm:py-10">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 flex flex-col lg:flex-row lg:items-end justify-between gap-5 sm:gap-6">
            <div class="flex flex-col gap-2 max-w-2xl">
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface">Pengumuman Kampus</h1>
                <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant">
                    Informasi resmi terbaru seputar jadwal seleksi, layanan admisi, dan kegiatan Penerimaan Mahasiswa Baru 2026.
                </p>
            </div>

            <form method="GET" action="{{ route('announcements.index') }}" class="w-full lg:w-80 shrink-0" role="search">
                <label class="relative flex items-center">
                    <span class="sr-only">Cari pengumuman</span>
                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari pengumuman..." class="w-full pl-10 pr-4 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container">
                </label>
            </form>
        </div>
    </section>

    <section class="py-8 sm:py-12">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 flex flex-col gap-8">
            @if ($search !== '')
                <p class="font-body text-body-md text-on-surface-variant">
                    Menampilkan {{ $announcements->total() }} hasil untuk <span class="font-semibold text-on-surface">"{{ $search }}"</span>.
                    <a href="{{ route('announcements.index') }}" class="text-secondary hover:underline">Hapus pencarian</a>
                </p>
            @endif

            @if ($announcements->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-stretch">
                    @foreach ($announcements as $announcement)
                        <a href="{{ route('announcements.show', $announcement) }}" class="group p-5 sm:p-6 rounded-md bg-surface-container-lowest border border-outline-variant hover:border-secondary transition-colors duration-state-change flex flex-col gap-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-mono text-mono-md text-secondary tabular-nums">
                                    {{ $announcement->published_at?->copy()->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-accent-container text-on-accent-container font-label text-label-sm">Pengumuman</span>
                            </div>
                            <h2 class="font-title text-title-lg text-on-surface group-hover:text-secondary transition-colors duration-state-change">{{ $announcement->title }}</h2>
                            <p class="font-body text-body-md text-on-surface-variant line-clamp-3">{{ $excerpt($announcement->body, 180) }}</p>
                            <span class="mt-auto pt-2 font-label text-label-lg text-secondary inline-flex items-center gap-1">
                                Baca Selengkapnya
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                            </span>
                        </a>
                    @endforeach
                </div>

                {{ $announcements->links('partials.pagination') }}
            @else
                <x-empty-state
                    icon="campaign"
                    title="{{ $search !== '' ? 'Pengumuman tidak ditemukan' : 'Belum ada pengumuman' }}"
                    description="{{ $search !== '' ? 'Coba gunakan kata kunci lain untuk mencari pengumuman.' : 'Pengumuman terbaru dari kampus akan tampil di bagian ini.' }}"
                />
            @endif
        </div>
    </section>
@endsection

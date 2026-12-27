@extends('layouts.app')

@section('title', 'Berita & Pengumuman — Portal PMB Politeknik Nusantara')

@section('content')
    @php
        $featured = $news->getCollection()->first();
        $remaining = $news->getCollection()->slice(1);
        $excerpt = fn ($text, $limit = 160) => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($text))), $limit);
    @endphp

    <section class="bg-surface-container-low border-b border-outline-variant py-8 sm:py-10">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 flex flex-col lg:flex-row lg:items-end justify-between gap-5 sm:gap-6">
            <div class="flex flex-col gap-2 max-w-2xl">
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface">Berita &amp; Kabar Kampus</h1>
                <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant">
                    Liputan prestasi mahasiswa, kerja sama industri, dan informasi terbaru seputar Penerimaan Mahasiswa Baru 2026.
                </p>
            </div>

            <form method="GET" action="{{ route('news.index') }}" class="w-full lg:w-80 shrink-0" role="search">
                <label class="relative flex items-center">
                    <span class="sr-only">Cari berita</span>
                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari berita atau kategori..." class="w-full pl-10 pr-4 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container">
                </label>
            </form>
        </div>
    </section>

    <section class="py-8 sm:py-12">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 flex flex-col gap-8 sm:gap-10">
            @if ($search !== '')
                <p class="font-body text-body-md text-on-surface-variant">
                    Menampilkan {{ $news->total() }} hasil untuk <span class="font-semibold text-on-surface">"{{ $search }}"</span>.
                    <a href="{{ route('news.index') }}" class="text-secondary hover:underline">Hapus pencarian</a>
                </p>
            @endif

            @if ($featured)
                <a href="{{ route('news.show', $featured) }}" class="grid grid-cols-1 lg:grid-cols-12 rounded-lg overflow-hidden bg-surface-container-lowest border border-outline-variant hover:border-secondary transition-colors duration-state-change">
                    <div class="lg:col-span-6">
                        <x-media-image
                            :image="$featured->image"
                            fallback="images/news_innovation.jpg"
                            :alt="$featured->title"
                            class="w-full h-56 sm:h-80 object-cover"
                        />
                    </div>
                    <div class="lg:col-span-6 p-5 sm:p-8 flex flex-col justify-between gap-4">
                        <div class="flex flex-col gap-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="px-3 py-1 rounded-full bg-accent-container text-on-accent-container font-label text-label-sm whitespace-nowrap">Berita Utama</span>
                                <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">
                                    {{ $featured->published_at?->copy()->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </span>
                            </div>
                            <h2 class="font-headline text-headline-lg-mobile sm:text-headline-md text-on-surface">{{ $featured->title }}</h2>
                            <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant">{{ $excerpt($featured->body, 180) }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 font-label text-label-lg text-secondary">
                            Baca Artikel Lengkap
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </span>
                    </div>
                </a>

                @if ($remaining->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 items-stretch">
                        @foreach ($remaining as $item)
                            <x-article-card
                                :title="$item->title"
                                :url="route('news.show', $item)"
                                :published-at="$item->published_at"
                                :excerpt="$excerpt($item->body, 130)"
                                :image="$item->image"
                                badge="Berita"
                            />
                        @endforeach
                    </div>
                @endif

                {{ $news->links('partials.pagination') }}
            @else
                <x-empty-state
                    icon="newspaper"
                    title="{{ $search !== '' ? 'Berita tidak ditemukan' : 'Belum ada berita' }}"
                    description="{{ $search !== '' ? 'Coba gunakan kata kunci lain untuk mencari berita kampus.' : 'Kabar dan liputan terbaru kampus akan tampil di bagian ini.' }}"
                />
            @endif
        </div>
    </section>
@endsection

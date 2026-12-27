@extends('layouts.app')

@section('title', $news->title.' — Portal PMB Politeknik Nusantara')

@section('content')
    @php
        $paragraphs = array_values(array_filter(
            array_map('trim', preg_split('/\R{2,}/', (string) $news->body)),
            fn ($paragraph) => $paragraph !== ''
        ));
    @endphp

    <section class="py-8 sm:py-10">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <article class="lg:col-span-8 flex flex-col gap-5 sm:gap-6">
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 self-start font-label text-label-lg text-secondary hover:underline">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    Kembali ke Daftar Berita
                </a>

                <div class="flex flex-col gap-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm whitespace-nowrap">Berita Kampus</span>
                        <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">
                            {{ $news->published_at?->copy()->locale('id')->translatedFormat('d F Y') ?? '-' }}
                        </span>
                    </div>
                    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface text-balance">{{ $news->title }}</h1>
                </div>

                <div class="rounded-lg overflow-hidden border border-outline-variant">
                    <x-media-image
                        :image="$news->image"
                        fallback="images/news_innovation.jpg"
                        :alt="$news->title"
                        class="w-full h-56 sm:h-72 md:h-[380px] object-cover"
                    />
                </div>

                <div class="flex flex-col gap-4 max-w-prose">
                    @forelse ($paragraphs as $index => $paragraph)
                        <p class="font-body text-body-md sm:text-body-lg leading-relaxed {{ $index === 0 ? 'text-on-surface' : 'text-on-surface-variant' }}">
                            {!! nl2br(e($paragraph)) !!}
                        </p>
                    @empty
                        <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant">Isi berita belum tersedia.</p>
                    @endforelse
                </div>
            </article>

            <aside class="lg:col-span-4 flex flex-col gap-6">
                <div class="p-5 sm:p-6 rounded-md bg-primary-container text-on-primary flex flex-col gap-4">
                    <h2 class="font-title text-title-lg text-on-primary">Tertarik Kuliah di Politeknik Nusantara?</h2>
                    <p class="font-body text-body-md text-on-primary-container">
                        Pendaftaran PMB Tahun Akademik 2026/2027 masih dibuka. Cek kuota dan syarat jalur seleksinya sekarang.
                    </p>
                    <a href="{{ route('admission-paths.index') }}" class="min-h-[48px] inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
                        Lihat Jalur Seleksi
                    </a>
                </div>

                <div class="p-5 sm:p-6 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col gap-4">
                    <h3 class="font-title text-title-md text-on-surface">Berita Lainnya</h3>
                    @if ($relatedNews->isNotEmpty())
                        <div class="divide-y divide-outline-variant">
                            @foreach ($relatedNews as $item)
                                <a href="{{ route('news.show', $item) }}" class="py-3 block group">
                                    <span class="font-label text-label-sm text-secondary block mb-1">
                                        {{ $item->published_at?->copy()->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                    </span>
                                    <span class="font-title text-title-md text-on-surface group-hover:text-secondary transition-colors duration-state-change">{{ $item->title }}</span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada berita lainnya.</p>
                    @endif
                </div>
            </aside>
        </div>
    </section>
@endsection

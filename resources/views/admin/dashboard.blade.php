@extends('layouts.admin')

@section('title', 'Dashboard Admin — Portal PMB Politeknik Nusantara')

@section('header')
    <div>
        <h1 class="font-headline text-headline-md text-on-surface">Dashboard Penerimaan Mahasiswa Baru</h1>
        <p class="font-body text-body-md text-on-surface-variant">Pantau ringkasan jalur seleksi, peminat baru, dan berita kampus.</p>
    </div>

    @if (auth()->user()->isAdmin())
        <a href="{{ route('admin.admission-paths.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Jalur Seleksi</span>
        </a>
    @endif
@endsection

@section('content')
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <div class="p-5 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col gap-1">
            <span class="font-label text-label-sm text-on-surface-variant">Total Jalur Seleksi</span>
            <span class="font-headline text-headline-lg text-primary-container tabular-nums">{{ number_format($totalPaths, 0, ',', '.') }}</span>
            <span class="font-body text-body-md text-on-surface-variant">Seluruh jalur yang terdaftar</span>
        </div>

        <div class="p-5 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col gap-1">
            <span class="font-label text-label-sm text-on-surface-variant">Peminat Baru</span>
            <span class="font-headline text-headline-lg text-warning tabular-nums">{{ number_format($newInquiries, 0, ',', '.') }}</span>
            <span class="font-body text-body-md text-on-surface-variant">Formulir minat berstatus baru</span>
        </div>

        <div class="p-5 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col gap-1">
            <span class="font-label text-label-sm text-on-surface-variant">Total Berita</span>
            <span class="font-headline text-headline-lg text-primary-container tabular-nums">{{ number_format($totalNews, 0, ',', '.') }}</span>
            <span class="font-body text-body-md text-on-surface-variant">Berita kampus yang tersimpan</span>
        </div>
    </section>

    @if (auth()->user()->isAdmin())
        <section class="flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-headline text-title-lg text-on-surface">Jalur Seleksi Terbaru</h2>
                <a href="{{ route('admin.admission-paths.index') }}" class="font-label text-label-lg text-secondary hover:underline">Kelola Semua Jalur &rarr;</a>
            </div>

            @if ($latestPaths->isNotEmpty())
                <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest">
                    <table class="w-full min-w-[720px] text-left border-collapse">
                        <thead class="bg-surface-container-low border-b border-outline-variant">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Nama Jalur Seleksi</th>
                                <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Periode</th>
                                <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Kuota</th>
                                <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Peminat</th>
                                <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @foreach ($latestPaths as $path)
                                <tr class="hover:bg-surface-container-low">
                                    <td class="px-5 py-3.5 font-title text-title-md text-on-surface">{{ $path->name }}</td>
                                    <td class="px-5 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums whitespace-nowrap">
                                        {{ $path->opens_at?->copy()->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                        &ndash;
                                        {{ $path->closes_at?->copy()->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                    </td>
                                    <td class="px-5 py-3.5 font-mono text-mono-md text-on-surface tabular-nums">{{ number_format($path->quota, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3.5 font-mono text-mono-md text-on-surface tabular-nums">{{ number_format($path->inquiries_count, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3.5">
                                        <x-status-badge :status="$path->status" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-empty-state
                    icon="route"
                    title="Belum ada jalur seleksi"
                    description="Tambahkan jalur seleksi pertama agar calon mahasiswa dapat melihat informasi pendaftaran."
                />
            @endif
        </section>
    @endif
@endsection

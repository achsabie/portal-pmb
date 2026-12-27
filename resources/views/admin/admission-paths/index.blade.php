@extends('layouts.admin')

@section('title', 'Kelola Jalur Seleksi — Admin PMB')

@section('header')
    <div>
        <h1 class="font-headline text-headline-md text-on-surface">Jalur Seleksi</h1>
        <p class="font-body text-body-md text-on-surface-variant">Kelola data jalur seleksi yang tampil di portal penerimaan mahasiswa baru.</p>
    </div>

    <a href="{{ route('admin.admission-paths.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change shrink-0">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
        <span>Tambah Jalur Seleksi</span>
    </a>
@endsection

@section('content')
    <section class="flex flex-col gap-4">
        @if ($paths->isNotEmpty())
            <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest">
                <table class="w-full min-w-[860px] text-left border-collapse">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Nama Jalur Seleksi</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Periode</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Kuota</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Peminat</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Status</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($paths as $path)
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-title text-title-md text-on-surface">{{ $path->name }}</span>
                                        <span class="font-mono text-mono-md text-on-surface-variant">{{ $path->slug }}</span>
                                    </div>
                                </td>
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
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('admin.admission-paths.edit', $path) }}" class="font-label text-label-lg text-secondary hover:underline">Ubah</a>

                                        @if ($path->inquiries_count > 0)
                                            <span class="font-body text-label-sm text-on-surface-variant whitespace-nowrap">Tidak dapat dihapus (ada peminat)</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.admission-paths.destroy', $path) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jalur seleksi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-label text-label-lg text-error hover:underline">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="font-body text-body-md text-on-surface-variant">
                    Menampilkan {{ $paths->firstItem() }}&ndash;{{ $paths->lastItem() }} dari {{ $paths->total() }} jalur seleksi
                </p>
                {{ $paths->links('partials.pagination') }}
            </div>
        @else
            <x-empty-state
                icon="route"
                title="Belum ada jalur seleksi"
                description="Tambahkan jalur seleksi pertama agar calon mahasiswa dapat melihat informasi pendaftaran."
            />
        @endif
    </section>
@endsection

@extends('layouts.admin')

@section('title', 'Kelola Berita — Admin PMB')

@section('header')
    <div>
        <h1 class="font-headline text-headline-md text-on-surface">Kelola Berita</h1>
        <p class="font-body text-body-md text-on-surface-variant">Tambah, ubah, dan hapus berita kampus yang tampil di portal.</p>
    </div>

    <a href="{{ route('admin.news.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change shrink-0">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
        <span>Tambah Berita</span>
    </a>
@endsection

@section('content')
    <section class="flex flex-col gap-4">
        @if ($news->isNotEmpty())
            <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest">
                <table class="w-full min-w-[720px] text-left border-collapse">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Judul Berita</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Tanggal Publikasi</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($news as $item)
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-title text-title-md text-on-surface">{{ $item->title }}</span>
                                        <span class="font-mono text-mono-md text-on-surface-variant">{{ $item->slug }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums whitespace-nowrap">
                                    {{ $item->published_at?->copy()->locale('id')->translatedFormat('d M Y H:i') ?? 'Belum dijadwalkan' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('admin.news.edit', $item) }}" class="font-label text-label-lg text-secondary hover:underline">Ubah</a>

                                        <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-label text-label-lg text-error hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="font-body text-body-md text-on-surface-variant">
                    Menampilkan {{ $news->firstItem() }}&ndash;{{ $news->lastItem() }} dari {{ $news->total() }} berita
                </p>
                {{ $news->links('partials.pagination') }}
            </div>
        @else
            <x-empty-state
                icon="newspaper"
                title="Belum ada berita"
                description="Tambahkan berita pertama agar informasi terbaru kampus tampil di portal."
            />
        @endif
    </section>
@endsection

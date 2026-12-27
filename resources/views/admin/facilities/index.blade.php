@extends('layouts.admin')

@section('title', 'Kelola Fasilitas — Admin PMB')

@section('header')
    <div>
        <h1 class="font-headline text-headline-md text-on-surface">Kelola Fasilitas</h1>
        <p class="font-body text-body-md text-on-surface-variant">Tambah, ubah, dan hapus fasilitas kampus yang tampil di portal.</p>
    </div>

    <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change shrink-0">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
        <span>Tambah Fasilitas</span>
    </a>
@endsection

@section('content')
    <section class="flex flex-col gap-4">
        @if ($facilities->isNotEmpty())
            <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest">
                <table class="w-full min-w-[720px] text-left border-collapse">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Nama Fasilitas</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Deskripsi</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($facilities as $facility)
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-title text-title-md text-on-surface">{{ $facility->name }}</span>
                                        <span class="font-mono text-mono-md text-on-surface-variant">{{ $facility->slug }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 font-body text-body-md text-on-surface-variant max-w-md">
                                    {{ \Illuminate\Support\Str::limit($facility->description, 100) }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="font-label text-label-lg text-secondary hover:underline">Ubah</a>

                                        <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus fasilitas ini?');">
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
                    Menampilkan {{ $facilities->firstItem() }}&ndash;{{ $facilities->lastItem() }} dari {{ $facilities->total() }} fasilitas
                </p>
                {{ $facilities->links('partials.pagination') }}
            </div>
        @else
            <x-empty-state
                icon="apartment"
                title="Belum ada fasilitas"
                description="Tambahkan fasilitas pertama agar informasi sarana kampus tampil di portal."
            />
        @endif
    </section>
@endsection

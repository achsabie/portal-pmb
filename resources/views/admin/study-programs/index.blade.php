@extends('layouts.admin')

@section('title', 'Kelola Program Studi — Admin PMB')

@section('header')
    <div>
        <h1 class="font-headline text-headline-md text-on-surface">Program Studi</h1>
        <p class="font-body text-body-md text-on-surface-variant">Kelola data program studi yang tampil di portal penerimaan mahasiswa baru.</p>
    </div>

    <a href="{{ route('admin.study-programs.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change shrink-0">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
        <span>Tambah Program Studi</span>
    </a>
@endsection

@section('content')
    <section class="flex flex-col gap-4">
        @if ($studyPrograms->isNotEmpty())
            <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest">
                <table class="w-full min-w-[760px] text-left border-collapse">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Nama Program Studi</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Jenjang</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Peminat</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($studyPrograms as $program)
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-title text-title-md text-on-surface">{{ $program->name }}</span>
                                        <span class="font-mono text-mono-md text-on-surface-variant">{{ $program->slug }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 font-label text-label-lg text-on-surface">{{ $program->degree }}</td>
                                <td class="px-5 py-3.5 font-mono text-mono-md text-on-surface tabular-nums">{{ number_format($program->inquiries_count, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('admin.study-programs.edit', $program) }}" class="font-label text-label-lg text-secondary hover:underline">Ubah</a>

                                        @if ($program->inquiries_count > 0)
                                            <span class="font-body text-label-sm text-on-surface-variant whitespace-nowrap">Tidak dapat dihapus (ada peminat)</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus program studi ini?');">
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
                    Menampilkan {{ $studyPrograms->firstItem() }}&ndash;{{ $studyPrograms->lastItem() }} dari {{ $studyPrograms->total() }} program studi
                </p>
                {{ $studyPrograms->links('partials.pagination') }}
            </div>
        @else
            <x-empty-state
                icon="school"
                title="Belum ada program studi"
                description="Tambahkan program studi pertama agar pilihan prodi tampil di portal."
            />
        @endif
    </section>
@endsection

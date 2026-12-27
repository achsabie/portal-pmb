@extends('layouts.admin')

@section('title', 'Kelola Peminat — Admin PMB')

@section('header')
    <div>
        <h1 class="font-headline text-headline-md text-on-surface">Kelola Peminat</h1>
        <p class="font-body text-body-md text-on-surface-variant">Tinjau, filter, dan tindak lanjuti formulir minat calon mahasiswa.</p>
    </div>
@endsection

@section('content')
    @php
        $inputClass = 'w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container';
        $hasFilter = $selectedPathId !== null || $selectedStatus !== '';
        $emptyDescription = $hasFilter
            ? 'Tidak ada peminat yang sesuai dengan filter saat ini. Coba ubah atau reset filter.'
            : 'Formulir minat yang dikirim calon mahasiswa akan tampil di sini.';
    @endphp

    <section class="flex flex-col gap-4 sm:gap-5">
        <form method="GET" action="{{ route('admin.inquiries.index') }}" class="p-4 sm:p-5 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col md:flex-row md:items-end gap-4">
            <label class="flex flex-col gap-1.5 flex-1 min-w-0">
                <span class="font-label text-label-lg text-on-surface">Filter Jalur Seleksi</span>
                <select name="admission_path_id" class="{{ $inputClass }}">
                    <option value="">Semua jalur</option>
                    @foreach ($paths as $path)
                        <option value="{{ $path->id }}" @selected((string) $selectedPathId === (string) $path->id)>{{ $path->name }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5 flex-1 min-w-0">
                <span class="font-label text-label-lg text-on-surface">Filter Status</span>
                <select name="status" class="{{ $inputClass }}">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Inquiry::STATUSES as $status)
                        <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>

            <div class="flex items-center gap-3">
                <button type="submit" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_alt</span>
                    <span>Terapkan</span>
                </button>

                @if ($hasFilter)
                    <a href="{{ route('admin.inquiries.index') }}" class="min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded border border-outline text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if ($inquiries->isNotEmpty())
            <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest">
                <table class="w-full min-w-[980px] text-left border-collapse">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Nama Peminat</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Kontak</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Jalur Seleksi</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Program Studi</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Tanggal Masuk</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Status</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($inquiries as $inquiry)
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-title text-title-md text-on-surface">{{ $inquiry->name }}</span>
                                        <span class="font-body text-label-sm text-on-surface-variant">{{ $inquiry->school }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="font-body text-body-md text-on-surface">{{ $inquiry->email }}</span>
                                        <span class="font-mono text-mono-md text-on-surface-variant">{{ $inquiry->phone }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 font-body text-body-md text-on-surface">{{ $inquiry->admissionPath?->name ?? '-' }}</td>
                                <td class="px-5 py-3.5 font-body text-body-md text-on-surface">
                                    {{ $inquiry->studyProgram ? $inquiry->studyProgram->degree.' '.$inquiry->studyProgram->name : '-' }}
                                </td>
                                <td class="px-5 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums whitespace-nowrap">
                                    {{ $inquiry->created_at?->copy()->locale('id')->translatedFormat('d M Y H:i') ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-status-badge :status="$inquiry->status" />
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end">
                                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="font-label text-label-lg text-secondary hover:underline">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="font-body text-body-md text-on-surface-variant">
                    Menampilkan {{ $inquiries->firstItem() }}&ndash;{{ $inquiries->lastItem() }} dari {{ $inquiries->total() }} peminat
                </p>
                {{ $inquiries->links('partials.pagination') }}
            </div>
        @else
            <x-empty-state
                icon="group"
                title="Belum ada peminat"
                :description="$emptyDescription"
            />
        @endif
    </section>
@endsection

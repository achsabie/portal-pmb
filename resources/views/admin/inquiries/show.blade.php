@extends('layouts.admin')

@section('title', 'Detail Peminat — Admin PMB')

@section('header')
    <div class="flex flex-col gap-1">
        <a href="{{ route('admin.inquiries.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-secondary hover:underline self-start mb-1">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            Kembali ke Kelola Peminat
        </a>
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="font-headline text-headline-md text-on-surface">Detail Peminat</h1>
            <x-status-badge :status="$inquiry->status" />
        </div>
        <p class="font-body text-body-md text-on-surface-variant">{{ $inquiry->name }} &middot; {{ $inquiry->email }}</p>
    </div>
@endsection

@section('content')
    @php
        $selectClass = 'w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container';
        $errorClass = 'font-body text-label-sm text-error';
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6 items-start">
        <section class="lg:col-span-2 p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col gap-5">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
                </span>
                <h2 class="font-headline text-title-lg sm:text-headline-md text-on-surface">Data Calon Mahasiswa</h2>
            </div>

            <dl class="divide-y divide-outline-variant">
                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="font-label text-label-lg text-on-surface-variant">Nama Lengkap</dt>
                    <dd class="sm:col-span-2 font-body text-body-md text-on-surface">{{ $inquiry->name }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="font-label text-label-lg text-on-surface-variant">Alamat Email</dt>
                    <dd class="sm:col-span-2 font-body text-body-md text-on-surface break-all">
                        <a href="mailto:{{ $inquiry->email }}" class="text-secondary hover:underline">{{ $inquiry->email }}</a>
                    </dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="font-label text-label-lg text-on-surface-variant">Nomor WhatsApp</dt>
                    <dd class="sm:col-span-2 font-mono text-mono-md text-on-surface tabular-nums">{{ $inquiry->phone }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="font-label text-label-lg text-on-surface-variant">Asal Sekolah</dt>
                    <dd class="sm:col-span-2 font-body text-body-md text-on-surface">{{ $inquiry->school }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="font-label text-label-lg text-on-surface-variant">Program Studi</dt>
                    <dd class="sm:col-span-2 font-body text-body-md text-on-surface">
                        {{ $inquiry->studyProgram ? $inquiry->studyProgram->degree.' '.$inquiry->studyProgram->name : '-' }}
                    </dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="font-label text-label-lg text-on-surface-variant">Jalur Seleksi</dt>
                    <dd class="sm:col-span-2 font-body text-body-md text-on-surface">{{ $inquiry->admissionPath?->name ?? '-' }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="font-label text-label-lg text-on-surface-variant">Pesan</dt>
                    <dd class="sm:col-span-2 font-body text-body-md text-on-surface whitespace-pre-line">{{ filled($inquiry->message) ? $inquiry->message : 'Tidak ada pesan.' }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                    <dt class="font-label text-label-lg text-on-surface-variant">Waktu Kirim</dt>
                    <dd class="sm:col-span-2 font-mono text-mono-md text-on-surface-variant tabular-nums">
                        {{ $inquiry->created_at?->copy()->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}
                    </dd>
                </div>
            </dl>
        </section>

        <aside class="flex flex-col gap-5">
            <div class="p-5 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded bg-accent-container text-on-accent-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">flag</span>
                    </span>
                    <h2 class="font-title text-title-lg text-on-surface">Ubah Status</h2>
                </div>

                <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="flex flex-col gap-3">
                    @csrf
                    @method('PATCH')

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-on-surface">Status Tindak Lanjut</span>
                        <select name="status" class="{{ $selectClass }}">
                            @foreach (\App\Models\Inquiry::STATUSES as $status)
                                <option value="{{ $status }}" @selected(old('status', $inquiry->status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <span class="{{ $errorClass }}">{{ $message }}</span>
                        @enderror
                    </label>

                    <button type="submit" class="min-h-[48px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                        <span>Simpan Status</span>
                    </button>
                </form>
            </div>

            <div class="p-5 rounded-md bg-surface-container-lowest border border-error-container flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded bg-error-container text-on-error-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">delete</span>
                    </span>
                    <h2 class="font-title text-title-lg text-on-surface">Hapus Peminat</h2>
                </div>

                <p class="font-body text-body-md text-on-surface-variant">Data peminat yang dihapus tidak dapat dikembalikan.</p>

                <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data peminat ini?');">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded border border-error text-error font-label text-label-lg hover:bg-error-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                        <span>Hapus Peminat</span>
                    </button>
                </form>
            </div>
        </aside>
    </div>
@endsection

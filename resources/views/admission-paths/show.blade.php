@extends('layouts.app')

@section('title', $admissionPath->name.' — Portal PMB Politeknik Nusantara')

@section('content')
    @php
        $isOpen = $admissionPath->status === \App\Models\AdmissionPath::STATUS_OPEN;
        $fee = (float) $admissionPath->fee;
        $feeLabel = $fee <= 0 ? 'Gratis (Rp 0)' : 'Rp '.number_format($fee, 0, ',', '.');
        $opensLabel = $admissionPath->opens_at?->copy()->locale('id')->translatedFormat('d F Y') ?? '-';
        $closesLabel = $admissionPath->closes_at?->copy()->locale('id')->translatedFormat('d F Y') ?? '-';
        $requirementLines = filled($admissionPath->requirements)
            ? array_values(array_filter(array_map(
                fn ($line) => trim(preg_replace('/^\s*\d+[\.\)]\s*/', '', $line)),
                preg_split('/\R+/', $admissionPath->requirements)
            ), fn ($line) => $line !== ''))
            : [];
    @endphp

    <section class="bg-surface-container-low border-b border-outline-variant py-6 sm:py-10">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 flex flex-col gap-4">
            <a href="{{ route('admission-paths.index') }}" class="inline-flex items-center gap-1.5 self-start font-label text-label-lg text-secondary hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                Kembali ke Daftar Jalur Seleksi
            </a>

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 sm:gap-6">
                <div class="flex flex-col gap-2">
                    <div class="flex flex-wrap items-center gap-3">
                        <x-status-badge :status="$admissionPath->status" />
                        <span class="font-mono text-mono-md text-on-surface-variant">Kuota {{ number_format($admissionPath->quota, 0, ',', '.') }} kursi</span>
                    </div>
                    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface">{{ $admissionPath->name }}</h1>
                    <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant max-w-2xl">
                        {{ $admissionPath->description }}
                    </p>
                </div>

                <div class="shrink-0">
                    @if ($isOpen)
                        <a href="{{ route('inquiries.create', ['jalur' => $admissionPath->slug]) }}" class="w-full lg:w-auto min-h-[52px] inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">edit_document</span>
                            Saya Berminat Jalur Ini
                        </a>
                    @else
                        <button type="button" disabled class="w-full lg:w-auto min-h-[52px] inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded bg-surface-variant text-on-surface-variant font-label text-label-lg cursor-not-allowed opacity-75">
                            {{ $admissionPath->status === \App\Models\AdmissionPath::STATUS_UPCOMING ? 'Pendaftaran Belum Dibuka' : 'Pendaftaran Ditutup' }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="py-8 sm:py-12">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            <div class="lg:col-span-8 flex flex-col gap-6 sm:gap-8">
                <div class="p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col gap-4 sm:gap-5">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">fact_check</span>
                        </span>
                        <h2 class="font-headline text-title-lg sm:text-headline-md text-on-surface">Persyaratan Pendaftaran</h2>
                    </div>

                    @if (count($requirementLines) > 0)
                        <ul class="flex flex-col gap-3.5">
                            @foreach ($requirementLines as $line)
                                <li class="flex items-start gap-3">
                                    <span class="material-symbols-outlined text-[20px] text-success shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                    <span class="font-body text-body-md sm:text-body-lg text-on-surface-variant">{{ $line }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="font-body text-body-md text-on-surface-variant">Persyaratan pendaftaran belum tersedia.</p>
                    @endif
                </div>

                <div class="p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col gap-4 sm:gap-5">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded bg-accent-container text-on-accent-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">event_note</span>
                        </span>
                        <h2 class="font-headline text-title-lg sm:text-headline-md text-on-surface">Jadwal Pendaftaran</h2>
                    </div>

                    <div class="divide-y divide-outline-variant">
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4">
                            <span class="font-title text-title-md text-on-surface">Pendaftaran Dibuka</span>
                            <span class="font-mono text-mono-md text-secondary tabular-nums">{{ $opensLabel }}</span>
                        </div>
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4">
                            <span class="font-title text-title-md text-on-surface">Batas Akhir Pendaftaran</span>
                            <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $closesLabel }}</span>
                        </div>
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4">
                            <span class="font-title text-title-md text-on-surface">Status Saat Ini</span>
                            <x-status-badge :status="$admissionPath->status" />
                        </div>
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-6">
                <div class="p-5 sm:p-6 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col gap-5">
                    <h2 class="font-title text-title-lg text-on-surface">Ringkasan Kuota &amp; Biaya</h2>

                    <div class="p-4 rounded bg-surface-container-low flex flex-col gap-1">
                        <span class="font-label text-label-sm text-on-surface-variant">Total Kuota Jalur</span>
                        <span class="font-headline text-headline-md text-primary-container tabular-nums">{{ number_format($admissionPath->quota, 0, ',', '.') }} Kursi</span>
                        <span class="font-body text-body-md text-on-surface-variant">Tersedia untuk jalur seleksi ini</span>
                    </div>

                    <div class="p-4 rounded bg-surface-container-low flex flex-col gap-1">
                        <span class="font-label text-label-sm text-on-surface-variant">Biaya Pendaftaran</span>
                        <span class="font-headline text-headline-md tabular-nums {{ $fee <= 0 ? 'text-success' : 'text-primary-container' }}">{{ $feeLabel }}</span>
                        <span class="font-body text-body-md text-on-surface-variant">
                            {{ $fee <= 0 ? 'Tidak ada biaya pendaftaran untuk jalur ini' : 'Biaya pendaftaran jalur seleksi' }}
                        </span>
                    </div>

                    <div class="p-4 rounded bg-surface-container-low flex flex-col gap-1">
                        <span class="font-label text-label-sm text-on-surface-variant">Periode Pendaftaran</span>
                        <span class="font-title text-title-md text-on-surface tabular-nums">{{ $opensLabel }} &ndash; {{ $closesLabel }}</span>
                        <span class="font-body text-body-md text-on-surface-variant">Tersedia {{ $studyProgramCount }} pilihan program studi</span>
                    </div>

                    @if ($isOpen)
                        <a href="{{ route('inquiries.create', ['jalur' => $admissionPath->slug]) }}" class="w-full min-h-[48px] inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">edit_document</span>
                            Isi Form Minat Sekarang
                        </a>
                    @else
                        <button type="button" disabled class="w-full min-h-[48px] inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded bg-surface-variant text-on-surface-variant font-label text-label-lg cursor-not-allowed opacity-75">
                            {{ $admissionPath->status === \App\Models\AdmissionPath::STATUS_UPCOMING ? 'Belum Dibuka' : 'Pendaftaran Ditutup' }}
                        </button>
                    @endif
                </div>
            </aside>
        </div>
    </section>
@endsection

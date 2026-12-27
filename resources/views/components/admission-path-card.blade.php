@props([
    'path',
])

@php
    $isOpen = $path->status === \App\Models\AdmissionPath::STATUS_OPEN;
    $isUpcoming = $path->status === \App\Models\AdmissionPath::STATUS_UPCOMING;
    $isClosed = $path->status === \App\Models\AdmissionPath::STATUS_CLOSED;
    $fee = (float) $path->fee;
    $feeLabel = $fee <= 0 ? 'Gratis Biaya Pendaftaran' : 'Biaya Daftar Rp '.number_format($fee, 0, ',', '.');
    $closesLabel = $path->closes_at?->copy()->locale('id')->translatedFormat('d F Y') ?? '-';
    $opensLabel = $path->opens_at?->copy()->locale('id')->translatedFormat('d F Y') ?? '-';

    $dateRowClass = match ($path->status) {
        \App\Models\AdmissionPath::STATUS_OPEN => 'bg-surface-container-low',
        \App\Models\AdmissionPath::STATUS_UPCOMING => 'bg-warning-container/40',
        default => 'bg-error-container/50',
    };
    $dateLabelClass = match ($path->status) {
        \App\Models\AdmissionPath::STATUS_OPEN => 'text-on-surface-variant',
        \App\Models\AdmissionPath::STATUS_UPCOMING => 'text-on-warning-container',
        default => 'text-on-error-container',
    };
    $dateValueClass = match ($path->status) {
        \App\Models\AdmissionPath::STATUS_OPEN => 'text-primary-container',
        \App\Models\AdmissionPath::STATUS_UPCOMING => 'text-on-warning-container',
        default => 'text-on-error-container',
    };
    $dateIconClass = match ($path->status) {
        \App\Models\AdmissionPath::STATUS_OPEN => 'text-secondary',
        \App\Models\AdmissionPath::STATUS_UPCOMING => 'text-warning',
        default => 'text-error',
    };
@endphp

<article {{ $attributes->merge(['class' => 'h-full p-5 sm:p-6 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col justify-between gap-5']) }}>
    <div>
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <x-status-badge :status="$path->status" />
            <span class="font-mono text-mono-md text-on-surface-variant tabular-nums whitespace-nowrap">
                Kuota {{ number_format($path->quota, 0, ',', '.') }}
            </span>
        </div>

        <h2 class="font-title text-title-lg text-on-surface mb-2">{{ $path->name }}</h2>
        <p class="font-body text-body-md text-on-surface-variant mb-4 line-clamp-3">{{ $path->description }}</p>

        <div class="flex flex-col gap-2 text-on-surface-variant">
            <div class="px-3 py-2 rounded {{ $dateRowClass }} flex items-center justify-between gap-2">
                <span class="font-label text-label-sm {{ $dateLabelClass }} flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] {{ $dateIconClass }}" aria-hidden="true">event_busy</span>
                    {{ $isClosed ? 'Sudah Tutup' : 'Tanggal Tutup' }}
                </span>
                <span class="font-mono text-mono-md {{ $dateValueClass }} font-semibold tabular-nums">{{ $closesLabel }}</span>
            </div>

            <p class="font-body text-body-md flex items-start gap-2">
                <span class="material-symbols-outlined text-[18px] text-secondary shrink-0" aria-hidden="true">calendar_today</span>
                <span>Periode: {{ $opensLabel }} &ndash; {{ $closesLabel }}</span>
            </p>
            <p class="font-body text-body-md flex items-start gap-2">
                <span class="material-symbols-outlined text-[18px] text-secondary shrink-0" aria-hidden="true">payments</span>
                <span>{{ $feeLabel }}</span>
            </p>
        </div>
    </div>

    <footer class="pt-4 border-t border-outline-variant flex items-center justify-between gap-3">
        @if ($isClosed)
            <button type="button" disabled class="w-full min-h-[44px] sm:min-h-0 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-surface-variant text-on-surface-variant font-label text-label-lg cursor-not-allowed opacity-75">
                Pendaftaran Ditutup
            </button>
        @elseif ($isUpcoming)
            <a href="{{ route('admission-paths.show', $path) }}" class="w-full min-h-[44px] sm:min-h-0 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded border border-outline bg-surface-container-lowest text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                Lihat Detail &amp; Jadwal
            </a>
        @else
            <a href="{{ route('admission-paths.show', $path) }}" class="w-full min-h-[44px] sm:min-h-0 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
                Lihat Detail Jalur
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        @endif
    </footer>
</article>

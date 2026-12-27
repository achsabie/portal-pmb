@props([
    'program',
])

@php
    $degree = $program->degree;
    $degreeLabel = match ($degree) {
        'D4' => 'D4 Sarjana Terapan',
        'D3' => 'D3 Ahli Madya',
        default => $degree,
    };
    $badgeClass = strtoupper((string) $degree) === 'D4'
        ? 'bg-secondary-container text-on-secondary-container'
        : 'bg-accent-container text-on-accent-container';
@endphp

<article {{ $attributes->merge(['class' => 'h-full p-6 rounded-md bg-surface-container-lowest border border-outline-variant flex flex-col justify-between gap-4']) }}>
    <div>
        <span class="inline-flex px-2.5 py-0.5 rounded-full {{ $badgeClass }} font-label text-label-sm mb-3">
            {{ $degreeLabel }}
        </span>
        <h3 class="font-title text-title-lg text-on-surface mb-2">{{ $program->name }}</h3>
        <p class="font-body text-body-md text-on-surface-variant">{{ $program->description }}</p>
    </div>
    <span class="font-mono text-mono-md text-secondary tabular-nums">Jenjang {{ $degree }}</span>
</article>

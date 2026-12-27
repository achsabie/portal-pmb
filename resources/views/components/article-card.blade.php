@props([
    'title',
    'url',
    'publishedAt' => null,
    'excerpt' => null,
    'image' => null,
    'badge' => null,
    'fallback' => 'images/news_innovation.jpg',
])

@php
    $dateLabel = $publishedAt?->copy()->locale('id')->translatedFormat('d F Y');
@endphp

<a href="{{ $url }}" {{ $attributes->merge(['class' => 'group h-full flex flex-col rounded-md overflow-hidden bg-surface-container-lowest border border-outline-variant hover:border-secondary transition-colors duration-state-change']) }}>
    <x-media-image
        :image="$image"
        :fallback="$fallback"
        :alt="$title"
        class="w-full h-44 object-cover"
    />

    <div class="p-5 flex-1 flex flex-col justify-between gap-3">
        <div>
            <span class="font-label text-label-sm text-secondary mb-1.5 block">
                {{ $dateLabel ?? '-' }}@if ($badge) &bull; {{ $badge }}@endif
            </span>
            <h3 class="font-title text-title-lg text-on-surface group-hover:text-secondary transition-colors duration-state-change mb-2">
                {{ $title }}
            </h3>
            @if (filled($excerpt))
                <p class="font-body text-body-md text-on-surface-variant line-clamp-2">{{ $excerpt }}</p>
            @endif
        </div>
        <span class="font-label text-label-lg text-secondary inline-flex items-center gap-1">
            Baca Selengkapnya
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
        </span>
    </div>
</a>

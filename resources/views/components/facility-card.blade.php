@props([
    'facility',
])

@php
    $fallbacks = [
        'perpustakaan' => 'images/library_campus.jpg',
        'laboratorium-komputer' => 'images/lab_robotics.jpg',
        'asrama-mahasiswa' => 'images/hero_campus.jpg',
        'kantin' => 'images/library_campus.jpg',
    ];
    $fallback = $fallbacks[$facility->slug] ?? 'images/hero_campus.jpg';
@endphp

<article {{ $attributes->merge(['class' => 'h-full rounded-md overflow-hidden border border-outline-variant bg-surface-container-lowest flex flex-col']) }}>
    <x-media-image
        :image="$facility->image"
        :fallback="$fallback"
        :alt="$facility->name"
        class="w-full h-48 object-cover"
    />
    <div class="p-5 flex flex-col gap-2">
        <h3 class="font-title text-title-lg text-on-surface">{{ $facility->name }}</h3>
        <p class="font-body text-body-md text-on-surface-variant">{{ $facility->description }}</p>
    </div>
</article>

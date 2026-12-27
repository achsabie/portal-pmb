@props([
    'icon' => 'inbox',
    'title' => 'Belum ada data',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'p-8 rounded-md bg-surface-container-lowest border border-dashed border-outline-variant flex flex-col items-center text-center gap-2']) }}>
    <span class="material-symbols-outlined text-[32px] text-outline" aria-hidden="true">{{ $icon }}</span>
    <p class="font-title text-title-md text-on-surface">{{ $title }}</p>
    @if (filled($description))
        <p class="font-body text-body-md text-on-surface-variant max-w-md">{{ $description }}</p>
    @endif
</div>

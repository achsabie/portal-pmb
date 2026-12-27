@props([
    'status',
])

@php
    $variants = match ($status) {
        \App\Models\AdmissionPath::STATUS_OPEN => [
            'class' => 'bg-success-container text-on-success-container',
            'dot' => 'bg-success',
        ],
        \App\Models\AdmissionPath::STATUS_UPCOMING => [
            'class' => 'bg-warning-container text-on-warning-container',
            'dot' => 'bg-warning',
        ],
        default => [
            'class' => 'bg-error-container text-on-error-container',
            'dot' => 'bg-error',
        ],
    };
@endphp

<span
    {{ $attributes->merge([
        'class' => 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label text-label-sm whitespace-nowrap '.$variants['class'],
    ]) }}
    role="status"
>
    <span class="w-2 h-2 rounded-full {{ $variants['dot'] }}" aria-hidden="true"></span>
    <span>{{ $status }}</span>
</span>

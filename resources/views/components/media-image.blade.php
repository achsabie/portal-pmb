@props([
    'image' => null,
    'fallback' => 'images/hero_campus.jpg',
    'alt' => '',
])

@php
    if (filled($image)) {
        if (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://', '/'])) {
            $src = $image;
        } elseif (\Illuminate\Support\Str::startsWith($image, 'images/')) {
            $src = asset($image);
        } else {
            $src = \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads_disk'))->url($image);
        }
    } else {
        $src = asset($fallback);
    }
@endphp

<img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes }} />

@extends('layouts.admin')

@section('title', 'Ubah Fasilitas — Admin PMB')

@section('header')
    <div class="flex flex-col gap-1">
        <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-secondary hover:underline self-start mb-1">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            Kembali ke Kelola Fasilitas
        </a>
        <h1 class="font-headline text-headline-md text-on-surface">Ubah Fasilitas</h1>
        <p class="font-body text-body-md text-on-surface-variant">
            Slug saat ini: <span class="font-mono text-mono-md">{{ $facility->slug }}</span>. Slug dibuat ulang otomatis jika nama fasilitas diubah.
        </p>
    </div>
@endsection

@section('content')
    <div class="max-w-3xl p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant">
        @include('admin.facilities._form', [
            'action' => route('admin.facilities.update', $facility),
            'method' => 'PUT',
            'submitLabel' => 'Perbarui Fasilitas',
        ])
    </div>
@endsection

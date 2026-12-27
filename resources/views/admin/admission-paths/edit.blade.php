@extends('layouts.admin')

@section('title', 'Ubah Jalur Seleksi — Admin PMB')

@section('header')
    <div class="flex flex-col gap-1">
        <a href="{{ route('admin.admission-paths.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-secondary hover:underline self-start mb-1">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            Kembali ke Jalur Seleksi
        </a>
        <h1 class="font-headline text-headline-md text-on-surface">Ubah Jalur Seleksi</h1>
        <p class="font-body text-body-md text-on-surface-variant">
            Slug saat ini: <span class="font-mono text-mono-md">{{ $admissionPath->slug }}</span>. Slug dibuat ulang otomatis jika nama jalur diubah.
        </p>
    </div>
@endsection

@section('content')
    <div class="max-w-3xl p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant">
        @include('admin.admission-paths._form', [
            'action' => route('admin.admission-paths.update', $admissionPath),
            'method' => 'PUT',
            'submitLabel' => 'Perbarui Jalur Seleksi',
        ])
    </div>
@endsection

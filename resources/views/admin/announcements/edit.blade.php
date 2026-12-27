@extends('layouts.admin')

@section('title', 'Ubah Pengumuman — Admin PMB')

@section('header')
    <div class="flex flex-col gap-1">
        <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-secondary hover:underline self-start mb-1">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            Kembali ke Kelola Pengumuman
        </a>
        <h1 class="font-headline text-headline-md text-on-surface">Ubah Pengumuman</h1>
        <p class="font-body text-body-md text-on-surface-variant">
            Slug saat ini: <span class="font-mono text-mono-md">{{ $announcement->slug }}</span>. Slug dibuat ulang otomatis jika judul pengumuman diubah.
        </p>
    </div>
@endsection

@section('content')
    <div class="max-w-3xl p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant">
        @include('admin.announcements._form', [
            'action' => route('admin.announcements.update', $announcement),
            'method' => 'PUT',
            'submitLabel' => 'Perbarui Pengumuman',
        ])
    </div>
@endsection

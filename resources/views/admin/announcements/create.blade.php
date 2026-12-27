@extends('layouts.admin')

@section('title', 'Tambah Pengumuman — Admin PMB')

@section('header')
    <div class="flex flex-col gap-1">
        <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-secondary hover:underline self-start mb-1">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            Kembali ke Kelola Pengumuman
        </a>
        <h1 class="font-headline text-headline-md text-on-surface">Tambah Pengumuman</h1>
        <p class="font-body text-body-md text-on-surface-variant">Lengkapi isi pengumuman baru. Slug dibuat otomatis dari judul pengumuman.</p>
    </div>
@endsection

@section('content')
    <div class="max-w-3xl p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant">
        @include('admin.announcements._form', [
            'action' => route('admin.announcements.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Pengumuman',
        ])
    </div>
@endsection

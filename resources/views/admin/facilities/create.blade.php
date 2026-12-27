@extends('layouts.admin')

@section('title', 'Tambah Fasilitas — Admin PMB')

@section('header')
    <div class="flex flex-col gap-1">
        <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-secondary hover:underline self-start mb-1">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            Kembali ke Kelola Fasilitas
        </a>
        <h1 class="font-headline text-headline-md text-on-surface">Tambah Fasilitas</h1>
        <p class="font-body text-body-md text-on-surface-variant">Lengkapi data fasilitas baru. Slug dibuat otomatis dari nama fasilitas.</p>
    </div>
@endsection

@section('content')
    <div class="max-w-3xl p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant">
        @include('admin.facilities._form', [
            'action' => route('admin.facilities.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Fasilitas',
        ])
    </div>
@endsection

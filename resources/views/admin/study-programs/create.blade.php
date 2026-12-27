@extends('layouts.admin')

@section('title', 'Tambah Program Studi — Admin PMB')

@section('header')
    <div class="flex flex-col gap-1">
        <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-secondary hover:underline self-start mb-1">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            Kembali ke Program Studi
        </a>
        <h1 class="font-headline text-headline-md text-on-surface">Tambah Program Studi</h1>
        <p class="font-body text-body-md text-on-surface-variant">Lengkapi data program studi baru. Slug dibuat otomatis dari nama program studi.</p>
    </div>
@endsection

@section('content')
    <div class="max-w-3xl p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant">
        @include('admin.study-programs._form', [
            'action' => route('admin.study-programs.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Program Studi',
        ])
    </div>
@endsection

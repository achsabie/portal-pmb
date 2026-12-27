@extends('layouts.admin')

@section('title', 'Tambah Pengguna — Admin PMB')

@section('header')
    <div class="flex flex-col gap-1">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-secondary hover:underline self-start mb-1">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            Kembali ke Pengguna
        </a>
        <h1 class="font-headline text-headline-md text-on-surface">Tambah Pengguna</h1>
        <p class="font-body text-body-md text-on-surface-variant">Buat akun baru untuk admin atau editor panel PMB.</p>
    </div>
@endsection

@section('content')
    <div class="max-w-3xl p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant">
        @include('admin.users._form', [
            'action' => route('admin.users.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Pengguna',
        ])
    </div>
@endsection

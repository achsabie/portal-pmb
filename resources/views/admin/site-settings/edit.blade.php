@extends('layouts.admin')

@section('title', 'Profil Kampus — Admin PMB')

@section('header')
    <div>
        <h1 class="font-headline text-headline-md text-on-surface">Profil Kampus</h1>
        <p class="font-body text-body-md text-on-surface-variant">Perbarui sambutan, visi, dan misi kampus yang tampil di beranda portal.</p>
    </div>
@endsection

@section('content')
    @php
        $inputClass = 'w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container';
        $labelClass = 'font-label text-label-lg text-on-surface';
        $errorClass = 'font-body text-label-sm text-error';
    @endphp

    <div class="max-w-3xl p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant">
        <form method="POST" action="{{ route('admin.site-settings.update') }}" class="flex flex-col gap-5 sm:gap-6">
            @csrf
            @method('PUT')

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Sambutan Direktur</span>
                <textarea name="sambutan" rows="5" placeholder="Tulis sambutan yang tampil di beranda" required class="{{ $inputClass }}">{{ old('sambutan', $settings['sambutan'] ?? '') }}</textarea>
                @error('sambutan')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Visi</span>
                <textarea name="visi" rows="4" placeholder="Tulis visi kampus" required class="{{ $inputClass }}">{{ old('visi', $settings['visi'] ?? '') }}</textarea>
                @error('visi')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="{{ $labelClass }}">Misi</span>
                <textarea name="misi" rows="7" placeholder="Tulis misi kampus, satu misi per baris" required class="{{ $inputClass }}">{{ old('misi', $settings['misi'] ?? '') }}</textarea>
                <span class="font-body text-label-sm text-on-surface-variant">Tulis satu poin misi per baris.</span>
                @error('misi')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                @enderror
            </label>

            <div class="pt-2 flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-3 sm:gap-4">
                <button type="submit" class="w-full sm:w-auto min-h-[48px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
@endsection

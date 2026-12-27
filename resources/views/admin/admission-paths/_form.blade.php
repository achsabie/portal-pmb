@php
    $inputClass = 'w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container';
    $labelClass = 'font-label text-label-lg text-on-surface';
    $errorClass = 'font-body text-label-sm text-error';
    $isPublished = (string) old('is_published', $admissionPath->is_published ? '1' : '0');
@endphp

<form method="POST" action="{{ $action }}" class="flex flex-col gap-5 sm:gap-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Nama Jalur Seleksi</span>
        <input type="text" name="name" value="{{ old('name', $admissionPath->name) }}" placeholder="Contoh: Jalur Reguler" required class="{{ $inputClass }}">
        @error('name')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Deskripsi</span>
        <textarea name="description" rows="3" placeholder="Jelaskan ringkasan jalur seleksi ini" required class="{{ $inputClass }}">{{ old('description', $admissionPath->description) }}</textarea>
        @error('description')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Persyaratan</span>
        <textarea name="requirements" rows="5" placeholder="Tuliskan syarat pendaftaran, satu syarat per baris" required class="{{ $inputClass }}">{{ old('requirements', $admissionPath->requirements) }}</textarea>
        <span class="font-body text-label-sm text-on-surface-variant">Tulis satu syarat per baris.</span>
        @error('requirements')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
        <label class="flex flex-col gap-1.5">
            <span class="{{ $labelClass }}">Kuota</span>
            <input type="number" name="quota" value="{{ old('quota', $admissionPath->quota) }}" min="1" step="1" inputmode="numeric" placeholder="Contoh: 120" required class="{{ $inputClass }}">
            <span class="font-body text-label-sm text-on-surface-variant">Masukkan angka bulat.</span>
            @error('quota')
                <span class="{{ $errorClass }}">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="{{ $labelClass }}">Biaya Pendaftaran (Rp)</span>
            <input type="number" name="fee" value="{{ old('fee', $admissionPath->fee !== null ? (float) $admissionPath->fee : '') }}" min="0" step="0.01" inputmode="decimal" placeholder="Contoh: 250000" required class="{{ $inputClass }}">
            <span class="font-body text-label-sm text-on-surface-variant">Isi 0 jika gratis.</span>
            @error('fee')
                <span class="{{ $errorClass }}">{{ $message }}</span>
            @enderror
        </label>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
        <label class="flex flex-col gap-1.5">
            <span class="{{ $labelClass }}">Tanggal dan Jam Buka</span>
            <input type="datetime-local" name="opens_at" value="{{ old('opens_at', $admissionPath->opens_at?->format('Y-m-d\TH:i')) }}" required class="{{ $inputClass }}">
            @error('opens_at')
                <span class="{{ $errorClass }}">{{ $message }}</span>
            @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="{{ $labelClass }}">Tanggal dan Jam Tutup</span>
            <input type="datetime-local" name="closes_at" value="{{ old('closes_at', $admissionPath->closes_at?->format('Y-m-d\TH:i')) }}" required class="{{ $inputClass }}">
            <span class="font-body text-label-sm text-on-surface-variant">Harus setelah tanggal dan jam buka.</span>
            @error('closes_at')
                <span class="{{ $errorClass }}">{{ $message }}</span>
            @enderror
        </label>
    </div>

    <label class="flex items-start gap-2.5">
        <input type="hidden" name="is_published" value="0">
        <input type="checkbox" name="is_published" value="1" @checked($isPublished === '1') class="mt-0.5 w-4 h-4 rounded border-outline accent-primary-container">
        <span class="flex flex-col gap-0.5">
            <span class="{{ $labelClass }}">Publikasikan Jalur Seleksi</span>
            <span class="font-body text-body-md text-on-surface-variant">Jika aktif, jalur seleksi tampil di portal publik sesuai jadwal buka dan tutup.</span>
        </span>
    </label>
    @error('is_published')
        <span class="{{ $errorClass }}">{{ $message }}</span>
    @enderror

    <div class="pt-2 flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-3 sm:gap-4">
        <a href="{{ route('admin.admission-paths.index') }}" class="min-h-[48px] inline-flex items-center justify-center px-5 py-3 rounded border border-outline text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
            Batal
        </a>
        <button type="submit" class="w-full sm:w-auto min-h-[48px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
            {{ $submitLabel }}
        </button>
    </div>
</form>

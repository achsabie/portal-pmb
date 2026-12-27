@php
    $inputClass = 'w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container';
    $labelClass = 'font-label text-label-lg text-on-surface';
    $errorClass = 'font-body text-label-sm text-error';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex flex-col gap-5 sm:gap-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Nama Fasilitas</span>
        <input type="text" name="name" value="{{ old('name', $facility->name) }}" placeholder="Contoh: Perpustakaan" required class="{{ $inputClass }}">
        @error('name')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Deskripsi Fasilitas</span>
        <textarea name="description" rows="5" placeholder="Jelaskan fasilitas ini" required class="{{ $inputClass }}">{{ old('description', $facility->description) }}</textarea>
        @error('description')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <div class="flex flex-col gap-2">
        <span class="{{ $labelClass }}">Gambar Fasilitas (Opsional)</span>

        @if (filled($facility->image))
            <div class="w-full max-w-xs rounded overflow-hidden border border-outline-variant">
                <x-media-image
                    :image="$facility->image"
                    fallback="images/hero_campus.jpg"
                    :alt="$facility->name"
                    class="w-full h-36 object-cover"
                />
            </div>
        @endif

        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="{{ $inputClass }}">
        <span class="font-body text-label-sm text-on-surface-variant">Format JPG, PNG, atau WEBP, maksimal 2 MB. Biarkan kosong jika tidak ingin mengganti gambar.</span>
        @error('image')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </div>

    <div class="pt-2 flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-3 sm:gap-4">
        <a href="{{ route('admin.facilities.index') }}" class="min-h-[48px] inline-flex items-center justify-center px-5 py-3 rounded border border-outline text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
            Batal
        </a>
        <button type="submit" class="w-full sm:w-auto min-h-[48px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
            {{ $submitLabel }}
        </button>
    </div>
</form>

@php
    $inputClass = 'w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container';
    $labelClass = 'font-label text-label-lg text-on-surface';
    $errorClass = 'font-body text-label-sm text-error';
    $publishedAt = old('published_at', $announcement->published_at?->format('Y-m-d\TH:i'));
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex flex-col gap-5 sm:gap-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Judul Pengumuman</span>
        <input type="text" name="title" value="{{ old('title', $announcement->title) }}" placeholder="Contoh: Pengumuman Jadwal Seleksi" required class="{{ $inputClass }}">
        @error('title')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Isi Pengumuman</span>
        <textarea name="body" rows="10" placeholder="Tulis isi pengumuman di sini" required class="{{ $inputClass }}">{{ old('body', $announcement->body) }}</textarea>
        <span class="font-body text-label-sm text-on-surface-variant">Pisahkan paragraf dengan baris kosong.</span>
        @error('body')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Tanggal Publikasi</span>
        <input type="datetime-local" name="published_at" value="{{ $publishedAt }}" class="{{ $inputClass }}">
        <span class="font-body text-label-sm text-on-surface-variant">Kosongkan jika pengumuman belum dijadwalkan tampil.</span>
        @error('published_at')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <div class="flex flex-col gap-2">
        <span class="{{ $labelClass }}">Gambar Pengumuman (Opsional)</span>

        @if (filled($announcement->image))
            <div class="w-full max-w-xs rounded overflow-hidden border border-outline-variant">
                <x-media-image
                    :image="$announcement->image"
                    fallback="images/hero_campus.jpg"
                    :alt="$announcement->title"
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
        <a href="{{ route('admin.announcements.index') }}" class="min-h-[48px] inline-flex items-center justify-center px-5 py-3 rounded border border-outline text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
            Batal
        </a>
        <button type="submit" class="w-full sm:w-auto min-h-[48px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
            {{ $submitLabel }}
        </button>
    </div>
</form>

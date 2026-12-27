@php
    $inputClass = 'w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container';
    $labelClass = 'font-label text-label-lg text-on-surface';
    $errorClass = 'font-body text-label-sm text-error';
    $selectedDegree = old('degree', $studyProgram->degree);
@endphp

<form method="POST" action="{{ $action }}" class="flex flex-col gap-5 sm:gap-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Nama Program Studi</span>
        <input type="text" name="name" value="{{ old('name', $studyProgram->name) }}" placeholder="Contoh: Teknologi Rekayasa Perangkat Lunak" required class="{{ $inputClass }}">
        @error('name')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Jenjang</span>
        <select name="degree" required class="{{ $inputClass }}">
            <option value="D3" @selected($selectedDegree === 'D3')>D3</option>
            <option value="D4" @selected($selectedDegree === 'D4')>D4</option>
        </select>
        @error('degree')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Deskripsi</span>
        <textarea name="description" rows="6" placeholder="Jelaskan profil program studi ini" required class="{{ $inputClass }}">{{ old('description', $studyProgram->description) }}</textarea>
        @error('description')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <div class="pt-2 flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-3 sm:gap-4">
        <a href="{{ route('admin.study-programs.index') }}" class="min-h-[48px] inline-flex items-center justify-center px-5 py-3 rounded border border-outline text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
            Batal
        </a>
        <button type="submit" class="w-full sm:w-auto min-h-[48px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
            {{ $submitLabel }}
        </button>
    </div>
</form>

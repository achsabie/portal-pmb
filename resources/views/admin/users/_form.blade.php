@php
    $inputClass = 'w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container';
    $labelClass = 'font-label text-label-lg text-on-surface';
    $errorClass = 'font-body text-label-sm text-error';
    $isEdit = $user->exists;
    $isSelf = $isEdit && $user->is(auth()->user());
    $selectedRole = old('role', $user->role ?: \App\Models\User::ROLE_EDITOR);
@endphp

<form method="POST" action="{{ $action }}" class="flex flex-col gap-5 sm:gap-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Nama</span>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Nama lengkap pengguna" required class="{{ $inputClass }}">
        @error('name')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Email</span>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="nama@politekniknusantara.test" required class="{{ $inputClass }}">
        @error('email')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">{{ $isEdit ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi' }}</span>
        <input type="password" name="password" placeholder="{{ $isEdit ? 'Kosongkan jika tidak ingin mengganti kata sandi' : 'Minimal 8 karakter' }}" @if (! $isEdit) required @endif autocomplete="new-password" class="{{ $inputClass }}">
        <span class="font-body text-label-sm text-on-surface-variant">{{ $isEdit ? 'Isi hanya jika ingin mengganti kata sandi.' : 'Minimal 8 karakter.' }}</span>
        @error('password')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Konfirmasi Kata Sandi</span>
        <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" @if (! $isEdit) required @endif autocomplete="new-password" class="{{ $inputClass }}">
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="{{ $labelClass }}">Role</span>
        <select name="role" required class="{{ $inputClass }}">
            <option value="{{ \App\Models\User::ROLE_EDITOR }}" @selected($selectedRole === \App\Models\User::ROLE_EDITOR) @disabled($isSelf)>Editor</option>
            <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected($selectedRole === \App\Models\User::ROLE_ADMIN)>Admin</option>
        </select>
        @if ($isSelf)
            <span class="font-body text-label-sm text-on-surface-variant">Role akun sendiri tidak dapat diturunkan dari admin.</span>
        @endif
        @error('role')
            <span class="{{ $errorClass }}">{{ $message }}</span>
        @enderror
    </label>

    <div class="pt-2 flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-3 sm:gap-4">
        <a href="{{ route('admin.users.index') }}" class="min-h-[48px] inline-flex items-center justify-center px-5 py-3 rounded border border-outline text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
            Batal
        </a>
        <button type="submit" class="w-full sm:w-auto min-h-[48px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change">
            {{ $submitLabel }}
        </button>
    </div>
</form>

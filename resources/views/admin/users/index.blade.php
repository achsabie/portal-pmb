@extends('layouts.admin')

@section('title', 'Kelola Pengguna — Admin PMB')

@section('header')
    <div>
        <h1 class="font-headline text-headline-md text-on-surface">Pengguna</h1>
        <p class="font-body text-body-md text-on-surface-variant">Kelola akun admin dan editor yang dapat mengakses panel PMB.</p>
    </div>

    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-95 transition-opacity duration-state-change shrink-0">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
        <span>Tambah Pengguna</span>
    </a>
@endsection

@section('content')
    <section class="flex flex-col gap-4">
        @if ($users->isNotEmpty())
            <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-container-lowest">
                <table class="w-full min-w-[720px] text-left border-collapse">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Nama</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Email</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant">Role</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-sm text-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($users as $item)
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-5 py-3.5">
                                    <span class="font-title text-title-md text-on-surface">{{ $item->name }}</span>
                                    @if ($item->is(auth()->user()))
                                        <span class="ml-1 font-label text-label-sm text-secondary">(Anda)</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 font-body text-body-md text-on-surface break-all">{{ $item->email }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $item->isAdmin() ? 'bg-primary-container text-on-primary' : 'bg-accent-container text-on-accent-container' }}">
                                        {{ $item->isAdmin() ? 'Admin' : 'Editor' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('admin.users.edit', $item) }}" class="font-label text-label-lg text-secondary hover:underline">Ubah</a>

                                        @if ($item->is(auth()->user()))
                                            <span class="font-body text-label-sm text-on-surface-variant whitespace-nowrap">Tidak dapat dihapus</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-label text-label-lg text-error hover:underline">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="font-body text-body-md text-on-surface-variant">
                    Menampilkan {{ $users->firstItem() }}&ndash;{{ $users->lastItem() }} dari {{ $users->total() }} pengguna
                </p>
                {{ $users->links('partials.pagination') }}
            </div>
        @else
            <x-empty-state
                icon="manage_accounts"
                title="Belum ada pengguna"
                description="Tambahkan akun admin atau editor untuk mengelola panel PMB."
            />
        @endif
    </section>
@endsection

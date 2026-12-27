@extends('layouts.app')

@section('title', 'Daftar Jalur Seleksi — Portal PMB Politeknik Nusantara')

@section('content')
    @php
        $filters = [
            ['key' => 'semua', 'label' => 'Semua'],
            ['key' => 'dibuka', 'label' => 'Dibuka'],
            ['key' => 'akan-dibuka', 'label' => 'Akan dibuka'],
            ['key' => 'ditutup', 'label' => 'Ditutup'],
        ];
    @endphp

    <section class="bg-surface-container-low border-b border-outline-variant py-8 sm:py-12">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 flex flex-col lg:flex-row lg:items-end justify-between gap-5 sm:gap-6">
            <div class="flex flex-col gap-2 max-w-2xl">
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface">Daftar Jalur Seleksi PMB 2026</h1>
                <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant">
                    Pilih jalur penerimaan yang sesuai dengan latar belakang akademik dan prestasimu. Periksa lencana status untuk melihat ketersediaan pendaftaran saat ini.
                </p>
            </div>

            <div class="-mx-4 px-4 sm:mx-0 sm:px-0 flex items-center gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible" aria-label="Filter status jalur seleksi">
                @foreach ($filters as $filter)
                    @php
                        $isActive = $activeStatus === $filter['key'];
                        $url = route('admission-paths.index', $filter['key'] === 'semua' ? [] : ['status' => $filter['key']]);
                    @endphp
                    <a
                        href="{{ $url }}"
                        @if ($isActive) aria-current="page" @endif
                        class="px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-full font-label text-label-sm whitespace-nowrap shrink-0 transition-colors duration-state-change {{ $isActive ? 'bg-primary-container text-on-primary border border-primary-container' : 'bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container' }}"
                    >
                        {{ $filter['label'] }} ({{ $counts[$filter['key']] }})
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-8 sm:py-12">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 flex flex-col gap-8">
            @if ($paths->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-stretch">
                    @foreach ($paths as $path)
                        <x-admission-path-card :path="$path" />
                    @endforeach
                </div>

                {{ $paths->links('partials.pagination') }}
            @else
                <x-empty-state
                    icon="route"
                    title="Belum ada jalur seleksi"
                    description="Tidak ada jalur seleksi yang sesuai dengan filter saat ini. Silakan pilih filter lain atau kembali ke semua jalur."
                />
            @endif
        </div>
    </section>
@endsection

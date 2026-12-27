@extends('layouts.app')

@section('title', 'Program Studi — Portal PMB Politeknik Nusantara')

@section('content')
    <section class="bg-surface-container-low border-b border-outline-variant py-8 sm:py-10">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 flex flex-col gap-2 max-w-3xl">
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface">Program Studi Politeknik Nusantara</h1>
            <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant">
                Pilihan program Diploma 3 dan Sarjana Terapan (D4) yang dirancang selaras dengan kebutuhan industri dan dunia kerja.
            </p>
        </div>
    </section>

    <section class="py-8 sm:py-12">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6">
            @if ($studyPrograms->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-stretch">
                    @foreach ($studyPrograms as $program)
                        <x-study-program-card :program="$program" />
                    @endforeach
                </div>
            @else
                <x-empty-state
                    icon="school"
                    title="Belum ada program studi"
                    description="Daftar program studi akan tampil setelah data ditambahkan."
                />
            @endif
        </div>
    </section>
@endsection

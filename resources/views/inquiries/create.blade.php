@extends('layouts.app')

@section('title', 'Formulir Minat — Portal PMB Politeknik Nusantara')

@section('content')
    @php
        $inputClass = 'w-full px-3.5 py-2.5 rounded border border-outline bg-surface-container-lowest text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-primary-container focus:outline-none focus:ring-2 focus:ring-secondary-container';
        $labelClass = 'font-label text-label-lg text-on-surface';
        $errorClass = 'font-body text-label-sm text-error';
        $selectedPath = old('admission_path_id', $selectedPathId);
        $selectedProgram = old('study_program_id');
    @endphp

    <section class="py-8 sm:py-12">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <div class="lg:col-span-4 flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface">Formulir Minat Calon Mahasiswa</h1>
                    <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant">
                        Daftarkan minatmu terlebih dahulu agar tim admisi kami dapat mengirimkan panduan lengkap, pengingat jadwal, dan informasi beasiswa sesuai jalur pilihanmu.
                    </p>
                </div>

                <div class="hidden lg:flex p-6 rounded-md bg-surface-container-low border border-outline-variant flex-col gap-4">
                    <h2 class="font-title text-title-md text-on-surface">Manfaat Mengisi Form Minat</h2>
                    <ul class="flex flex-col gap-3">
                        <li class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[20px] text-secondary shrink-0 mt-0.5" aria-hidden="true">notifications_active</span>
                            <span class="font-body text-body-md text-on-surface-variant">Notifikasi pembukaan dan batas akhir jalur seleksi via WhatsApp/Email.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[20px] text-secondary shrink-0 mt-0.5" aria-hidden="true">support_agent</span>
                            <span class="font-body text-body-md text-on-surface-variant">Konsultasi pemilihan program studi bersama konselor admisi kampus.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="lg:col-span-8 p-5 sm:p-8 rounded-md bg-surface-container-lowest border border-outline-variant">
                @if (session('success'))
                    <div role="status" class="mb-5 sm:mb-6 p-4 rounded border border-success-container bg-success-container text-on-success-container font-body text-body-md">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-5 sm:mb-6 p-4 rounded border border-error-container bg-error-container text-on-error-container flex flex-col gap-1.5">
                        <p class="font-label text-label-lg">Periksa kembali isian formulir:</p>
                        <ul class="list-disc pl-5 font-body text-body-md flex flex-col gap-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('inquiries.store') }}" class="flex flex-col gap-5 sm:gap-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                        <label class="flex flex-col gap-1.5">
                            <span class="{{ $labelClass }}">Nama Lengkap</span>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Nadia Putri Pratama" autocomplete="name" required class="{{ $inputClass }}">
                            @error('name')
                                <span class="{{ $errorClass }}">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-1.5">
                            <span class="{{ $labelClass }}">Asal Sekolah (SMA/SMK/MA)</span>
                            <input type="text" name="school" value="{{ old('school') }}" placeholder="Contoh: SMKN 1 Kota Nusantara" autocomplete="organization" required class="{{ $inputClass }}">
                            @error('school')
                                <span class="{{ $errorClass }}">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                        <label class="flex flex-col gap-1.5">
                            <span class="{{ $labelClass }}">Alamat Email</span>
                            <span class="relative flex items-center">
                                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="nadia@email.com" inputmode="email" autocomplete="email" required class="{{ $inputClass }} pl-10">
                            </span>
                            @error('email')
                                <span class="{{ $errorClass }}">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-1.5">
                            <span class="{{ $labelClass }}">Nomor WhatsApp</span>
                            <span class="relative flex items-center">
                                <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">call</span>
                                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="0812-3456-7890" inputmode="tel" autocomplete="tel" required class="{{ $inputClass }} pl-10">
                            </span>
                            @error('phone')
                                <span class="{{ $errorClass }}">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                        <label class="flex flex-col gap-1.5">
                            <span class="{{ $labelClass }}">Jalur Seleksi yang Diminati</span>
                            <select name="admission_path_id" required class="{{ $inputClass }}">
                                <option value="" disabled @selected(blank($selectedPath))>Pilih jalur seleksi</option>
                                @forelse ($openPaths as $path)
                                    <option value="{{ $path->id }}" @selected((string) $selectedPath === (string) $path->id)>{{ $path->name }}</option>
                                @empty
                                    <option value="" disabled>Belum ada jalur yang dibuka</option>
                                @endforelse
                            </select>
                            @if ($openPaths->isEmpty())
                                <span class="font-body text-body-md text-on-surface-variant">Saat ini belum ada jalur seleksi yang berstatus dibuka.</span>
                            @endif
                            @error('admission_path_id')
                                <span class="{{ $errorClass }}">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="flex flex-col gap-1.5">
                            <span class="{{ $labelClass }}">Program Studi Pilihan</span>
                            <select name="study_program_id" required class="{{ $inputClass }}">
                                <option value="" disabled @selected(blank($selectedProgram))>Pilih program studi</option>
                                @forelse ($studyPrograms as $program)
                                    <option value="{{ $program->id }}" @selected((string) $selectedProgram === (string) $program->id)>{{ $program->degree }} {{ $program->name }}</option>
                                @empty
                                    <option value="" disabled>Belum ada program studi</option>
                                @endforelse
                            </select>
                            @error('study_program_id')
                                <span class="{{ $errorClass }}">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>

                    <label class="flex flex-col gap-1.5">
                        <span class="{{ $labelClass }}">Pertanyaan atau Catatan (Opsional)</span>
                        <textarea name="message" rows="3" placeholder="Tuliskan pertanyaan seputar beasiswa, asrama, atau syarat berkas..." class="{{ $inputClass }}">{{ old('message') }}</textarea>
                        @error('message')
                            <span class="{{ $errorClass }}">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="flex items-start gap-2.5">
                        <input type="checkbox" name="consent" value="1" @checked(old('consent')) required class="mt-0.5 w-4 h-4 rounded border-outline accent-primary-container">
                        <span class="flex flex-col gap-0.5">
                            <span class="font-body text-body-md text-on-surface-variant">
                                Saya menyetujui penggunaan data saya oleh tim admisi Politeknik Nusantara untuk keperluan informasi Penerimaan Mahasiswa Baru.
                            </span>
                            @error('consent')
                                <span class="{{ $errorClass }}">{{ $message }}</span>
                            @enderror
                        </span>
                    </label>

                    <div class="pt-2 flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-3 sm:gap-4">
                        <a href="{{ route('home') }}" class="min-h-[48px] inline-flex items-center justify-center px-5 py-3 rounded border border-outline text-primary-container font-label text-label-lg hover:bg-surface-container-low transition-colors duration-state-change">
                            Batal
                        </a>
                        <button type="submit" class="w-full sm:w-auto min-h-[52px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-accent text-on-accent font-label text-title-md sm:text-label-lg hover:opacity-95 transition-opacity duration-state-change">
                            Kirim Formulir Minat
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">send</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

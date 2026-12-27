<?php

namespace App\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'school' => ['required', 'string', 'max:255'],
            'admission_path_id' => [
                'required',
                'integer',
                Rule::exists('admission_paths', 'id')->where(function (Builder $query): void {
                    $now = now();

                    $query->where('is_published', true)
                        ->where('opens_at', '<=', $now)
                        ->where('closes_at', '>=', $now);
                }),
            ],
            'study_program_id' => ['required', 'integer', 'exists:study_programs,id'],
            'message' => ['nullable', 'string', 'max:2000'],
            'consent' => ['required', 'accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 255 karakter.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.max' => 'Nomor WhatsApp maksimal 30 karakter.',
            'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, tanda kurung, atau awalan +.',
            'school.required' => 'Asal sekolah wajib diisi.',
            'school.max' => 'Asal sekolah maksimal 255 karakter.',
            'admission_path_id.required' => 'Jalur seleksi wajib dipilih.',
            'admission_path_id.integer' => 'Jalur seleksi yang dipilih tidak valid.',
            'admission_path_id.exists' => 'Jalur seleksi yang dipilih tidak tersedia atau sudah tidak dibuka.',
            'study_program_id.required' => 'Program studi wajib dipilih.',
            'study_program_id.integer' => 'Program studi yang dipilih tidak valid.',
            'study_program_id.exists' => 'Program studi yang dipilih tidak tersedia.',
            'message.max' => 'Pesan maksimal 2000 karakter.',
            'consent.required' => 'Anda wajib menyetujui penggunaan data.',
            'consent.accepted' => 'Anda wajib menyetujui penggunaan data.',
        ];
    }
}

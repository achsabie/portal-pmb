<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AdmissionPathRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'quota' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'opens_at' => ['required', 'date'],
            'closes_at' => ['required', 'date', 'after:opens_at'],
            'is_published' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama jalur seleksi wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'requirements.required' => 'Persyaratan wajib diisi.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka bulat.',
            'quota.min' => 'Kuota minimal 1.',
            'fee.required' => 'Biaya pendaftaran wajib diisi.',
            'fee.numeric' => 'Biaya pendaftaran harus berupa angka.',
            'fee.min' => 'Biaya pendaftaran tidak boleh negatif.',
            'opens_at.required' => 'Tanggal buka wajib diisi.',
            'opens_at.date' => 'Tanggal buka tidak valid.',
            'closes_at.required' => 'Tanggal tutup wajib diisi.',
            'closes_at.date' => 'Tanggal tutup tidak valid.',
            'closes_at.after' => 'Tanggal tutup harus setelah tanggal buka.',
            'is_published.required' => 'Status publikasi wajib dipilih.',
            'is_published.boolean' => 'Status publikasi tidak valid.',
        ];
    }
}

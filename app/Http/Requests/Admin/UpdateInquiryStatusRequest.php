<?php

namespace App\Http\Requests\Admin;

use App\Models\Inquiry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInquiryStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(Inquiry::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status peminat wajib dipilih.',
            'status.in' => 'Status peminat tidak valid.',
        ];
    }
}

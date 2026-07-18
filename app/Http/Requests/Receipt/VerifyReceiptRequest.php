<?php

namespace App\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;

class VerifyReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'super_admin';
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:verified,rejected'],
            'admin_notes' => ['nullable', 'string'],
        ];
    }
}
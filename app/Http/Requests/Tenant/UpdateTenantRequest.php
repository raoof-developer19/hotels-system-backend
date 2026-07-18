<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'super_admin';
    }

    public function rules(): array
    {
        return [
            'company_name' => ['sometimes', 'string', 'max:255'],
            'subdomain' => ['sometimes', 'string', 'unique:tenants,subdomain,' . $this->tenant->id, 'alpha_dash'],
            'email' => ['sometimes', 'string', 'email', 'unique:tenants,email,' . $this->tenant->id],
            'phone' => ['sometimes', 'string'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'country' => ['nullable', 'string'],
            'tax_number' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:pending,active,suspended,expired'],
            'max_rooms' => ['nullable', 'integer', 'min:1'],
            'max_users' => ['nullable', 'integer', 'min:1'],
            'hotel_name' => ['nullable', 'string', 'max:255'],
            'settings' => ['nullable', 'array'],
        ];
    }
}
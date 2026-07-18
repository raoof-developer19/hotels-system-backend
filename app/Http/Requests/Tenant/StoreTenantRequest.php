<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

class StoreTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'super_admin';
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'subdomain' => ['required', 'string', 'unique:tenants,subdomain', 'alpha_dash'],
            'email' => ['required', 'string', 'email', 'unique:tenants,email'],
            'phone' => ['required', 'string'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'country' => ['nullable', 'string'],
            'tax_number' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:pending,active,suspended,expired'],
            'max_rooms' => ['nullable', 'integer', 'min:1'],
            'max_users' => ['nullable', 'integer', 'min:1'],
            'hotel_name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
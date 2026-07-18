<?php

namespace App\Http\Requests\Subscription;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'super_admin';
    }

    public function rules(): array
    {
        return [
            'plan_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'billing_cycle' => ['required', 'string', 'in:monthly,quarterly,yearly'],
            'start_date' => ['nullable', 'date'],
            'status' => ['nullable', 'string', 'in:pending,active,expired,cancelled'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
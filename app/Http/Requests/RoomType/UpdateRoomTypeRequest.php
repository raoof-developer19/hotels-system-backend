<?php

namespace App\Http\Requests\RoomType;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'capacity' => ['sometimes', 'integer', 'min:1'],
            'base_price_per_night' => ['sometimes', 'numeric', 'min:0'],
            'extra_person_charge' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
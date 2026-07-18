<?php

namespace App\Http\Requests\Room;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hotel_id' => ['sometimes', 'exists:hotels,id'],
            'room_type_id' => ['sometimes', 'exists:room_types,id'],
            'room_number' => ['sometimes', 'string', 'unique:rooms,room_number,' . $this->room->id],
            'floor' => ['sometimes', 'string'],
            'is_available' => ['nullable', 'boolean'],
            'is_clean' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['exists:amenities,id'],
        ];
    }
}
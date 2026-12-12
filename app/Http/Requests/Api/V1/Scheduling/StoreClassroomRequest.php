<?php

namespace App\Http\Requests\Api\V1\Scheduling;

use Illuminate\Foundation\Http\FormRequest;

class StoreClassroomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'buildings_id' => 'required|exists:buildings,id',
            'room_number' => 'required|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'room_type' => 'required|string|max:50',
        ];
    }
}

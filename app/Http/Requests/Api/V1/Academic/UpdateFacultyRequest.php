<?php

namespace App\Http\Requests\Api\V1\Academic;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFacultyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'buildings_id' => 'sometimes|required|exists:buildings,id',
            'name' => 'sometimes|required|string|max:255',
        ];
    }
}

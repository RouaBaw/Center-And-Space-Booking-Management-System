<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSpaceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=> ['sometimes','string','max:255'],
            'description'=> ['sometimes','string','max:255'],
            'type'=> ['sometimes','in:meeting_room,office,hall,desk'],
            'maximum_capacity'=> ['sometimes','integer','min:1'],
            'hourly_price'=> ['sometimes','numeric','min:0'],
            'status'=> ['sometimes','in:available,maintenance'],
        ];
    }
}

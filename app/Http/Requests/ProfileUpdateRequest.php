<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone_number' => [
                'required',
                'string',
                'max:25',
            ],

            'address' => [
                'required',
                'string',
                'max:255',
            ],
        ];


        if ($this->user()->type === 'super_admin') {

            $rules['email'] = [
                'required',
                'email',
                'max:255',

                Rule::unique('users', 'email')
                    ->ignore($this->user()->id),
            ];
        }


        return $rules;
    }
}

<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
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
        $employee=Employee::query()->findOrFail($this->route('id'));

        return [

            'name'=> ['sometimes','string','max:255'],
            'email'=> ['sometimes','string',Rule::unique('users', 'email')->ignore($employee->user_id)],
            'phone_number'=> ['sometimes','string','max:255'],
            'address'=> ['sometimes','string','max:255'],
            'job_title'=> ['sometimes','string','max:255'],
            'hire_date'=> ['sometimes','date'],

        ];
    }
}

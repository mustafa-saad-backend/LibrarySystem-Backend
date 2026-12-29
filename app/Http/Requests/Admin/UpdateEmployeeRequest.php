<?php

namespace App\Http\Requests\Admin;

use App\Models\EmployeePermission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $employee = $this->route('employee');

        return ($this->user()?->isAdmin() ?? false)
            && $employee
            && $employee->isEmployee();
    }

    public function rules(): array
    {
        $employee = $this->route('employee');

        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required','string','max:20',Rule::unique('users', 'phone')->ignore($employee), ],
            'email' => ['nullable','email','max:255', Rule::unique('users', 'email')->ignore($employee), ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string', Rule::in(array_keys(EmployeePermission::AVAILABLE))],
        ];
    }
}

<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
            'name' => ['sometimes','string', 'max:255'],
             'phone' => ['sometimes','string','min:8','max:20','unique:users,phone'],
             'email' => ['sometimes','unique:users,email', 'string', 'min:10', 'max:255'],
             'password' => ['sometimes', 'string','min:8','confirmed'],
          
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update',$this->route('category'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
              'name_ar' => ['sometimes', 'string', 'max:100','unique:categories,name_ar'],
            'name_en' => ['sometimes', 'string', 'max:100','unique:categories,name_en'],
            'description' => ['nullable', 'string']
        ];
    }
}

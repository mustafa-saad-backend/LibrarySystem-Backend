<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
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

            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required','unique:books,title', 'string', 'max:20'],
            'author' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'price'=>['required','integer'],
            'quantity'=>['required','Integer'],
            'image' => ['nullable', 'string'],
        ];
    }
}

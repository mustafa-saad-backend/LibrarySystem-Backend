<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('book'));
    }

    public function rules(): array
    {
        return [
            'category_id'    => ['sometimes', 'exists:categories,id'],
            'title'          => ['sometimes', 'string', 'max:100', Rule::unique('books', 'title')->ignore($this->route('book'))],
            'author_ar'      => ['sometimes', 'string', 'max:100'],
            'author_en'      => ['sometimes', 'string', 'max:100'],
            'description_ar' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'price'          => ['sometimes', 'numeric', 'min:0'],
            'quantity'       => ['sometimes', 'integer', 'min:0'],
            'image'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}

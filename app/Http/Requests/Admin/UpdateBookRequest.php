<?php

namespace App\Http\Requests\Admin;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update',$this->route('book'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['sometimes', 'exists:categories,id'],
            'title' => ['sometimes','unique:books,title', 'string', 'max:100'],
            'author' => ['sometimes', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'price'=>['sometimes','numeric','min:0'],
            'quantity'=>['sometimes','Integer','min:0'],
            'image' => ['nullable', 'iamge', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}

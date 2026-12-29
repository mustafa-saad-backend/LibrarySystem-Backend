<?php

namespace App\Http\Requests\Admin;

use App\Models\Book;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create',Book::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'category_id' => ['required','integer','exists:categories,id'],
            'title' => ['required', 'string', 'max:20','unique:books,title'],
            'author' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string','max:2000'],
            'price'=>['required','numeric','min:0',''],
            'quantity'=>['required','Integer','min:0'],
            'image' => ['nullable', 'image','mimes:jpg,jpeg,png,webp', 'max:2048'],
            'rating' => ['nullable', 'numeric','min:0','max:5'],

        ];
    }
}

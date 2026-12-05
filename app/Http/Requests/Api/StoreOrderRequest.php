<?php

namespace App\Http\Requests\Api;

use App\Models\Order;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
       return $this->user()->can('create', Order::class) ;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'location' => ['required','string','max:255'],
            'payment_info' => ['required','string','max:255'],
            'books' => ['required', 'array', 'min:1', 'max:10'],
            'books.*.book_id' => ['required', 'integer', 'distinct', 'exists:books,id'],
            'books.*.return_date' => ['required', 'date', 'after:today'],
        ];
    }
}

<?php

namespace App\Http\Requests\Api;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Order::class);
    }

    public function rules(): array
    {
        return [
            'location' => ['required', 'string', 'max:255'],

            'payment_method' => ['nullable', 'string', Rule::in(['cash', 'card'])],

            'payment_info' => ['required', 'string', 'max:255'],

            'books' => ['required', 'array', 'min:1', 'max:10'],

            'books.*.book_id' => ['required', 'integer', 'distinct', 'exists:books,id'],

            'books.*.return_date' => ['required', 'date', 'after:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'books.required' => __('validation.books_required'),
            'books.array' => __('validation.books_array'),

            'books.*.book_id.required' => __('validation.book_required'),
            'books.*.book_id.integer' => __('validation.book_integer'),
            'books.*.book_id.distinct' => __('validation.book_distinct'),
            'books.*.book_id.exists' => __('validation.book_exists'),

            'books.*.return_date.required' => __('validation.return_date_required'),
            'books.*.return_date.date' => __('validation.return_date_date'),
            'books.*.return_date.after' => __('validation.return_date_after'),
        ];
    }

    public function attributes(): array
    {
        return [
            'location' => 'موقع الاستلام',
            'payment_method' => 'طريقة الدفع',
            'payment_info' => 'معلومات الدفع',
            'books' => 'الكتب',
            'books.*.book_id' => 'الكتاب',
            'books.*.return_date' => 'تاريخ الإرجاع',
        ];
    }
}

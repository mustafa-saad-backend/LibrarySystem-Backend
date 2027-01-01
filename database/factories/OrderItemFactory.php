<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         $book = Book::factory()->create();
        return [
             'order_id' => Order::factory(),
            'book_id' => $book->id,
            'book_title' => $book->title,
            'price' => $book->price,
            'return_date' => now()->addWeek()->toDateString(),
        ];
    }
}

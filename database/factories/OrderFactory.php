<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status' => Order::STATUS_PENDING,
            'payment_status' => Order::PAYMENT_UNPAID,
            'location' => fake()->address(),
            'payment_info' => 'CDD-'.fake()->numerify('####'),
            'total_price' => 0,
        ];
    }

    public function sent() : static {
        return $this->state(fn() => ['status' => Order::STATUS_SENT]);
    }

    public function paid() : static {
        return $this->state(fn() => ['payment_status' => Order::PAYMENT_PAID]);
    }

    
}

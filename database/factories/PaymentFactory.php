<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'payment_method' => $this->faker->randomElement(['card', 'paypal', 'bank_transfer']),
            'transaction_id' => 'TXN_' . Str::upper(Str::random(10)),
            'status' => $this->faker->randomElement(['pending', 'completed']),
        ];
    }
}

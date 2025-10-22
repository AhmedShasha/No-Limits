<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'payment_id'     => null,
            'transaction_id' => null,
            'invoice_id'     => null,
            'invoice_url'    => null,
            'amount'         => fake()->numberBetween(1000, 90000),
            'status'         => PaymentStatus::PENDING->value
        ];
    }


    public function cash()
    {
        return $this->state([
            'payment_method' => PaymentMethod::CASH_ON_DELIVERY,
        ]);
    }
}

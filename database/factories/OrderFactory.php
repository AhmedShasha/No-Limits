<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Core\Currency;
use App\Models\Core\Vendor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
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
            'amount'          => fake()->numberBetween(1000, 900000),
            'tax'             => fake()->numberBetween(10, 200),
            'discount'        => fake()->numberBetween(10, 200),
            'shipping_amount' => fake()->numberBetween(10, 200),
            'shipping' => [
                'country'  => fake()->country,
                'city'     => fake()->city,
                'address1' => fake()->streetAddress,
                'address2' => fake()->streetAddress,
                'phone'    => fake()->phoneNumber,
                'note'     => fake()->sentence,
            ],
            'status'      => OrderStatus::PENDING->value,
            'currency_id' => Currency::query()->where('is_active', 1)->value('id'),
        ];
    }


    public function user()
    {
        return $this->state([
            'orderable_type' => User::class,
            'orderable_id'   => User::query()->inRandomOrder()->value('id'),
        ]);
    }

    public function vendor()
    {
        return $this->state([
            'orderable_type' => Vendor::class,
            'orderable_id' => Vendor::query()->inRandomOrder()->value('id'),
        ]);
    }
}

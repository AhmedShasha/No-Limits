<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Product::all() as $product)
            foreach (range(1, 10) as $comment) {
                Review::query()->create([
                    'product_id' => $product->id,
                    'rate'       => rand(1, 5),
                    'status'     => fake()->boolean,
                    'reviewer_id'     => User::query()->inRandomOrder()->value('id'),
                    'reviewer_type'   => User::class,
                    'comment'    => fake()->sentence(10),
                    'name'       => fake()->name,
                    'email'      => fake()->email
                ]);
            }
    }
}

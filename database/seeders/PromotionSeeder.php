<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\Core\Admin;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sales    = Admin::query()->pluck('id')->toArray();
        $products = Product::query()->pluck('id')->toArray();
        if (count($products))
         foreach (range(1, 10) as $item){
            $cart = Cart::query()->create([
               'type'           => $item % 2 === 0 ? 'promotion' : 'general',
               'owner_id'       => fake()->randomElement($sales),
               'usage_count'    => 0,
               'expire_at'      => now()->addYear(),
               'is_active'      => fake()->boolean,
               'invoice_number' => fake()->numerify('#######'),
               'note'           => [
                   'en' => fake()->sentence,
                   'ar' => fake('ar_EG')->sentence
               ],
               'tax' => 5.6,
               'discount' => 20
            ]);
            foreach (range(1,3) as $item2){
                $cart->items()->create([
                    'product_id' => fake()->randomElement($products),
                    'quantity'   => rand(1, 500)
                ]);
            }
        }
    }
}

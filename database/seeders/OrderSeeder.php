<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Product::query()->count() > 0){
            Order::factory(100)
                ->has(Payment::factory(1)->cash(), 'payment')
                ->has(OrderItem::factory(rand(3, 15)), 'items')
                ->user()->create();

            Order::factory(100)
                ->has(Payment::factory(1)->cash(), 'payment')
                ->has(OrderItem::factory(rand(3, 15)), 'items')
                ->vendor()->create();
        }
    }
}

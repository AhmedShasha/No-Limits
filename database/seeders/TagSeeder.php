<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        foreach (range(1, 10) as $item)
            Tag::query()->create([
                'name' => [
                    'en' => fake()->safeHexColor(),
                    'ar' => $item . '_' . fake('ar_EG')->name(),
                ]
            ]);
    }
}

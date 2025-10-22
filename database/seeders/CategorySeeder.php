<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Artisan::call('import categories');
        return;

        $categories = ['video doorbells', 'smart locks', 'speakers and voice assistants', 'smart lighting', 'indoor and outdoor security cameras', 'appliances such as robot vacuums', 'climate control', 'energy monitoring/conservation via smart plugs'];

        foreach ($categories as $index => $category)
            Category::query()->create([
                'name' => [
                    'en' => $category,
                    'ar' => $index . '_' . fake('ar_Eg')->name(),
                ]
            ]);

        foreach (range(1, 10) as $index => $category)
            Category::query()->create([
                'parent_id' => Category::query()->whereNull('parent_id')->inRandomOrder()->value('id'),
                'name' => [
                    'en' => fake()->unique(),
                    'ar' => $index . '_' . fake('ar_Eg')->name(),
                ]
            ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Core\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = config('setting.settings');
        $hidden_categories = config('setting.hidden_categories');
        $hidden_keys = config('setting.hidden_keys');

        foreach ($categories as $categoryName => $items){
            foreach ($items as $key => $item){
                Setting::query()->create(array_merge($item, ['category' => $categoryName, 'key' => $key]));
            }
        }

        Setting::query()->whereIn('category', $hidden_categories)->update(['is_visible' => false]);

        Setting::query()->whereIn('key', $hidden_keys)->update(['is_visible' => false]);

    }
}

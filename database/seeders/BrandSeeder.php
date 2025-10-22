<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Artisan::call('import brands');
        return;

        Brand::query()->create(['name' => ['en' => 'default']]);

        $brands = ['Nest', 'SmartThings', 'Philips Hue', 'Ecobee', 'iRobot', 'Sonos'];

        foreach ($brands as $index => $brand)
            Brand::query()->create(['name' => [
                        'en' => $brand,
                        'ar' => $index . '_' . fake('ar_Eg')->name(),
                    ]]);
    }
}

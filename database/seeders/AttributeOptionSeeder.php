<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeOption;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class AttributeOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Artisan::call('import attributes');
        return;

        $attributes = [
            [
                'name' => [
                    'ar' => 'عدد اللقم',
                    'en' => 'Number of teeth',
                ],
                'is_configurable' => 0,
                'options'         => ['One', 'Two', 'Three', 'Four', 'Five']
            ],
            [
                'name' => [
                    'ar' => 'اللون',
                    'en' => 'Color',
                ],
                'is_configurable' => 1,
                'options'         => ['red', 'green', 'blue', 'white', 'black', 'orange', 'yellow', 'brown']
            ],
            [
                'name' => [
                    'ar' => 'المقاس',
                    'en' => 'Size',
                ],
                'is_configurable' => 0,
                'options'         => ['s', 'm', 'l']
            ],
            [
                'name' => [
                    'en' => 'No Variants',
                    'ar' => 'لا يوجد',
                ],
                'is_configurable' => 1,
                'options'         => null
            ],
        ];
        foreach ($attributes as $attribute){
            $attr = Attribute::query()->create([
                'name' => $attribute['name'],
                'code' => str_replace(' ', '', Str::of($attribute['name']['en'])->lower()->ascii()->squish()->value()),
                'is_configurable' => $attribute['is_configurable']
            ]);


            foreach ($attribute['options'] ?? [] as $option){
                AttributeOption::query()->create([
                    'name' => [
                        'en' => $option
                    ],
                    'attribute_id' => $attr->id
                ]);
            }
        }

    }
}

<?php

namespace Database\Seeders;

use App\Models\Core\Country;
use App\Models\Core\Language;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call(LanguageSeeder::class);

        Country::query()->where('code', 'EG')->first()->update([
            'is_active' => true
        ]);

        Country::query()->where('code', 'US')->first()->update([
            'is_active' => true
        ]);

        Language::query()->where('code', 'en')->first()->update([
            'flag' => 'us'
        ]);

        $this->call(SettingSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(AdminSeeder::class);

        if (!app()->isProduction()){
            $this->call(UserSeeder::class);
            $this->call(VendorSeeder::class);
            $this->call(BrandSeeder::class);
            $this->call(TagSeeder::class);
            $this->call(CategorySeeder::class);
            $this->call(AttributeOptionSeeder::class);
            $this->call(TaxSeeder::class);
            $this->call(ProductSeeder::class);
            $this->call(ReviewsSeeder::class);
            $this->call(MessageSeeder::class);
            $this->call(PromotionSeeder::class);
            $this->call(OrderSeeder::class);
        }

    }
}

<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Core\Country;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Uid\Ulid;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Artisan::call('import products');

        return;

        $countries  = Country::query()->with('currencies', fn($q) => $q->where('is_active', 1))->where('is_active', 1)->get();

        foreach (range(1, 50) as $productNumber){
            $product = Product::query()->create([
                'sku'  => fake()->regexify('[a-z]{10}'),
                'code' => fake()->regexify('[0-9]{10}'),
                'name' => [
                    'en' => fake()->firstName(),
                    'ar' => fake('ar_EG')->firstName(),
                ],
                'description' => [
                    'en' => fake()->sentence(),
                    'ar' => fake('ar_EG')->sentence(),
                ],
                'parent_id'   => null,
                'category_id' => Category::query()->whereNotNull('parent_id')->inRandomOrder()->value('id'),
                'brand_id'    => Brand::query()->inRandomOrder()->value('id'),
                'is_new'      => rand(0, 1),
                'is_visible'  => rand(0, 1),
                'is_best'     => rand(0, 1),
                'feature_image' => fake()->imageUrl(),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            $tags = Tag::query()->inRandomOrder()->take(rand(1, 10))->get();

            $product->tags()->attach($tags);

            $product->meta()->create([
                'meta_title' => fake()->firstName(),
                'meta_description' => fake()->sentence(),
                'meta_keywords' => "test, test1"
            ]);

            $product->videos()->create([
                'url' => fake()->url()
            ]);


            $file = UploadedFile::fake()->image(Ulid::generate(). '.png', 700, 700);
            $product->addMedia($file)
                ->withCustomProperties(['status' => fake()->boolean])
                ->toMediaCollection('images');

            $variants = Attribute::query()->inRandomOrder()->take(rand(1, 10))->get();

            $product->variants()->attach($variants);


            foreach ($countries as $country){
                foreach ($country->currencies as $currency){
                    $product->taxes()->create([
                        'country_id' => $country->id,
                        'currency_id' => $currency->id,
                        'value' => rand(0, 99)
                        ]);
                }
            }

            $product->customPrices()->create([
                'quantity' => 10,
                'impact'   => 2,
            ]);
            $product->customPrices()->create([
                'quantity' => 15,
                'impact'   => 5,
            ]);
            $product->customPrices()->create([
                'quantity' => 20,
                'impact'   => 7,
            ]);
            $product->customPrices()->create([
                'quantity' => 25,
                'impact'   => 10,
            ]);
            $product->customPrices()->create([
                'quantity' => 30,
                'impact'   => 15,
            ]);


          $product->comparisonTable()->create([
             'key'    => fake()->word(),
             'value'  => fake()->sentence(3),
             'locale' => fake()->randomElement(['en', 'ar']),
          ]);

        }


        foreach (range(1, 5) as $productNumber){
            $product = Product::query()->create([
                'sku'  => fake()->regexify('[a-z]{10}'),
                'code' => fake()->regexify('[0-9]{10}'),
                'name' => [
                    'en' => fake()->firstName(),
                    'ar' => fake('ar_EG')->firstName(),
                ],
                'description' => [
                    'en' => fake()->sentence(),
                    'ar' => fake('ar_EG')->sentence(),
                ],
                'parent_id'   => Product::query()->inRandomOrder()->value('id'),
                'category_id' => Category::query()->inRandomOrder()->value('id'),
                'brand_id'    => Brand::query()->inRandomOrder()->value('id'),
                'is_new'      => rand(0, 1),
                'is_visible'  => rand(0, 1),
                'is_best'     => rand(0, 1),
                'feature_image' => fake()->imageUrl(),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            $tags = Tag::query()->inRandomOrder()->take(rand(1, 10))->get();

            $product->tags()->attach($tags);

            $product->meta()->create([
                'meta_title' => fake()->firstName(),
                'meta_description' => fake()->sentence(),
                'meta_keywords' => "test, test1"
            ]);

            $product->videos()->create([
                'url' => fake()->url()
            ]);


            $file = UploadedFile::fake()->image(Ulid::generate(). '.png', 700, 700);
            $product->addMedia($file)
                ->withCustomProperties(['status' => fake()->boolean])
                ->toMediaCollection('images');


            $product->attributes()->create([
                'attribute_option_id' => AttributeOption::query()->inRandomOrder()->value('id')
            ]);


            $variants = Attribute::query()->inRandomOrder()->take(rand(1, 10))->get();

            $product->variants()->attach($variants);

            foreach ($countries as $country){
                foreach ($country->currencies as $currency){
                    $product->taxes()->create([
                        'country_id' => $country->id,
                        'currency_id' => $currency->id,
                        'value' => rand(0, 99)
                    ]);
                }
            }
        }
    }
}

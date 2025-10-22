<?php

namespace App\Console\Commands;

use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Core\Currency;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Tag;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PHPUnit\Logging\Exception;
use Spatie\Image\Image;
use Spatie\Image\Manipulations;
use SplFileInfo;

class ImportData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import {modules*}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import Data From Csv';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $allowedModules = ['products', 'categories', 'attributes', 'brands'];

        $modules = array_intersect($allowedModules, $this->argument('modules'));

        foreach (File::allFiles(base_path('Import')) as $file){
            $module = $file->getFilenameWithoutExtension();
            if (in_array($module, $modules)){
                call_user_func([$this, $module], $file);
            }
        }
    }

    private function attributes(SplFileInfo $file)
    {
        $handler = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handler, 1042);
        while (($row = fgetcsv($handler, 1042)) !== false){
            try {
                $attr = Attribute::query()->updateOrCreate(['id' => $row[0]], [
                    'id'    => $row[0] ,
                    'code'  => str_replace(' ', '', Str::of($row[3])->lower()->ascii()->squish()->value()),
                    'is_configurable'  => $row[4] ,
                    'name'             => [
                        'ar' => $row[1],
                        'en' => $row[2]]
                ]);

                if (!empty($row[5]))
                foreach (explode('|', $row[5]) ?? [] as $option)
//                    AttributeOption::query()->withTrashed()->updateOrCreate(['attribute_id' => $row[0], 'name->en' => $option], [
                    AttributeOption::query()->withTrashed()->updateOrCreate(['attribute_id' => $row[0], 'name' => json_encode(['en' => $option, 'ar' => $option])], [
                        'name' => [
                            'en' => $option,
                            'ar' => $option,
                        ]
                    ]);
            }catch (\Exception $exception){
                dd($exception->getMessage());
            }
        }
    }

    private function brands(SplFileInfo $file)
    {
        $handler = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handler, 1042);
        while (($row = fgetcsv($handler, 1042)) !== false){
            try {
                Brand::query()->withTrashed()->updateOrCreate(['id' => $row[0]], [
                    'name'       => [
                        'en' => $row[2],
                        'ar' => $row[1]]
                ]);
            }catch (\Exception $exception){
                dd($exception->getMessage());
            }
        }
    }
    private function categories(SplFileInfo $file)
    {
        $handler = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handler, 1042);
        while (($row = fgetcsv($handler, 1042)) !== false){
            try {
                Category::query()->withTrashed()->updateOrCreate(['id' => $row[1]], [
                    'parent_id'  => empty($row[0]) ? null : $row[0] ,
                    'name'       => [
                        'en' => $row[3],
                        'ar' => $row[2]]
                ]);
            }catch (\Exception $exception){
                dd($exception->getMessage());
            }
        }
    }

    private function products($file)
    {
        $noAttribute = Attribute::query()
            ->where('is_configurable', 1)
            ->where('code', no_attribute())
            ->first();

        $egyptianPound = Currency::query()
            ->with('countries')
            ->where('currency', 'EGP')
            ->first();

        $aed = Currency::query()
            ->with('countries')
            ->where('currency', 'AED')
            ->first();

        $handler = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handler, 2048);
        while (($row = fgetcsv($handler, 2048)) !== false){
            try {
                DB::beginTransaction();

                $path = base_path('Import' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . $row[12]);

                if (file_exists($path)){
                   $mainImages =  glob($path . DIRECTORY_SEPARATOR  . 'Main.*');
                   $feature_image = count($mainImages) > 0 ? $mainImages[0] : ($path . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'main.png');
                }else{
                    $feature_image = $path . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'main.png';
                }

                $newName = Str::uuid()->toString() . '.' . pathinfo($feature_image, PATHINFO_EXTENSION);
                $newPath = '/uploads/products/' . $newName;
                File::copy($feature_image, public_path($newPath));

                $product = Product::query()->withTrashed()->updateOrCreate(['code' => $row[0]], [
                    'parent_id' => null,
                    'sku' => $row[0],
                    'name' => [
                        'ar' => $row[2],
                        'en' => $row[1]
                    ],
                    'quantity' => 0,
                    'description' => [
                        'en' => $row[3],
                        'ar' => $row[4],
                    ],
                    'brand_id'    => $row[7],
                    'category_id' => $row[9],
                    'is_new'      => true,
                    'is_best'     => $row[13],
                    'is_visible'  => $row[14],
                    'can_apply_coupons'     => true,
                    'quantity_is_important' => false,
                    'is_default'            => true,
                    'type'                  => Product::SIMPLE_TYPE,
                    'feature_image'         => $newPath
                ]);

                if (file_exists($path))
                    foreach (File::allFiles($path)  as $file){
                        $image = $product->addMedia($file)
                            ->toMediaCollection('images');

                        $image->setCustomProperty('name', $product->name . ' - ' . $product->sku)->setCustomProperty('status', true)->save();

                        Image::load($image->getPath())->fit(Manipulations::FIT_FILL, 500, 500)->save();
                    }

                if (empty($row[11])){
                    $product->variants()->attach($noAttribute);

                } else{
                    $attributes = Attribute::query()->whereIn('id', explode(',', $row[11]))->pluck('id')->toArray();
                    $product->variants()->attach($attributes);
                }


                $table_ar = explode("|\n", $row[5]);
                foreach ($table_ar as $item){
                    $data = explode(':', trim(trim($item, '|')));
                    if (count($data) == 2)
                        $product->comparisonTable()->updateOrCreate([
                            'key'    => $data[0],
                            'locale' => 'ar',
                        ], ['value'  => $data[1]]);
                }

                $table_en = explode("|\n", $row[6]);
                foreach ($table_en as $item){
                    $data = explode(':', trim(trim($item, '|')));
                    if (count($data) == 2)
                        $product->comparisonTable()->updateOrCreate([
                            'key'    => $data[0],
                            'locale' => 'en',
                        ], ['value'  => $data[1]]);
                }

                $tags = [];
                Str::of($row[10])->squish()->trim(',')->explode(',')->each(function ($tag) use (&$tags){
                   $tag = trim($tag);
                   if (!empty($tag)){
                       $tagModel = Tag::query()->updateOrCreate([
                           'name' => [
                               'en' => $tag,
                               'ar' => $tag,
                           ]
                       ]);
                       $tags[] = $tagModel->id;
                   }

                });

                $product->tags()->attach($tags);

                ProductPrice::query()->updateOrCreate([
                    'product_id'  => $product->id,
                    'currency_id' => $egyptianPound->id,
                    'country_id'  => $egyptianPound->countries[0]->id,
                ], ['price'       => $row[16]]);

                ProductPrice::query()->updateOrCreate([
                    'product_id'  => $product->id,
                    'currency_id' => $aed->id,
                    'country_id'  => $aed->countries[0]->id,
                ], ['price'       => $row[17]]);

                DB::commit();
            }catch (\Exception $exception){
                DB::rollBack();
                dd($exception, $exception->getMessage(), $row[0]);
            }
        }
    }
}

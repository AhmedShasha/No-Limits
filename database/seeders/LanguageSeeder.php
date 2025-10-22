<?php

namespace Database\Seeders;

use App\Models\Core\Country;
use App\Models\Core\Currency;
use App\Models\Core\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file1 =  __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'factories' . DIRECTORY_SEPARATOR . 'country.json';
        $file2 =  __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'factories' . DIRECTORY_SEPARATOR . 'countries2.json';
        $file3 =  __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'factories' . DIRECTORY_SEPARATOR . 'languages.json';


        $flags = json_decode(file_get_contents($file1), 1);
        $flags = collect($flags)->pluck('flag_1x1', 'code')->toArray();

        $languages = json_decode(file_get_contents($file3), 1);
        $continents =
            json_decode("
            {
              \"AF\": \"Africa\",
              \"AN\": \"Antarctica\",
              \"AS\": \"Asia\",
              \"EU\": \"Europe\",
              \"NA\": \"North America\",
              \"OC\": \"Oceania\",
              \"SA\": \"South America\"
            }", 1);

        $data1 = json_decode(file_get_contents($file2), 1);
        foreach ($data1 as $code => $details){
            $country = Country::query()->create([
                'code'   => $code,
                'name'   => $details['name'],
                'native' => $details['native'],
                'continent_code' => $details['continent'],
                'continent' => $continents[$details['continent']],
                'capital'   => $details['capital'],
                'phone'     => json_encode($details['phone']),
                'flag'      => isset($flags[strtolower($code)]) ? 'assets/' . $flags[strtolower($code)] : null
            ]);

            foreach ($details['currency'] as $currency){
                $currency = Currency::query()->where('currency', $currency)->firstOrCreate([
                    'currency' => $currency
                ]);
                $country->currencies()->attach($currency);
            }

            foreach ($details['languages'] as $language){

                $lang = Language::query()->where('code', $language)->firstOrCreate(
                    ['code' => $language],
                    [
                        'flag' => strtolower($country->code),
                        ...$languages[$language]
                    ]);
                $country->languages()->attach($lang);
            }

        }
    }
}

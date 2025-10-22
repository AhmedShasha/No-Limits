<?php

use App\Models\Core\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

if (!function_exists('standard_date_format')){
    function standard_date_format(){
        return setting('standard_date_format', 'Y/m/d');
    }
}
if (!function_exists('standard_date_time_format')){
    function standard_date_time_format(){
        return setting('standard_date_time_format', 'Y/m/d H:i');
    }
}

if (!function_exists('stop_dt')){
    function stop_dt(){
        return [
//            'export',
//            'trash',
//            'multi_restore',
//            'multi_delete',
//            'multi_force_delete',
        ];
    }
}

if (!function_exists('is_marketer')){
    function is_marketer(){
        return admin()->isMarketer;
    }
}

if (!function_exists('is_developer')){
    function is_developer(){
        return admin()->role->name === 'developer';
    }
}

if (!function_exists('admin')){
    function admin(){
        return auth('admin')->user();
    }
}


if (!function_exists('standard_date_format')){
    function standard_date_format(){
        return 'Y/m/d';
    }
}


if (!function_exists('admin_able_to')){
    function admin_able_to(...$permissions){
        return auth('admin')->check() && auth('admin')->user()->ableTo(...$permissions);
    }
}



if (!function_exists('route_is')){
    function route_is($pattern = null, $sucess = '', $fail = ''){
        return $pattern
            ? (request()->routeIs($pattern) ? $sucess : $fail) : false;
    }
}


if (!function_exists('route_with_locale')){
    function route_with_locale($route= '', $locale = null){
        $locale = isset($locale) && in_array($locale, LaravelLocalization::getSupportedLanguagesKeys())
            ? $locale
            : app()->getLocale();
        return LaravelLocalization::getURLFromRouteNameTranslated($locale, $route);
    }
}


if (!function_exists('url_with_locale')){
    function url_with_locale($url= '', $locale = null){
        $locale = isset($locale) && in_array($locale, LaravelLocalization::getSupportedLanguagesKeys())
            ? $locale
            : app()->getLocale();
        return LaravelLocalization::getLocalizedURL($locale, $url);
    }
}

if (!function_exists('is_update')){
    function is_update(){
        return request()->method() === Request::METHOD_PUT;
    }
}


if (!function_exists('backend_assets')){
    function backend_assets($asset){
        return asset('assets/backend/' . trim($asset, '/'));
    }
}


if (!function_exists('frontend_assets')){
    function frontend_assets($asset) :string{
        return asset(sprintf('assets/frontend/%s/%s', LaravelLocalization::getCurrentLocaleDirection(), trim($asset, '/')));
    }
}

if (!function_exists('frontend_assets_image')){
    function frontend_assets_image($path) :string{
        return asset(sprintf('assets/frontend/images/%s', trim($path, '/')));
    }
}


if (!function_exists('setting')){
    function setting($key, $default = null){

        $setting = \Illuminate\Support\Facades\Cache::remember('setting', now()->addDay(), function (){
            return  Setting::query()->get();
        });

        if ($key === 'shipping_value')
            $key = strtolower($key . '_' . active_currency()->currency);

        $value = $setting->where('key', $key)->value('value');

        return empty($value) ?  $default : $value;
    }
}

if (!function_exists('setting_social')){
    function setting_social($key, $default = null){

        $setting = \Illuminate\Support\Facades\Cache::remember('setting-social', now()->addDay(), function (){
            return  Setting::query()->where('category', 'social')->get();
        });

        $value = $setting->where('key', $key)->value('value');

        return empty($value) ? $default : $value;
    }
}

if (!function_exists('backend_routes')){
    function backend_routes(){
      $routes = [];
        /**
         * @var \Illuminate\Routing\Route $route
         */
      foreach (Route::getRoutes() as $route){
          if (Str::startsWith($route->uri(), app()->getLocale() . '/backend'))
              $routes[] = $route->uri();
      }

      return $routes;
    }
}


if (!function_exists('alias_name')){
    function alias_name($name) :string{
        preg_match_all('/\b\w/i', $name, $matches);
        return substr(implode($matches[0]), 0, 2);
    }
}

if (!function_exists('isRtl')){
    function isRtl() :bool
    {
        return LaravelLocalization::getCurrentLocaleDirection() === 'rtl';
    }
}

if (!function_exists('no_attribute')){
    function no_attribute() :string
    {
        return 'novariants';
    }
}

if (!function_exists('with_no_attribute')){
    function with_no_attribute($attribute) :bool
    {
        return optional($attribute)->code === no_attribute();
    }
}

if (!function_exists('is_color_attribute')){
    function is_color_attribute($attribute) :bool
    {
        return optional($attribute)->code === 'color';
    }
}






<?php

namespace App\Http\Middleware;

use App\Models\Core\Language;
use Closure;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class CheckLocaleActivationMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        Language::query()->where('code', 'en')->update([
           'is_active' => 1
        ]);


       if (Language::query()->where('code', app()->getLocale())->whereIsActive(1)->doesntExist()){
           return redirect(LaravelLocalization::getLocalizedURL(Language::query()->whereIsActive(1)->value('code')
               , null, [], true));
       }

        return $next($request);
    }
}

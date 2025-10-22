<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : $this->getLoginRoute($request);
    }


    private function urlIsHittingDashboard($request) :bool
    {
        $urlHasLocale = $request->segment(1) === app()->getLocale();

        return ($urlHasLocale ? $request->segment('2') : $request->segment(1)) === 'backend';
    }

    private function getLoginRoute(Request $request) :string
    {
        $default = 'login';

        foreach ($request->route()->computedMiddleware as $middleware){
            if (Str::startsWith($middleware, 'auth')){
                $guard = explode(':', $middleware);
                $default = sprintf('%s.login', isset($guard[1]) && $guard[1] === 'vendor' ? 'vendor' : 'user');
                break;
            }
        }
        return $this->urlIsHittingDashboard($request)
            ? route('backend.login')
            : route($default);
    }
}

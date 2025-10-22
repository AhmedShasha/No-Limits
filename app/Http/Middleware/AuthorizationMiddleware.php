<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;

class AuthorizationMiddleware
{
    /**
     * @param Request $request
     * @param Closure $next
     * @param mixed ...$permissions
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector|mixed
     */
    public function handle(Request $request, Closure $next, ...$permissions)
    {
        if (auth('admin')->check() && auth()->user()->ableTo(...$permissions))
            return $next($request);

        return redirect(RouteServiceProvider::HOME)->with('error_message', __('backend.forbidden'));
    }
}

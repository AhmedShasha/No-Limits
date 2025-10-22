<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Closure;
class DisableRoute
{
    public function handle(Request $request, Closure $next)
    {
        if ($this->isBlocked($request)) {
            abort(403);
        }

        return $next($request);
    }

    private function isBlocked(Request $request) :bool
    {
        return str($request->route()->getPrefix())->contains('vendor');
    }
}

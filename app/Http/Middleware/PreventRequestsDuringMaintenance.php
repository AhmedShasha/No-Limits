<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as Middleware;

class PreventRequestsDuringMaintenance extends Middleware
{
    /**
     * The URIs that should be reachable while maintenance mode is enabled.
     *
     * @var array<int, string>
     */
    protected $except = [
          0 => "ar/backend",
          1 => "ar/backend/dashboard",
          2 => "ar/backend/setting/general",
          3 => "ar/backend/maintain",
    ];


}

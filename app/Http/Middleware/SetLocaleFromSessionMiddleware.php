<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocaleFromSessionMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($locale = session()->get('locale')) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}

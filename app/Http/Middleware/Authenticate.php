<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Closure;

class Authenticate extends Middleware
{
    protected function authenticate($request, array $guards)
    {
        foreach ($guards as $guard) {
            if (auth()->guard($guard)->check()) {
                return auth()->shouldUse($guard);
            }
        }

        abort(403, 'Unauthorized');
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAgency
{
    /**
     * Handle an incoming request.
     *
     * This middleware ensures the user is authenticated under the "agency" guard.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response)  $next
     * @return \Illuminate\Http\Response
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('agency')->check()) {
            return redirect()->route('login');
        }
        return $next($request);
    }
}

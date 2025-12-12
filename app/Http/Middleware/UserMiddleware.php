<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Assuming role_id 0 = admin, 1 = user
        if (!Auth::check() || Auth::user()->role_id != 1) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}

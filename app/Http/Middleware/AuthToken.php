<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthToken
{
    public function handle(Request $request, Closure $next)
    {
        if (! Session::has('auth_token')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}

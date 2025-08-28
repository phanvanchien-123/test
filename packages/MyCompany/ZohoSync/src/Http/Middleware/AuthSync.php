<?php

namespace MyCompany\ZohoSync\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthSync
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect()->route('login.form');
        }

        return $next($request);
    }
}


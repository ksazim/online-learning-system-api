<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;

class OptionalAuth
{
    public function handle($request, Closure $next)
    {
        try {
            Auth::guard('sanctum')->user();
        } catch (AuthenticationException $e) {
            // swallow the exception → treat as guest
        }

        return $next($request);
    }
}

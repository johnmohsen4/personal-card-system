<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {

        if(!Auth::check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to access this page.');
        }

        // Check if the user is authenticated and has admin permissions
        if (Auth::check() && Auth::user()->permission_id == 1) {
            return $next($request);
        }

        abort(403, 'Unauthorized Access');
    }
}
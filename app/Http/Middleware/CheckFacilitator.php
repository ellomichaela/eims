<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckFacilitator
{ 
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('facilitator')->check()) {
            return redirect()->route('facilitator.login')->with('error', 'You must be logged in to access this page.');
        }

        return $next($request);
    }
}


<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('backend.login')->with('error', 'Please login first.');
        }

        // Check if admin is active
        if (Auth::guard('admin')->user()->status !== 'active') {
            Auth::guard('admin')->logout();
            return redirect()->route('backend.login')->with('error', 'Your account has been deactivated.');
        }

        return $next($request);
    }
}

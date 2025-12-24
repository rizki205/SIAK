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
    if (auth()->check() && auth()->user()->role !== 'admin') {
        return redirect()->route('perangkat.dashboard');
    }

    // Jangan pakai redirect di sini
    return $next($request);
}
}
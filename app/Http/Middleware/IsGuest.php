<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class isGuest
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() == false) {
            return $next($request);
        }

        $route = Auth::user()->role === 'admin'
            ? 'dashboard'
            : 'warga.dashboard';

        return redirect()->route($route)->with('error', 'Anda sudah login, tidak bisa mengakses halaman ini');
    }
}

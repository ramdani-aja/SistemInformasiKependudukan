<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsWarga
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role === 'warga' && Auth::user()->status === 'active') {
            return $next($request);
        }

        if (Auth::check() && Auth::user()->status === 'pending') {
            Auth::logout();

            return redirect()->route('login')->with('error', 'Akun Anda masih menunggu persetujuan Admin.');
        }

        return redirect()->route('login')->with('error', 'Silakan login sebagai warga yang aktif.');
    }
}

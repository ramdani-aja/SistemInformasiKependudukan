<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsLoggedIn
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if (Auth::user()->status === 'pending') {
                Auth::logout();

                return redirect()->route('login')->with('error', 'Akun Anda masih menunggu persetujuan Admin.');
            }
            if (Auth::user()->status === 'rejected') {
                Auth::logout();

                return redirect()->route('login')->with('error', 'Akun Anda telah ditolak oleh Admin.');
            }

            return $next($request);
        }

        return redirect()->route('login')->with('error', 'Silahkan Login terlebih dahulu untuk mengakses halaman selanjutnya');
    }
}

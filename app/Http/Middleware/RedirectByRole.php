<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectByRole
{
    public function handle(Request $request, Closure $next)
    {
        // kalau user belum login, lanjut saja
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();

        if ($request->is('dashboard')) {

            if ($user->role === 'admin') {
                return redirect('/admin');
            } elseif ($user->role === 'guru') {
                return redirect('/guru');
            } elseif ($user->role === 'guru_bk') {
                return redirect('/bk');
            } elseif ($user->role === 'ortu') {
                return redirect('/ortu');
            }
        }

        return $next($request);
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsOwner
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if ((Auth::user()->role ?? 'customer') !== 'owner') {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}

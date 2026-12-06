<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/kas/login');
        }

        if (!in_array(Auth::user()->role, $roles, true)) {
            abort(403, 'Akses ditolak. Fitur ini khusus untuk role: ' . implode(', ', $roles));
        }

        return $next($request);
    }
}
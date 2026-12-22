<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminOnly
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            abort(404); // kalau belum login → langsung forbidden
        }

        if (!in_array(Auth::user()->role, ['admin', 'super admin'])) {
            abort(404); // kalau role bukan admin/super admin
        }

        return $next($request);
    }
}

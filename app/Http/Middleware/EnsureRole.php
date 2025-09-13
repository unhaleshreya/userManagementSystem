<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();
        if (!$user || strcasecmp($user->role, $role) !== 0) {
            abort(403, 'Unauthorized');
        }
        return $next($request);
    }
}



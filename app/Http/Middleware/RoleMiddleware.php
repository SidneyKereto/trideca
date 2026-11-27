<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (!$user || !in_array($user->role->name, $roles)) {
            abort(403, 'You are not allowed to access this page.');
        }
        if ($user->status !== 'Active') {
            abort(403, 'Your account is suspended.');
        }
        return $next($request);
    }
}

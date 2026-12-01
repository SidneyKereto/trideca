<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // 1. Account Status Enforcement (Pending, Suspended, or Terminated Lockout)
        if (in_array($user->status, ['Pending', 'Suspended', 'Terminated'])) {
            $statusReason = match ($user->status) {
                'Pending' => 'Your account registration is currently pending verification officer approval.',
                'Terminated' => 'Your account has been permanently terminated by an administrator.',
                default => 'Your account has been suspended by an administrator.',
            };

            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => $statusReason,
            ]);
        }

        // 2. Role Verification with Super Admin Override
        $userRole = $user->role->name ?? null;

        if (!in_array($userRole, $roles) && $userRole !== 'Super Admin') {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}

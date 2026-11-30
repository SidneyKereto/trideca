<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerIsVerified
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ($user->role->name ?? null) === 'Seller') {
            $profile = $user->sellerProfile;

            if (! $profile || $profile->kyc_status !== 'Verified') {
                return redirect()->route('home')
                    ->with('warning', 'Your seller KYC documents (ID/Passport & KRA PIN) are still pending verification before you can manage or list parcels.');
            }
        }

        return $next($request);
    }
}
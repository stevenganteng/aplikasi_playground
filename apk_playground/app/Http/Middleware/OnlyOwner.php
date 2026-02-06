<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OnlyOwner
{
    /**
     * Hanya role owner yang boleh lewat. Superadmin tidak boleh akses Pengaturan Pembayaran.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->canAccessPaymentSettings()) {
            abort(403, 'Fitur ini hanya untuk Owner. Superadmin tidak dapat mengakses Pengaturan Pembayaran.');
        }

        return $next($request);
    }
}

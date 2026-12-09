<?php

namespace App\Http\Middleware;

use App\Models\Affiliate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AffiliateAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        $affiliateId = session('affiliate_id');
        if (!$affiliateId) {
            return redirect()->route('affiliate.landing')->with('error', 'Silakan masuk dengan akun Google terlebih dahulu untuk mengakses dashboard afiliasi.');
        }

        $affiliate = Affiliate::find($affiliateId);
        if (!$affiliate || !$affiliate->is_active) {
            session()->forget('affiliate_id');
            return redirect()->route('affiliate.landing')->with('error', 'Akun afiliasi tidak ditemukan atau sedang dinonaktifkan.');
        }

        // Share current affiliate object to views and request
        view()->share('currentAffiliate', $affiliate);
        $request->merge(['affiliate' => $affiliate]);

        return $next($request);
    }
}

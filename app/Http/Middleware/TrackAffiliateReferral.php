<?php

namespace App\Http\Middleware;

use App\Models\Affiliate;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class TrackAffiliateReferral
{
    public function handle(Request $request, Closure $next): Response
    {
        $refCode = trim((string) $request->get('ref', ''));
        if ($refCode !== '') {
            $exists = Affiliate::where('referral_code', $refCode)
                ->where('is_active', true)
                ->exists();

            if ($exists) {
                Cookie::queue('azolatekno_ref', $refCode, 60 * 24 * 30); // 30 hari
            }
        }

        return $next($request);
    }
}

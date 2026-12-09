<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // Batas per route untuk endpoint /tools/api/*. Memakai throttle:N,1 biasa tidak
        // cukup: untuk pengunjung tanpa login Laravel hanya memakai "domain|ip" sebagai
        // kunci, sehingga SEMUA route throttle berbagi satu ember per IP dan batas tiap
        // route jadi tidak independen. Di sini nama route ikut dalam kunci.
        RateLimiter::for('tools-api', function (Request $request) {
            $limits = [
                'tools.api.pagespeed' => 10,
                'tools.api.tech-detect' => 20,
                'tools.api.compare-meta' => 15,
                'tools.api.sitemap-graph' => 15,
                'tools.api.urlhaus-check' => 20,
                'tools.api.ssl-check' => 20,
                'tools.api.ip-lookup' => 20,
                'tools.api.unsplash-search' => 15,
                'tools.api.ai-crawler-check' => 15,
                'tools.api.ai-readiness' => 6,
                'tools.api.llms-fetch' => 15,
            ];

            $name = $request->route()?->getName() ?? 'tools.api';

            return Limit::perMinute($limits[$name] ?? 15)->by($name . '|' . $request->ip());
        });
    }
}

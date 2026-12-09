<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->guest(route('admin.login'))->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $user = Auth::user();

        // Verifikasi apakah email admin terdaftar di config/admin.php atau user adalah admin
        if (!User::isAllowedAdminEmail($user->email)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->with('error', 'Akun Anda tidak memiliki akses ke panel admin.');
        }

        return $next($request);
    }
}

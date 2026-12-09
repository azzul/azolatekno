<?php

namespace App\Http\Controllers\Affiliate;

use App\Http\Controllers\Controller;
use App\Models\Affiliate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class AffiliateAuthController extends Controller
{
    public function redirectGoogle(): RedirectResponse
    {
        abort_unless(config('services.google.client_id') && config('services.google.client_secret'), 503, 'Login Google belum dikonfigurasi di server.');

        return Socialite::driver('google')
            ->redirectUrl(route('affiliate.auth.google.callback'))
            ->scopes(['openid', 'email', 'profile'])
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callbackGoogle(): RedirectResponse
    {
        try {
            $google = Socialite::driver('google')
                ->redirectUrl(route('affiliate.auth.google.callback'))
                ->user();
        } catch (Throwable $e) {
            Log::warning('Login affiliate Google gagal: ' . $e->getMessage());
            return redirect()->route('affiliate.landing')->with('error', 'Login Google gagal: ' . $e->getMessage());
        }

        $email = Str::lower(trim((string) $google->getEmail()));
        $name = trim((string) $google->getName()) ?: $email;
        $avatar = $google->getAvatar();
        $googleId = (string) $google->getId();

        if ($email === '') {
            return redirect()->route('affiliate.landing')->with('error', 'Email tidak terdeteksi dari akun Google Anda.');
        }

        // Cari atau daftarkan akun affiliator baru
        $affiliate = Affiliate::where('email', $email)->first();

        if (!$affiliate) {
            $refCode = Affiliate::generateUniqueCode($name);
            $affiliate = Affiliate::create([
                'name' => $name,
                'email' => $email,
                'avatar' => $avatar,
                'google_id' => $googleId,
                'referral_code' => $refCode,
                'is_active' => true,
            ]);
        } else {
            // Update info profil terkini dari Google jika ada perubahan
            $affiliate->update([
                'name' => $name,
                'avatar' => $avatar ?: $affiliate->avatar,
                'google_id' => $googleId ?: $affiliate->google_id,
            ]);
        }

        if (!$affiliate->is_active) {
            return redirect()->route('affiliate.landing')->with('error', 'Akun kemitraan Anda dinonaktifkan oleh admin. Silakan hubungi kami.');
        }

        // Simpan sesi login affiliator
        session(['affiliate_id' => $affiliate->id]);
        request()->session()->regenerate();

        return redirect()->route('affiliate.dashboard')->with('success', 'Selamat datang di Dashboard Kemitraan Azolatekno, ' . $affiliate->name . '!');
    }

    public function logout(): RedirectResponse
    {
        session()->forget('affiliate_id');
        request()->session()->regenerate();

        return redirect()->route('affiliate.landing')->with('success', 'Anda telah berhasil keluar dari akun afiliasi.');
    }
}

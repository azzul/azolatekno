<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * Login /admin lewat Google. Tidak ada form password: hanya email pada config('admin.allowed_emails')
 * dengan email Google yang sudah terverifikasi yang diterima.
 */
class AdminGoogleController extends Controller
{
    public function redirect(): RedirectResponse
    {
        abort_unless(config('services.google.client_id') && config('services.google.client_secret'), 503, 'Login Google belum dikonfigurasi.');

        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            Log::warning('Login admin Google gagal: ' . $e->getMessage());

            return $this->deny('Login Google gagal. Silakan coba lagi.');
        }

        $email = Str::lower(trim((string) $google->getEmail()));
        $verified = (bool) ($google->user['email_verified'] ?? false);

        if ($email === '' || ! $verified || ! User::isAllowedAdminEmail($email)) {
            Log::warning('Login admin Google ditolak untuk: ' . $email);

            return $this->deny('Akun Google ini tidak diizinkan masuk.');
        }

        $user = User::where('email', $email)->first() ?? User::create([
            'name' => $google->getName() ?: $email,
            'email' => $email,
            // Password acak yang tidak diketahui siapa pun: akses hanya lewat Google.
            'password' => Str::random(64),
        ]);

        Auth::login($user, true);
        request()->session()->regenerate();

        return redirect()->intended(url('/admin'));
    }

    private function deny(string $message): RedirectResponse
    {
        return redirect('/admin/login')->with('oauth_error', $message);
    }
}

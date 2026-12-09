<?php

namespace App\Filament\Pages\Auth;

use Filament\Facades\Filament;
use Filament\Pages\SimplePage;

/**
 * Halaman login /admin tanpa username dan password: hanya tombol Masuk dengan Google.
 */
class GoogleLogin extends SimplePage
{
    protected static string $view = 'filament.pages.auth.google-login';

    public function mount(): void
    {
        if (Filament::auth()->check()) {
            redirect()->intended(Filament::getUrl());
        }
    }

    public function getTitle(): string
    {
        return 'Masuk';
    }

    public function getHeading(): string
    {
        return 'Masuk ke Admin';
    }

    public function getSubHeading(): string
    {
        return 'Hanya akun Google yang terdaftar yang dapat masuk.';
    }

    public function getErrorMessage(): ?string
    {
        return session('oauth_error');
    }
}

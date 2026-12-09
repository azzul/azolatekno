<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Email yang boleh masuk admin (config/admin.php), dibandingkan tanpa peduli huruf besar/kecil.
     */
    public static function isAllowedAdminEmail(?string $email): bool
    {
        $allowed = array_map(fn ($e) => Str::lower(trim($e)), config('admin.allowed_emails', []));

        return $email !== null && in_array(Str::lower(trim($email)), $allowed, true);
    }

    /**
     * Sesi lama milik email di luar daftar (misalnya akun password lama) otomatis tidak bisa membuka panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return static::isAllowedAdminEmail($this->email);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}

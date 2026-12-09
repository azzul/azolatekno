<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Affiliate extends Model
{
    use HasFactory;

    protected $table = 'affiliates';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'avatar',
        'google_id',
        'whatsapp',
        'referral_code',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
        'total_earnings',
        'balance',
        'paid_out',
        'is_active',
    ];

    protected $casts = [
        'total_earnings' => 'decimal:2',
        'balance' => 'decimal:2',
        'paid_out' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function commissions(): HasMany
    {
        return $this->hasMany(AffiliateCommission::class, 'affiliate_id')->orderByDesc('created_at');
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(AffiliateWithdrawal::class, 'affiliate_id')->orderByDesc('created_at');
    }

    public function getReferralUrlAttribute(): string
    {
        return url('/?ref=' . $this->referral_code);
    }

    public static function generateUniqueCode(string $name): string
    {
        $base = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', Str::slug($name, '')));
        if (strlen($base) < 3) {
            $base = 'AZL';
        } else {
            $base = substr($base, 0, 6);
        }

        do {
            $code = $base . rand(100, 999);
        } while (self::where('referral_code', $code)->exists());

        return $code;
    }

    public function recalculateBalances(): void
    {
        $approvedEarnings = (float) $this->commissions()->where('status', 'approved')->sum('commission_amount');
        $approvedWithdrawals = (float) $this->withdrawals()->whereIn('status', ['pending', 'approved'])->sum('amount');
        $paidWithdrawals = (float) $this->withdrawals()->where('status', 'approved')->sum('amount');

        $this->total_earnings = $approvedEarnings;
        $this->balance = max(0, $approvedEarnings - $approvedWithdrawals);
        $this->paid_out = $paidWithdrawals;
        $this->save();
    }
}

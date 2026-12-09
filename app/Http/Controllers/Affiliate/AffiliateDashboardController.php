<?php

namespace App\Http\Controllers\Affiliate;

use App\Http\Controllers\Controller;
use App\Models\Affiliate;
use App\Models\AffiliateWithdrawal;
use App\Models\MetaTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AffiliateDashboardController extends Controller
{
    const MIN_WITHDRAWAL = 250000;
    const BANK_ADMIN_FEE = 2500;

    public function landing(): View
    {
        $meta = new MetaTag([
            'title' => 'Program Afiliasi Azolatekno – Dapatkan Komisi 10% Tiap Klien Deal Jasa Website & SEO',
            'description' => 'Raih penghasilan pasif tanpa modal dari program kemitraan resmi Azolatekno. Dapatkan komisi 10% setiap rekomendasi deal jasa website & SEO. Transparan, minimal pencairan Rp250.000.',
            'keywords' => 'program afiliasi website, affiliate marketing jasa, komisi jasa website, kemitraan azolatekno, affiliate seo',
            'og_title' => 'Program Afiliasi Resmi Azolatekno – Komisi 10% per Deal',
            'og_description' => 'Dapatkan passive income 10% per deal jasa website & SEO. Cukup sebar link referral Anda, pantau pendapatan real-time di dashboard.',
            'og_image' => 'img/share-azolatekno.jpg',
        ]);

        $currentAffiliate = null;
        if (session()->has('affiliate_id')) {
            $currentAffiliate = Affiliate::find(session('affiliate_id'));
        }

        return view('affiliate.landing', compact('meta', 'currentAffiliate'));
    }

    public function dashboard(): View
    {
        $affiliateId = session('affiliate_id');
        $affiliate = Affiliate::with(['commissions', 'withdrawals'])->findOrFail($affiliateId);
        $affiliate->recalculateBalances();

        $meta = new MetaTag([
            'title' => 'Dashboard Kemitraan Afiliasi – Azolatekno',
            'description' => 'Dashboard monitoring komisi dan performa link referral kemitraan Azolatekno.',
        ]);

        $minWithdrawal = self::MIN_WITHDRAWAL;
        $adminFee = self::BANK_ADMIN_FEE;

        return view('affiliate.dashboard', compact('affiliate', 'meta', 'minWithdrawal', 'adminFee'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $affiliateId = session('affiliate_id');
        $affiliate = Affiliate::findOrFail($affiliateId);

        $validated = $request->validate([
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'bank_name' => ['nullable', 'string', 'max:60'],
            'bank_account_number' => ['nullable', 'string', 'max:60'],
            'bank_account_name' => ['nullable', 'string', 'max:100'],
        ]);

        $affiliate->update($validated);

        return redirect()->route('affiliate.dashboard')->with('success', 'Profil dan informasi rekening pencairan berhasil diperbarui!');
    }

    public function requestWithdrawal(Request $request): RedirectResponse
    {
        $affiliateId = session('affiliate_id');
        $affiliate = Affiliate::findOrFail($affiliateId);
        $affiliate->recalculateBalances();

        $request->validate([
            'amount' => ['required', 'numeric', 'min:' . self::MIN_WITHDRAWAL],
            'bank_name' => ['required', 'string', 'max:60'],
            'bank_account_number' => ['required', 'string', 'max:60'],
            'bank_account_name' => ['required', 'string', 'max:100'],
        ]);

        $amount = (float) $request->input('amount');

        if ($amount > (float) $affiliate->balance) {
            return redirect()->route('affiliate.dashboard')->with('error', 'Saldo siap cair Anda saat ini (Rp ' . number_format($affiliate->balance, 0, ',', '.') . ') tidak mencukupi untuk penarikan sebesar Rp ' . number_format($amount, 0, ',', '.') . '.');
        }

        // Hitung biaya admin bank (ditanggung affiliator)
        $adminFee = self::BANK_ADMIN_FEE;
        $netAmount = max(0, $amount - $adminFee);

        AffiliateWithdrawal::create([
            'affiliate_id' => $affiliate->id,
            'amount' => $amount,
            'admin_fee' => $adminFee,
            'net_amount' => $netAmount,
            'bank_name' => $request->input('bank_name'),
            'bank_account_number' => $request->input('bank_account_number'),
            'bank_account_name' => $request->input('bank_account_name'),
            'status' => 'pending',
            'notes' => 'Pengajuan penarikan dana oleh mitra.',
        ]);

        // Simpan juga informasi rekening ke profil affiliator agar mempermudah penarikan berikutnya
        $affiliate->update([
            'bank_name' => $request->input('bank_name'),
            'bank_account_number' => $request->input('bank_account_number'),
            'bank_account_name' => $request->input('bank_account_name'),
        ]);

        $affiliate->recalculateBalances();

        return redirect()->route('affiliate.dashboard')->with('success', 'Permintaan pencairan dana sebesar Rp ' . number_format($amount, 0, ',', '.') . ' (Diterima bersih: Rp ' . number_format($netAmount, 0, ',', '.') . ') berhasil diajukan! Tim Azolatekno akan memproses transfer dalam 1x24 jam kerja.');
    }
}

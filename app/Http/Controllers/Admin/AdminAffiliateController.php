<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate;
use App\Models\AffiliateCommission;
use App\Models\AffiliateWithdrawal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAffiliateController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $query = Affiliate::withCount('commissions');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('referral_code', 'like', "%{$search}%")
                  ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        $affiliates = $query->orderByDesc('balance')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $totalAffiliates = Affiliate::count();
        $totalBalanceOwed = (float) Affiliate::sum('balance');
        $totalPaidOut = (float) Affiliate::sum('paid_out');
        $pendingWithdrawalsCount = AffiliateWithdrawal::where('status', 'pending')->count();

        return view('admin.affiliate.index', compact(
            'affiliates',
            'search',
            'totalAffiliates',
            'totalBalanceOwed',
            'totalPaidOut',
            'pendingWithdrawalsCount'
        ));
    }

    public function show(int $id): View
    {
        $affiliate = Affiliate::with(['commissions', 'withdrawals'])->findOrFail($id);
        $affiliate->recalculateBalances();

        return view('admin.affiliate.show', compact('affiliate'));
    }

    public function storeCommission(Request $request): RedirectResponse
    {
        $request->validate([
            'affiliate_id' => ['required', 'exists:affiliates,id'],
            'client_name' => ['required', 'string', 'max:255'],
            'project_name' => ['required', 'string', 'max:255'],
            'deal_amount' => ['required', 'numeric', 'min:0'],
            'commission_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $rate = (float) ($request->input('commission_rate') ?: 10.00);
        $dealAmount = (float) $request->input('deal_amount');
        $commissionAmount = round($dealAmount * ($rate / 100), 2);

        $affiliate = Affiliate::findOrFail($request->input('affiliate_id'));

        AffiliateCommission::create([
            'affiliate_id' => $affiliate->id,
            'client_name' => $request->input('client_name'),
            'project_name' => $request->input('project_name'),
            'deal_amount' => $dealAmount,
            'commission_rate' => $rate,
            'commission_amount' => $commissionAmount,
            'status' => 'approved',
            'notes' => $request->input('notes'),
        ]);

        $affiliate->recalculateBalances();

        return redirect()->back()->with('success', 'Komisi deal berhasil dicatat! Komisi ' . $rate . '% (Rp ' . number_format($commissionAmount, 0, ',', '.') . ') telah masuk ke saldo ' . $affiliate->name . '.');
    }

    public function withdrawals(Request $request): View
    {
        $status = $request->get('status');
        $query = AffiliateWithdrawal::with('affiliate');

        if ($status) {
            $query->where('status', $status);
        }

        $withdrawals = $query->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.affiliate.withdrawals', compact('withdrawals', 'status'));
    }

    public function approveWithdrawal(int $id): RedirectResponse
    {
        $withdrawal = AffiliateWithdrawal::with('affiliate')->findOrFail($id);
        $withdrawal->status = 'approved';
        $withdrawal->paid_at = now();
        $withdrawal->save();

        if ($withdrawal->affiliate) {
            $withdrawal->affiliate->recalculateBalances();
        }

        return redirect()->back()->with('success', 'Penarikan dana sebesar Rp ' . number_format($withdrawal->net_amount, 0, ',', '.') . ' berhasil ditandai SUDAH DITRANSFER (Approved).');
    }

    public function rejectWithdrawal(Request $request, int $id): RedirectResponse
    {
        $withdrawal = AffiliateWithdrawal::with('affiliate')->findOrFail($id);
        $withdrawal->status = 'rejected';
        $withdrawal->notes = $request->input('notes', 'Ditolak oleh admin');
        $withdrawal->save();

        if ($withdrawal->affiliate) {
            $withdrawal->affiliate->recalculateBalances();
        }

        return redirect()->back()->with('success', 'Permintaan penarikan dana ditolak. Saldo dikembalikan ke akun mitra.');
    }
}

@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.affiliate.index') }}" class="rounded-xl border border-slate-700 bg-slate-800 p-2 text-slate-300 hover:text-white transition">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M15 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Detail Mitra: {{ $affiliate->name }}</h1>
                <p class="text-xs text-slate-400 mt-0.5">Kode Referral: <span class="font-mono font-bold text-brand-400">{{ $affiliate->referral_code }}</span> &bull; Terdaftar {{ $affiliate->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <button type="button" onclick="openDealModal()" class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white shadow hover:bg-brand-500 transition">
            + Catat Komisi untuk {{ $affiliate->name }}
        </button>
    </div>

    <!-- 3 Mini Stats -->
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-800 bg-navy-900/90 p-5">
            <p class="text-xs font-medium text-slate-400">Saldo Siap Ditarik</p>
            <p class="mt-2 text-2xl font-bold text-amber-400">Rp {{ number_format($affiliate->balance, 0, ',', '.') }}</p>
            <p class="mt-2 text-[11px] text-slate-500">Min. penarikan Rp 250.000</p>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-navy-900/90 p-5">
            <p class="text-xs font-medium text-slate-400">Total Komisi Didapat</p>
            <p class="mt-2 text-2xl font-bold text-white">Rp {{ number_format($affiliate->total_earnings, 0, ',', '.') }}</p>
            <p class="mt-2 text-[11px] text-slate-500">{{ $affiliate->commissions->count() }} proyek sukses</p>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-navy-900/90 p-5">
            <p class="text-xs font-medium text-slate-400">Rekening Pencairan</p>
            <p class="mt-1 text-sm font-bold text-white">{{ $affiliate->bank_name ?: 'Belum diisi' }}</p>
            <p class="text-xs text-slate-400">{{ $affiliate->bank_account_number }} {{ $affiliate->bank_account_name ? '(' . $affiliate->bank_account_name . ')' : '' }}</p>
            <p class="mt-1 text-[11px] text-emerald-400">WA: {{ $affiliate->whatsapp ?: '-' }}</p>
        </div>
    </div>

    <!-- 2 Tables: Riwayat Komisi & Penarikan -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Komisi -->
        <div class="rounded-2xl border border-slate-800 bg-navy-900/90 p-5 overflow-hidden">
            <h3 class="font-bold text-sm text-white mb-3">Daftar Komisi Proyek Masuk</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-400 uppercase text-[10px]">
                            <th class="py-2">Proyek / Klien</th>
                            <th class="py-2">Nilai Deal</th>
                            <th class="py-2">Komisi 10%</th>
                            <th class="py-2 text-right">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-slate-300">
                        @forelse($affiliate->commissions as $comm)
                            <tr>
                                <td class="py-2.5 pr-2">
                                    <p class="font-semibold text-white">{{ $comm->project_name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $comm->client_name }}</p>
                                </td>
                                <td class="py-2.5 text-slate-400">Rp {{ number_format($comm->deal_amount, 0, ',', '.') }}</td>
                                <td class="py-2.5 font-bold text-emerald-400">+Rp {{ number_format($comm->commission_amount, 0, ',', '.') }}</td>
                                <td class="py-2.5 text-right text-slate-500 text-[11px]">{{ $comm->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-500 italic">Belum ada komisi tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Penarikan -->
        <div class="rounded-2xl border border-slate-800 bg-navy-900/90 p-5 overflow-hidden">
            <h3 class="font-bold text-sm text-white mb-3">Riwayat Penarikan Dana</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-400 uppercase text-[10px]">
                            <th class="py-2">Jumlah</th>
                            <th class="py-2">Rekening</th>
                            <th class="py-2 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60 text-slate-300">
                        @forelse($affiliate->withdrawals as $w)
                            <tr>
                                <td class="py-2.5">
                                    <p class="font-bold text-white">Rp {{ number_format($w->amount, 0, ',', '.') }}</p>
                                    <p class="text-[10px] text-slate-400">Diterima: Rp {{ number_format($w->net_amount, 0, ',', '.') }}</p>
                                </td>
                                <td class="py-2.5 text-slate-400">
                                    {{ $w->bank_name }} - {{ $w->bank_account_number }}
                                </td>
                                <td class="py-2.5 text-right">
                                    @if($w->status === 'approved')
                                        <span class="inline-flex rounded-full bg-emerald-500/20 px-2 py-0.5 text-[10px] font-semibold text-emerald-400">Ditransfer</span>
                                    @elseif($w->status === 'pending')
                                        <span class="inline-flex rounded-full bg-amber-500/20 px-2 py-0.5 text-[10px] font-semibold text-amber-400">Pending</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-500/20 px-2 py-0.5 text-[10px] font-semibold text-red-400">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-slate-500 italic">Belum ada riwayat penarikan dana.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Catat Komisi -->
<div id="deal-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy-950/80 p-4" role="dialog" aria-modal="true">
    <div class="w-full max-w-lg rounded-2xl border border-slate-800 bg-navy-900 p-6 shadow-2xl">
        <div class="flex items-center justify-between pb-4 border-b border-slate-800">
            <h3 class="text-base font-bold text-white">Catat Komisi untuk {{ $affiliate->name }}</h3>
            <button type="button" onclick="closeDealModal()" class="text-slate-400 hover:text-white text-lg">&times;</button>
        </div>

        <form action="{{ route('admin.affiliate.commission.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" name="affiliate_id" value="{{ $affiliate->id }}">

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Klien / Pembeli</label>
                    <input type="text" name="client_name" required placeholder="Contoh: Bpk. Budi Santoso" class="w-full text-xs rounded-xl bg-slate-800 border-slate-700 text-white px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Layanan / Proyek</label>
                    <input type="text" name="project_name" required placeholder="Contoh: Website UMKM Resto" class="w-full text-xs rounded-xl bg-slate-800 border-slate-700 text-white px-3 py-2">
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Nilai Deal / Pembayaran (Rp)</label>
                    <input id="modal-deal-amount" type="number" name="deal_amount" required placeholder="2100000" class="w-full text-xs rounded-xl bg-slate-800 border-slate-700 text-white px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Persentase Komisi (%)</label>
                    <input id="modal-rate" type="number" step="0.5" name="commission_rate" value="10" required class="w-full text-xs rounded-xl bg-slate-800 border-slate-700 text-white px-3 py-2">
                </div>
            </div>

            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-3.5 text-xs text-emerald-300 flex items-center justify-between">
                <span>Komisi Masuk Saldo:</span>
                <span id="modal-calc-res" class="text-base font-bold text-emerald-400">Rp 0</span>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-800">
                <button type="button" onclick="closeDealModal()" class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-semibold text-slate-300 hover:bg-slate-800 transition">
                    Batal
                </button>
                <button type="submit" class="btn-primary text-xs px-5 py-2">
                    Simpan Komisi
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
var dealModal = document.getElementById('deal-modal');
var dealInput = document.getElementById('modal-deal-amount');
var rateInput = document.getElementById('modal-rate');
var calcRes = document.getElementById('modal-calc-res');

function openDealModal() {
    dealModal.classList.remove('hidden');
    dealModal.classList.add('flex');
}
function closeDealModal() {
    dealModal.classList.add('hidden');
    dealModal.classList.remove('flex');
}
function recalculate() {
    var deal = Number(dealInput.value) || 0;
    var rate = Number(rateInput.value) || 10;
    var comm = Math.round(deal * (rate / 100));
    calcRes.textContent = 'Rp ' + comm.toLocaleString('id-ID');
}
if (dealInput) dealInput.addEventListener('input', recalculate);
if (rateInput) rateInput.addEventListener('input', recalculate);
</script>
@endpush
@endsection

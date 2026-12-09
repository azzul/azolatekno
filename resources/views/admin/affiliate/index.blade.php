@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Manajemen Program Afiliasi</h1>
            <p class="text-xs text-slate-400 mt-1">Kelola data mitra affiliator, catat komisi deal proyek (10%), dan pantau pengajuan pencairan saldo.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.affiliate.withdrawals') }}" class="relative inline-flex items-center gap-2 rounded-xl bg-slate-800 border border-slate-700 px-4 py-2.5 text-xs font-semibold text-slate-200 hover:bg-slate-700 hover:text-white transition">
                <svg class="h-4 w-4 text-amber-400" viewBox="0 0 24 24" fill="none"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 8c-1.11 0-2.08-.402-2.599-1M12 16v2m9-6a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <span>Kelola Pencairan</span>
                @if($pendingWithdrawalsCount > 0)
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-amber-500 text-[10px] font-bold text-navy-950">
                        {{ $pendingWithdrawalsCount }}
                    </span>
                @endif
            </a>

            <button type="button" onclick="openDealModal()" class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-xs font-semibold text-white shadow-lg shadow-brand-500/20 hover:bg-brand-500 transition">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <span>+ Catat Komisi Deal</span>
            </button>
        </div>
    </div>

    <!-- 4 Stats Cards -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-800 bg-navy-900/90 p-5">
            <p class="text-xs font-medium text-slate-400">Total Mitra Terdaftar</p>
            <p class="mt-2 text-2xl font-bold text-white">{{ $totalAffiliates }}</p>
            <p class="mt-2 text-[11px] text-slate-500">Login via akun Google</p>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-navy-900/90 p-5">
            <p class="text-xs font-medium text-slate-400">Saldo Siap Cair (Kewajiban)</p>
            <p class="mt-2 text-2xl font-bold text-amber-400">Rp {{ number_format($totalBalanceOwed, 0, ',', '.') }}</p>
            <p class="mt-2 text-[11px] text-slate-500">Saldo mitra belum dicairkan</p>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-navy-900/90 p-5">
            <p class="text-xs font-medium text-slate-400">Total Komisi Sudah Ditransfer</p>
            <p class="mt-2 text-2xl font-bold text-emerald-400">Rp {{ number_format($totalPaidOut, 0, ',', '.') }}</p>
            <p class="mt-2 text-[11px] text-slate-500">Akumulasi pencairan selesai</p>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-navy-900/90 p-5">
            <p class="text-xs font-medium text-slate-400">Pencairan Menunggu</p>
            <p class="mt-2 text-2xl font-bold {{ $pendingWithdrawalsCount > 0 ? 'text-amber-400' : 'text-slate-300' }}">{{ $pendingWithdrawalsCount }} Permintaan</p>
            <p class="mt-2 text-[11px] text-slate-500">Min penarikan Rp 250.000</p>
        </div>
    </div>

    <!-- Filter & Table -->
    <div class="rounded-2xl border border-slate-800 bg-navy-900/90 overflow-hidden shadow-xl">
        <div class="p-4 sm:p-5 border-b border-slate-800 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <form action="{{ route('admin.affiliate.index') }}" method="GET" class="flex items-center gap-2 max-w-sm w-full">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, kode ref, WA..." class="w-full text-xs rounded-xl bg-slate-800/80 border-slate-700 text-white placeholder-slate-500 px-3.5 py-2 focus:border-brand-500 focus:ring-brand-500">
                <button type="submit" class="rounded-xl bg-slate-800 px-3 py-2 text-xs font-medium text-slate-300 hover:text-white transition">Cari</button>
            </form>
            <span class="text-xs text-slate-500">Menampilkan {{ $affiliates->total() }} mitra</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 bg-slate-800/40 text-slate-400 uppercase tracking-wider text-[10px]">
                        <th class="p-4">Mitra Affiliator</th>
                        <th class="p-4">Kode Referral</th>
                        <th class="p-4">WhatsApp</th>
                        <th class="p-4">Deal Sukses</th>
                        <th class="p-4">Saldo Siap Cair</th>
                        <th class="p-4">Sudah Ditransfer</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-slate-300">
                    @forelse($affiliates as $mitra)
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    @if($mitra->avatar)
                                        <img src="{{ $mitra->avatar }}" alt="" class="h-9 w-9 rounded-xl object-cover border border-slate-700">
                                    @else
                                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500/20 text-brand-400 font-bold text-xs">
                                            {{ strtoupper(substr($mitra->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-white">{{ $mitra->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $mitra->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 font-mono font-bold text-brand-400 tracking-wider">
                                {{ $mitra->referral_code }}
                            </td>
                            <td class="p-4 text-slate-400">
                                @if($mitra->whatsapp)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $mitra->whatsapp) }}" target="_blank" class="text-emerald-400 hover:underline">
                                        {{ $mitra->whatsapp }}
                                    </a>
                                @else
                                    <span class="text-slate-600">-</span>
                                @endif
                            </td>
                            <td class="p-4 font-semibold text-slate-200">
                                {{ $mitra->commissions_count }} Deal
                            </td>
                            <td class="p-4 font-bold text-amber-400">
                                Rp {{ number_format($mitra->balance, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-slate-400">
                                Rp {{ number_format($mitra->paid_out, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <button type="button" onclick="openDealFor('{{ $mitra->id }}', '{{ addslashes($mitra->name) }}')" class="rounded-lg bg-brand-600/20 border border-brand-500/30 px-2.5 py-1 text-[11px] font-semibold text-brand-300 hover:bg-brand-600 hover:text-white transition">
                                    + Komisi
                                </button>
                                <a href="{{ route('admin.affiliate.show', $mitra->id) }}" class="rounded-lg border border-slate-700 px-2.5 py-1 text-[11px] font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                                    Detail &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-500 italic">
                                Belum ada data mitra affiliator. Ajak calon mitra mendaftar lewat https://azolatekno.com/affiliate!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($affiliates->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $affiliates->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Catat Komisi Deal -->
<div id="deal-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy-950/80 p-4" role="dialog" aria-modal="true">
    <div class="w-full max-w-lg rounded-2xl border border-slate-800 bg-navy-900 p-6 shadow-2xl">
        <div class="flex items-center justify-between pb-4 border-b border-slate-800">
            <h3 class="text-base font-bold text-white">Catat Komisi Deal Proyek (10%)</h3>
            <button type="button" onclick="closeDealModal()" class="text-slate-400 hover:text-white text-lg">&times;</button>
        </div>

        <form action="{{ route('admin.affiliate.commission.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Pilih Mitra Affiliator</label>
                <select id="modal-affiliate-select" name="affiliate_id" required class="w-full text-xs rounded-xl bg-slate-800 border-slate-700 text-white px-3.5 py-2.5 focus:border-brand-500">
                    <option value="">-- Pilih Mitra --</option>
                    @foreach($affiliates as $m)
                        <option value="{{ $m->id }}">{{ $m->name }} (Ref: {{ $m->referral_code }})</option>
                    @endforeach
                </select>
            </div>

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

            <!-- Kalkulasi Otomatis -->
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-3.5 text-xs text-emerald-300 flex items-center justify-between">
                <span>Komisi Masuk Saldo Mitra:</span>
                <span id="modal-calc-res" class="text-base font-bold text-emerald-400">Rp 0</span>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Catatan Tambahan <span class="text-slate-500">(opsional)</span></label>
                <textarea name="notes" rows="2" placeholder="Catatan transaksi atau paket yang dipesan..." class="w-full text-xs rounded-xl bg-slate-800 border-slate-700 text-white px-3 py-2"></textarea>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-800">
                <button type="button" onclick="closeDealModal()" class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-semibold text-slate-300 hover:bg-slate-800 transition">
                    Batal
                </button>
                <button type="submit" class="btn-primary text-xs px-5 py-2">
                    Simpan &amp; Masukkan Saldo
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
var dealModal = document.getElementById('deal-modal');
var selectMitra = document.getElementById('modal-affiliate-select');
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

function openDealFor(id, name) {
    if (selectMitra) selectMitra.value = id;
    openDealModal();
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

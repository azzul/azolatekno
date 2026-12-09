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
                <h1 class="text-2xl font-bold text-white tracking-tight">Pengajuan Pencairan Saldo Mitra</h1>
                <p class="text-xs text-slate-400 mt-0.5">Daftar permintaan transfer komisi oleh affiliator (Min. Rp 250.000, Biaya admin bank ditanggung mitra).</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.affiliate.withdrawals') }}" class="rounded-xl px-3 py-1.5 text-xs font-semibold {{ empty($status) ? 'bg-brand-600 text-white' : 'bg-slate-800 text-slate-300 hover:text-white' }} transition">
                Semua
            </a>
            <a href="{{ route('admin.affiliate.withdrawals', ['status' => 'pending']) }}" class="rounded-xl px-3 py-1.5 text-xs font-semibold {{ $status === 'pending' ? 'bg-amber-500 text-navy-950 font-bold' : 'bg-slate-800 text-slate-300 hover:text-white' }} transition">
                Menunggu Transfer
            </a>
            <a href="{{ route('admin.affiliate.withdrawals', ['status' => 'approved']) }}" class="rounded-xl px-3 py-1.5 text-xs font-semibold {{ $status === 'approved' ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-300 hover:text-white' }} transition">
                Selesai
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="rounded-2xl border border-slate-800 bg-navy-900/90 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 bg-slate-800/40 text-slate-400 uppercase tracking-wider text-[10px]">
                        <th class="p-4">Tanggal Diajukan</th>
                        <th class="p-4">Mitra Affiliator</th>
                        <th class="p-4">Jumlah Ditarik</th>
                        <th class="p-4">Rekening Tujuan Transfer</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Aksi Transfer</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-slate-300">
                    @forelse($withdrawals as $w)
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="p-4 text-slate-400">
                                {{ $w->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="p-4">
                                <p class="font-semibold text-white">{{ $w->affiliate->name ?? 'Mitra' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $w->affiliate->email ?? '' }}</p>
                                @if(!empty($w->affiliate->whatsapp))
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $w->affiliate->whatsapp) }}" target="_blank" class="text-[11px] text-emerald-400 hover:underline">
                                        WA: {{ $w->affiliate->whatsapp }}
                                    </a>
                                @endif
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-base text-white">Rp {{ number_format($w->amount, 0, ',', '.') }}</p>
                                <p class="text-[10px] text-slate-400">
                                    Biaya Adm Bank: <span class="text-amber-400 font-semibold">-Rp {{ number_format($w->admin_fee, 0, ',', '.') }}</span><br>
                                    <strong class="text-emerald-400">Net Ditransfer: Rp {{ number_format($w->net_amount, 0, ',', '.') }}</strong>
                                </p>
                            </td>
                            <td class="p-4 text-slate-200">
                                <p class="font-bold text-brand-300">{{ $w->bank_name }}</p>
                                <p class="font-mono text-xs text-white select-all">{{ $w->bank_account_number }}</p>
                                <p class="text-[11px] text-slate-400">a/n {{ $w->bank_account_name }}</p>
                            </td>
                            <td class="p-4">
                                @if($w->status === 'approved')
                                    <span class="inline-flex rounded-full bg-emerald-500/20 px-2.5 py-1 text-[11px] font-semibold text-emerald-400">
                                        Sudah Ditransfer
                                    </span>
                                    @if($w->paid_at)
                                        <p class="text-[10px] text-slate-500 mt-1">{{ $w->paid_at->format('d/m/y H:i') }}</p>
                                    @endif
                                @elseif($w->status === 'pending')
                                    <span class="inline-flex rounded-full bg-amber-500/20 px-2.5 py-1 text-[11px] font-semibold text-amber-400 animate-pulse">
                                        Menunggu Transfer
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-500/20 px-2.5 py-1 text-[11px] font-semibold text-red-400">
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                @if($w->status === 'pending')
                                    <div class="flex items-center justify-end gap-2">
                                        <form action="{{ route('admin.affiliate.withdrawals.approve', $w->id) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa uang sebesar Rp {{ number_format($w->net_amount, 0, ',', '.') }} sudah Anda transfer ke {{ $w->bank_name }} {{ $w->bank_account_number }}?');">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-500 transition shadow">
                                                Konfirmasi Transfer
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.affiliate.withdrawals.reject', $w->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak penarikan ini? Saldo akan dikembalikan ke akun mitra.');">
                                            @csrf
                                            <button type="submit" class="rounded-xl border border-red-500/30 px-2.5 py-1.5 text-xs font-medium text-red-400 hover:bg-red-500/20 transition">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-500 italic">Selesai diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500 italic">
                                Belum ada riwayat pengajuan penarikan dana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($withdrawals->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $withdrawals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

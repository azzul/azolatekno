@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-ink-50/60 pt-32 pb-24 sm:pt-40 sm:pb-32">
    <div class="container-app">
        <!-- Flash Alert -->
        @if(session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="h-5 w-5 text-emerald-600 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-950">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="h-5 w-5 text-red-600 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-950">&times;</button>
            </div>
        @endif

        <!-- Header Profil Mitra -->
        <div class="flex flex-col gap-4 rounded-3xl border border-ink-100 bg-white p-6 shadow-soft sm:flex-row sm:items-center sm:justify-between sm:p-8">
            <div class="flex items-center gap-4">
                @if($affiliate->avatar)
                    <img src="{{ $affiliate->avatar }}" alt="{{ $affiliate->name }}" class="h-16 w-16 rounded-2xl border border-ink-100 object-cover shadow-sm">
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-100 text-xl font-bold text-brand-700">
                        {{ strtoupper(substr($affiliate->name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="font-display text-xl font-bold text-ink-950 sm:text-2xl">{{ $affiliate->name }}</h1>
                        <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Mitra Aktif</span>
                    </div>
                    <p class="text-xs text-ink-500 mt-1">{{ $affiliate->email }} &bull; Bergabung sejak {{ $affiliate->created_at->format('d M Y') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <form action="{{ route('affiliate.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-xl border border-ink-200 px-4 py-2 text-xs font-semibold text-ink-700 hover:bg-ink-100 hover:text-red-600 transition">
                        Keluar Akun
                    </button>
                </form>
            </div>
        </div>

        <!-- 4 Stat Cards -->
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Saldo Siap Cair -->
            <div class="rounded-3xl border border-brand-200 bg-gradient-to-br from-brand-600 to-emerald-600 p-6 text-white shadow-soft">
                <p class="text-xs font-medium uppercase tracking-wider text-brand-100">Saldo Siap Ditarik</p>
                <p class="mt-2 font-display text-3xl font-extrabold tracking-tight">
                    Rp {{ number_format($affiliate->balance, 0, ',', '.') }}
                </p>
                <div class="mt-4 pt-4 border-t border-white/20 flex items-center justify-between">
                    <span class="text-[11px] text-white/80">Min. cair: Rp {{ number_format($minWithdrawal, 0, ',', '.') }}</span>
                    @if($affiliate->balance >= $minWithdrawal)
                        <button type="button" onclick="openWithdrawModal()" class="rounded-lg bg-white px-3 py-1.5 text-xs font-bold text-brand-700 shadow hover:bg-brand-50 transition">
                            Tarik Saldo &rarr;
                        </button>
                    @else
                        <span class="text-[11px] font-semibold text-white/70 italic">Belum Cukup</span>
                    @endif
                </div>
            </div>

            <!-- Total Komisi -->
            <div class="rounded-3xl border border-ink-100 bg-white p-6 shadow-soft">
                <p class="text-xs font-medium uppercase tracking-wider text-ink-500">Total Komisi Diperoleh</p>
                <p class="mt-2 font-display text-3xl font-bold text-ink-900">
                    Rp {{ number_format($affiliate->total_earnings, 0, ',', '.') }}
                </p>
                <p class="mt-4 text-[11px] text-ink-400 border-t border-ink-100 pt-3">Akumulasi komisi deal 10%</p>
            </div>

            <!-- Total Dicairkan -->
            <div class="rounded-3xl border border-ink-100 bg-white p-6 shadow-soft">
                <p class="text-xs font-medium uppercase tracking-wider text-ink-500">Total Sudah Dicairkan</p>
                <p class="mt-2 font-display text-3xl font-bold text-ink-900">
                    Rp {{ number_format($affiliate->paid_out, 0, ',', '.') }}
                </p>
                <p class="mt-4 text-[11px] text-ink-400 border-t border-ink-100 pt-3">Dana yang telah ditransfer ke rekening</p>
            </div>

            <!-- Total Deal -->
            <div class="rounded-3xl border border-ink-100 bg-white p-6 shadow-soft">
                <p class="text-xs font-medium uppercase tracking-wider text-ink-500">Total Klien / Proyek Deal</p>
                <p class="mt-2 font-display text-3xl font-bold text-brand-600">
                    {{ $affiliate->commissions->count() }}
                </p>
                <p class="mt-4 text-[11px] text-ink-400 border-t border-ink-100 pt-3">Proyek dari rekomendasi Anda</p>
            </div>
        </div>

        <!-- Referral Link & Promotion Box -->
        <div class="mt-8 rounded-3xl border border-ink-100 bg-white p-6 shadow-soft sm:p-8">
            <h2 class="font-display text-lg font-bold text-ink-900 sm:text-xl">Link Referral Khusus Anda</h2>
            <p class="text-xs text-ink-500 mt-1">Bagikan link atau kode ini kepada rekan Anda. Setiap kali mereka berkonsultasi dan deal jasa di Azolatekno, Anda otomatis mendapatkan komisi 10%.</p>

            <div class="mt-5 grid gap-4 lg:grid-cols-3">
                <div class="lg:col-span-2">
                    <label class="block text-xs font-semibold text-ink-700 mb-1.5">Tautan Referral (Masa Aktif 30 Hari)</label>
                    <div class="flex items-center gap-2">
                        <input id="ref-url" type="text" readonly value="{{ $affiliate->referral_url }}" class="w-full text-xs font-mono rounded-xl bg-ink-50 border border-ink-200 text-ink-800 px-3.5 py-2.5 focus:outline-none">
                        <button type="button" onclick="copyRefUrl()" class="shrink-0 rounded-xl bg-brand-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-brand-500 transition shadow-sm">
                            Salin Link
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink-700 mb-1.5">Kode Referral Singkat</label>
                    <div class="flex items-center gap-2">
                        <input id="ref-code" type="text" readonly value="{{ $affiliate->referral_code }}" class="w-full text-xs font-mono font-bold tracking-wider rounded-xl bg-ink-50 border border-ink-200 text-ink-800 px-3.5 py-2.5 focus:outline-none text-center">
                        <button type="button" onclick="copyRefCode()" class="shrink-0 rounded-xl border border-ink-200 px-4 py-2.5 text-xs font-semibold text-ink-700 hover:bg-ink-100 transition">
                            Salin Kode
                        </button>
                    </div>
                </div>
            </div>

            <!-- Share Buttons -->
            <div class="mt-6 pt-6 border-t border-ink-100 flex flex-wrap items-center gap-3">
                <span class="text-xs font-semibold text-ink-600">Bagikan Cepat:</span>
                @php
                    $waText = urlencode("Halo! Kalau kamu butuh jasa pembuatan website profesional, toko online, atau optimasi SEO & AI terpercaya, aku rekomendasikan Azolatekno: " . $affiliate->referral_url);
                @endphp
                <a href="https://api.whatsapp.com/send?text={{ $waText }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-500 transition shadow-sm">
                    <svg class="h-4 w-4 fill-white" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>Bagikan ke WhatsApp</span>
                </a>
                <button type="button" onclick="copyTemplate()" class="inline-flex items-center gap-2 rounded-xl border border-ink-200 px-4 py-2 text-xs font-semibold text-ink-700 hover:bg-ink-50 transition">
                    <span>Salin Draf Pesan Promosi</span>
                </button>
            </div>
        </div>

        <!-- Profil & Rekening Pencairan Form -->
        <div class="mt-8 rounded-3xl border border-ink-100 bg-white p-6 shadow-soft sm:p-8">
            <h2 class="font-display text-lg font-bold text-ink-900 sm:text-xl">Pengaturan Profil &amp; Rekening Pencairan</h2>
            <p class="text-xs text-ink-500 mt-1">Lengkapi nomor WhatsApp Anda dan data rekening tujuan untuk mempermudah transfer komisi saat Anda melakukan penarikan.</p>

            <form action="{{ route('affiliate.profile.update') }}" method="POST" class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-ink-700 mb-1.5">Nomor WhatsApp <span class="text-ink-400 font-normal">(opsional)</span></label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $affiliate->whatsapp) }}" placeholder="081234567890" class="w-full text-xs rounded-xl border-ink-200 px-3.5 py-2.5 focus:border-brand-500 focus:ring-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink-700 mb-1.5">Nama Bank / e-Wallet</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $affiliate->bank_name) }}" placeholder="BCA / Mandiri / BRI / Dana" class="w-full text-xs rounded-xl border-ink-200 px-3.5 py-2.5 focus:border-brand-500 focus:ring-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink-700 mb-1.5">Nomor Rekening / No. HP e-Wallet</label>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $affiliate->bank_account_number) }}" placeholder="Contoh: 1234567890" class="w-full text-xs rounded-xl border-ink-200 px-3.5 py-2.5 focus:border-brand-500 focus:ring-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink-700 mb-1.5">Atas Nama Pemilik Rekening</label>
                    <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $affiliate->bank_account_name) }}" placeholder="Nama sesuai buku tabungan" class="w-full text-xs rounded-xl border-ink-200 px-3.5 py-2.5 focus:border-brand-500 focus:ring-brand-500">
                </div>

                <div class="sm:col-span-2 lg:col-span-4 flex justify-end pt-2">
                    <button type="submit" class="btn-primary text-xs px-6 py-2.5">
                        Simpan Rekening Pencairan
                    </button>
                </div>
            </form>
        </div>

        <!-- 2 Tables: Riwayat Komisi & Riwayat Penarikan -->
        <div class="mt-8 grid gap-8 lg:grid-cols-2">
            <!-- Riwayat Komisi Deal -->
            <div class="rounded-3xl border border-ink-100 bg-white p-6 shadow-soft">
                <h3 class="font-display text-base font-bold text-ink-900 flex items-center justify-between">
                    <span>Riwayat Komisi Proyek (10%)</span>
                    <span class="text-xs font-normal text-ink-500">{{ $affiliate->commissions->count() }} transaksi</span>
                </h3>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-ink-100 text-ink-400 font-semibold uppercase tracking-wider text-[10px]">
                                <th class="py-2.5">Proyek &amp; Klien</th>
                                <th class="py-2.5">Nilai Deal</th>
                                <th class="py-2.5">Komisi 10%</th>
                                <th class="py-2.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-100">
                            @forelse($affiliate->commissions as $comm)
                                <tr>
                                    <td class="py-3 pr-2">
                                        <p class="font-semibold text-ink-900">{{ $comm->project_name }}</p>
                                        <p class="text-[11px] text-ink-500">Klien: {{ $comm->client_name }} &bull; {{ $comm->created_at->format('d/m/Y') }}</p>
                                    </td>
                                    <td class="py-3 text-ink-700">Rp {{ number_format($comm->deal_amount, 0, ',', '.') }}</td>
                                    <td class="py-3 font-bold text-emerald-600">+Rp {{ number_format($comm->commission_amount, 0, ',', '.') }}</td>
                                    <td class="py-3 text-right">
                                        @if($comm->status === 'approved')
                                            <span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Disetujui</span>
                                        @elseif($comm->status === 'pending')
                                            <span class="inline-flex rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700">Pending</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-semibold text-red-700">Batal</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-ink-400 italic">
                                        Belum ada komisi tercatat. Bagikan link referral Anda untuk mulai mendapatkan komisi!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Riwayat Penarikan Dana -->
            <div class="rounded-3xl border border-ink-100 bg-white p-6 shadow-soft">
                <h3 class="font-display text-base font-bold text-ink-900 flex items-center justify-between">
                    <span>Riwayat Pencairan Dana</span>
                    <span class="text-xs font-normal text-ink-500">{{ $affiliate->withdrawals->count() }} kali</span>
                </h3>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-ink-100 text-ink-400 font-semibold uppercase tracking-wider text-[10px]">
                                <th class="py-2.5">Tanggal</th>
                                <th class="py-2.5">Jumlah</th>
                                <th class="py-2.5">Rekening Tujuan</th>
                                <th class="py-2.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-100">
                            @forelse($affiliate->withdrawals as $w)
                                <tr>
                                    <td class="py-3 text-ink-600 pr-2">{{ $w->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="py-3">
                                        <p class="font-bold text-ink-900">Rp {{ number_format($w->amount, 0, ',', '.') }}</p>
                                        <p class="text-[10px] text-ink-400">Bersih: Rp {{ number_format($w->net_amount, 0, ',', '.') }} (Adm Rp {{ number_format($w->admin_fee, 0, ',', '.') }})</p>
                                    </td>
                                    <td class="py-3 text-ink-700">
                                        <span class="font-semibold">{{ $w->bank_name }}</span><br>
                                        <span class="text-[11px] text-ink-500">{{ $w->bank_account_number }} a/n {{ $w->bank_account_name }}</span>
                                    </td>
                                    <td class="py-3 text-right">
                                        @if($w->status === 'approved')
                                            <span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Ditransfer</span>
                                        @elseif($w->status === 'pending')
                                            <span class="inline-flex rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700">Diproses</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-semibold text-red-700">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-ink-400 italic">
                                        Belum ada riwayat penarikan dana.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tarik Saldo -->
<div id="withdraw-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-ink-950/70 p-4" role="dialog" aria-modal="true">
    <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
        <div class="flex items-center justify-between pb-4 border-b border-ink-100">
            <h3 class="font-display text-lg font-bold text-ink-900">Tarik Saldo Komisi</h3>
            <button type="button" onclick="closeWithdrawModal()" class="text-ink-400 hover:text-ink-700 text-xl font-bold">&times;</button>
        </div>

        <form action="{{ route('affiliate.withdraw') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-ink-700 mb-1">Nominal yang Ingin Ditarik (Rp)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-xs font-bold text-ink-400">Rp</span>
                    <input id="input-amount" type="number" name="amount" min="{{ $minWithdrawal }}" max="{{ $affiliate->balance }}" value="{{ $affiliate->balance }}" required class="w-full text-sm font-bold pl-10 pr-3.5 py-2.5 rounded-xl border-ink-200 focus:border-brand-500 focus:ring-brand-500">
                </div>
                <div class="mt-1 flex justify-between text-[11px] text-ink-500">
                    <span>Minimal penarikan: Rp {{ number_format($minWithdrawal, 0, ',', '.') }}</span>
                    <span>Saldo siap cair: Rp {{ number_format($affiliate->balance, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Kalkulasi Biaya Admin -->
            <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-3.5 text-xs text-amber-900 space-y-1">
                <div class="flex justify-between">
                    <span>Biaya Admin Bank (BI-Fast):</span>
                    <span class="font-semibold">-Rp {{ number_format($adminFee, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between font-bold text-ink-900 pt-1 border-t border-amber-200/60">
                    <span>Estimasi Diterima Bersih:</span>
                    <span id="net-received" class="text-emerald-700">Rp {{ number_format(max(0, $affiliate->balance - $adminFee), 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-ink-700 mb-1">Nama Bank / e-Wallet</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $affiliate->bank_name) }}" required placeholder="Contoh: BCA" class="w-full text-xs rounded-xl border-ink-200 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-ink-700 mb-1">Nomor Rekening / No. HP</label>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $affiliate->bank_account_number) }}" required placeholder="1234567890" class="w-full text-xs rounded-xl border-ink-200 px-3 py-2">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-ink-700 mb-1">Atas Nama Pemilik Rekening</label>
                <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $affiliate->bank_account_name) }}" required placeholder="Sesuai buku tabungan" class="w-full text-xs rounded-xl border-ink-200 px-3 py-2">
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-ink-100">
                <button type="button" onclick="closeWithdrawModal()" class="rounded-xl border border-ink-200 px-4 py-2.5 text-xs font-semibold text-ink-700 hover:bg-ink-50 transition">
                    Batal
                </button>
                <button type="submit" class="btn-primary text-xs px-6 py-2.5">
                    Ajukan Pencairan Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts-bottom')
<script>
function copyRefUrl() {
    var copyText = document.getElementById("ref-url");
    copyText.select();
    navigator.clipboard.writeText(copyText.value);
    alert("Tautan referral berhasil disalin ke clipboard!");
}

function copyRefCode() {
    var copyText = document.getElementById("ref-code");
    copyText.select();
    navigator.clipboard.writeText(copyText.value);
    alert("Kode referral '" + copyText.value + "' berhasil disalin!");
}

function copyTemplate() {
    var url = document.getElementById("ref-url").value;
    var text = "Halo! Kalau kamu butuh jasa pembuatan website profesional, toko online, atau optimasi SEO & AI terpercaya, aku rekomendasikan Azolatekno: " + url;
    navigator.clipboard.writeText(text);
    alert("Draf pesan promosi berhasil disalin ke clipboard!");
}

var modal = document.getElementById('withdraw-modal');
var amountInput = document.getElementById('input-amount');
var netDisplay = document.getElementById('net-received');
var adminFee = {{ $adminFee }};

function openWithdrawModal() {
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    updateNet();
}

function closeWithdrawModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function updateNet() {
    var amt = Number(amountInput.value) || 0;
    var net = Math.max(0, amt - adminFee);
    netDisplay.textContent = 'Rp ' + net.toLocaleString('id-ID');
}

if (amountInput) {
    amountInput.addEventListener('input', updateNet);
}
</script>
@endpush
@endsection

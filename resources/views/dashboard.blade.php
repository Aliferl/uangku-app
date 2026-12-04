@extends('layouts.app')

@section('title', 'Ringkasan — uangku')

@section('content')
@php
    $rp = fn ($v) => 'Rp ' . number_format((int) $v, 0, ',', '.');
    $net = $monthlyIncome - $monthlyExpense;
    $walletTypeMeta = [
        'cash' => ['label' => 'Cash', 'dot' => '#16a34a'],
        'bank' => ['label' => 'Bank', 'dot' => '#2563eb'],
        'ewallet' => ['label' => 'E-Wallet', 'dot' => '#d97706'],
    ];
    $maxCategory = max(1, (int) ($categoryTotals->max() ?? 1));
@endphp

{{-- Header & Filter Laporan --}}
<header class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl font-medium tracking-tight" style="color: var(--ink-1);">Buku Kas — {{ $periodLabel }}</h1>
        <p class="mt-1 text-sm" style="color: var(--ink-3);">Ringkasan saldo, dompet, dan arus transaksi</p>
    </div>

    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-2 text-sm">
        <div>
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Periode</label>
            <select id="periodSelect" name="period" class="ctrl h-9 px-4 text-sm">
                <option value="month" @selected($period === 'month')>Bulan</option>
                <option value="quarter" @selected($period === 'quarter')>Kuartal</option>
                <option value="year" @selected($period === 'year')>Tahun</option>
                <option value="all" @selected($period === 'all')>Semua</option>
            </select>
        </div>

        <div id="filterMonth" class="animate-in {{ $period === 'month' ? '' : 'hidden' }}">
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Bulan</label>
            <input type="month" name="month" value="{{ $month }}" class="ctrl h-9 px-3 text-sm">
        </div>

        <div id="filterQuarter" class="animate-in {{ $period === 'quarter' ? '' : 'hidden' }}">
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Kuartal</label>
            <select name="quarter" class="ctrl h-9 px-3 text-sm">
                <option value="1" @selected($quarter === 1)>Q1 (Jan–Mar)</option>
                <option value="2" @selected($quarter === 2)>Q2 (Apr–Jun)</option>
                <option value="3" @selected($quarter === 3)>Q3 (Jul–Sep)</option>
                <option value="4" @selected($quarter === 4)>Q4 (Okt–Des)</option>
            </select>
        </div>

        <div id="filterYear" class="animate-in {{ in_array($period, ['quarter', 'year']) ? '' : 'hidden' }}">
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Tahun</label>
            <select name="year" class="ctrl h-9 px-3 text-sm">
                @foreach ($availableYears as $y)
                    <option value="{{ $y }}" @selected($year === $y)>{{ $y }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Dompet</label>
            <select name="wallet_id" class="ctrl h-9 px-3 text-sm">
                <option value="">Semua dompet</option>
                @foreach ($wallets as $wallet)
                    <option value="{{ $wallet->id }}" @selected($walletId === $wallet->id)>{{ $wallet->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Jenis</label>
            <select name="type" class="ctrl h-9 px-3 text-sm">
                <option value="">Semua jenis</option>
                <option value="income" @selected($typeFilter === 'income')>Pemasukan</option>
                <option value="expense" @selected($typeFilter === 'expense')>Pengeluaran</option>
                <option value="transfer" @selected($typeFilter === 'transfer')>Transfer</option>
            </select>
        </div>

        <button type="submit" class="btn-primary h-9 px-4 text-sm font-medium mt-3">
            Terapkan
        </button>
    </form>
</header>

{{-- Ringkasan Saldo & Arus Kas --}}
<section data-stagger class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
    <div class="surface card-hover flex min-h-28 min-w-0 flex-col justify-between rounded-xl p-5">
        <p class="text-xs leading-4" style="color: var(--ink-3);">Total saldo semua dompet</p>
        <p class="font-mono-num whitespace-nowrap text-xl font-medium leading-7 tabular-nums" style="color: var(--ink-1);">{{ $rp($totalBalance) }}</p>
    </div>
    <div class="surface card-hover flex min-h-28 min-w-0 flex-col justify-between rounded-xl p-5">
        <p class="text-xs leading-4" style="color: var(--ink-3);">Pemasukan · {{ $periodLabel }}</p>
        <p class="font-mono-num whitespace-nowrap text-xl font-medium leading-7 tabular-nums" style="color: var(--pos);">{{ $rp($monthlyIncome) }}</p>
    </div>
    <div class="surface card-hover flex min-h-28 min-w-0 flex-col justify-between rounded-xl p-5">
        <p class="text-xs leading-4" style="color: var(--ink-3);">Pengeluaran · {{ $periodLabel }}</p>
        <p class="font-mono-num whitespace-nowrap text-xl font-medium leading-7 tabular-nums" style="color: var(--neg);">{{ $rp($monthlyExpense) }}</p>
    </div>
    <div class="surface card-hover flex min-h-28 min-w-0 flex-col justify-between rounded-xl p-5">
        <p class="text-xs leading-4" style="color: var(--ink-3);">Selisih · {{ $periodLabel }}</p>
        <p class="font-mono-num whitespace-nowrap text-xl font-medium leading-7 tabular-nums" style="color: {{ $net >= 0 ? 'var(--pos)' : 'var(--neg)' }};">
            {{ $net < 0 ? '− ' : '' }}{{ $rp(abs($net)) }}
        </p>
    </div>
    <div class="surface card-hover flex min-h-28 min-w-0 flex-col justify-between rounded-xl p-5">
        <p class="text-xs leading-4" style="color: var(--ink-3);">Transfer · {{ $periodLabel }}</p>
        <p class="font-mono-num whitespace-nowrap text-xl font-medium leading-7 tabular-nums" style="color: var(--ink-2);">{{ $rp($periodTransfers) }}</p>
    </div>
</section>

{{-- Dompet Saya --}}
<section class="surface mt-6 rounded-xl p-5">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-base font-medium" style="color: var(--ink-1);">Dompet</h2>
        <details>
            <summary class="btn-ghost inline-flex h-8 cursor-pointer list-none items-center px-3 text-xs font-medium">
                + Tambah dompet
            </summary>
            <form method="POST" action="{{ route('wallets.store') }}" class="surface-raised mt-3 flex flex-wrap items-end gap-3 rounded-lg p-4 relative">
                @csrf
                <div>
                    <label class="mb-1 block text-xs" style="color: var(--ink-3);">Nama dompet</label>
                    <input type="text" name="name" placeholder="BCA, GoPay, Cash" required class="ctrl h-9 px-3 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs" style="color: var(--ink-3);">Jenis</label>
                    <select name="type" class="ctrl h-9 px-3 text-sm">
                        <option value="cash">Cash</option>
                        <option value="bank">Bank</option>
                        <option value="ewallet">E-Wallet</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs" style="color: var(--ink-3);">Saldo awal</label>
                    <div class="ctrl flex h-9 items-center px-3 text-sm">
                        <span class="mr-2 text-xs" style="color: var(--ink-3);">Rp</span>
                        <input type="text" inputmode="numeric" data-money-target="add_wallet_balance" value="0" required
                            class="money-display font-mono-num w-28 bg-transparent text-right focus:outline-none">
                        <input type="hidden" id="add_wallet_balance" name="initial_balance" value="0">
                    </div>
                </div>
                <button type="submit" class="btn-accent h-9 px-4 text-sm font-medium">
                    Simpan
                </button>
                <button type="button" onclick="window.uangkuMotion.closeDetails(this.closest('details'))" class="absolute top-2 right-2 text-slate-400 hover:text-slate-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </form>
        </details>
    </div>

    <div data-stagger class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($wallets as $wallet)
            @php $meta = $walletTypeMeta[$wallet->type] ?? ['label' => $wallet->type, 'dot' => '#7b7266']; @endphp
            <div class="surface-raised card-hover rounded-lg p-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-medium" style="color: var(--ink-1);">{{ $wallet->name }}</span>
                    <span class="inline-flex items-center gap-1.5 text-xs" style="color: var(--ink-3);">
                        <span class="h-1.5 w-1.5 rounded-full" style="background-color: {{ $meta['dot'] }};"></span>
                        {{ $meta['label'] }}
                    </span>
                </div>
                <p class="font-mono-num mt-2 text-lg font-medium" style="color: var(--ink-1);">{{ $rp($wallet->current_balance) }}</p>

                <div class="mt-3 flex items-center gap-3 border-t pt-2 text-xs" style="border-color: var(--hairline);">
                    <details class="w-full">
                        <summary class="inline-block cursor-pointer font-medium" style="color: var(--ink-2);">Edit</summary>
                        <form method="POST" action="{{ route('wallets.update', $wallet) }}" class="surface mt-2 space-y-2 rounded-md p-3">
                            @csrf
                            @method('PUT')
                            <input type="text" name="name" value="{{ $wallet->name }}" required
                                class="ctrl h-8 w-full px-2.5 text-xs" placeholder="Nama dompet">
                            <select name="type" class="ctrl h-8 w-full px-2.5 text-xs">
                                <option value="cash" @selected($wallet->type === 'cash')>Cash</option>
                                <option value="bank" @selected($wallet->type === 'bank')>Bank</option>
                                <option value="ewallet" @selected($wallet->type === 'ewallet')>E-Wallet</option>
                            </select>
                            <div>
                                <label class="mb-1 block text-xs" style="color: var(--ink-3);">Saldo awal</label>
                                <div class="ctrl flex h-8 items-center px-2.5 text-xs">
                                    <span class="mr-1.5" style="color: var(--ink-3);">Rp</span>
                                    <input type="text" inputmode="numeric" data-money-target="edit_wallet_{{ $wallet->id }}"
                                        value="{{ number_format((int) $wallet->initial_balance, 0, ',', '.') }}" required
                                        class="money-display font-mono-num w-full bg-transparent text-right focus:outline-none">
                                    <input type="hidden" id="edit_wallet_{{ $wallet->id }}" name="initial_balance" value="{{ (int) $wallet->initial_balance }}">
                                </div>
                            </div>
                            <button type="submit" class="btn-accent h-8 w-full text-xs font-medium">
                                Simpan
                            </button>
                        </form>
                    </details>
                    <form method="POST" action="{{ route('wallets.destroy', $wallet) }}" onsubmit="return confirm('Hapus dompet {{ $wallet->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-medium hover:underline" style="color: var(--neg);">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Grafik Utama (2/3) + Rincian Kategori (1/3) --}}
<section class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="surface rounded-xl p-5 lg:col-span-2">
        <div class="mb-4 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 class="text-base font-medium" style="color: var(--ink-1);">{{ $trendTitle }}</h2>
                <p class="mt-1 text-xs" style="color: var(--ink-3);">Bandingkan pemasukan, pengeluaran, dan selisih bersih tiap periode</p>
            </div>
            <div class="grid grid-cols-2 gap-4 text-right">
                <div>
                    <p class="text-xs" style="color: var(--ink-3);">Net periode</p>
                    <p class="font-mono-num mt-1 text-sm font-medium" style="color: {{ $net >= 0 ? 'var(--pos)' : 'var(--neg)' }};">
                        {{ $net >= 0 ? '+' : '-' }}{{ $rp(abs($net)) }}
                    </p>
                </div>
                <div>
                    <p class="text-xs" style="color: var(--ink-3);">Rata-rata keluar</p>
                    <p class="font-mono-num mt-1 text-sm font-medium" style="color: var(--ink-1);">
                        {{ $rp(count($trendExpense) ? array_sum($trendExpense) / count($trendExpense) : 0) }}
                    </p>
                </div>
            </div>
        </div>
        <div class="relative h-72">
            <canvas id="trendChart" aria-label="Grafik pemasukan dan pengeluaran berdasarkan periode"></canvas>
        </div>
        <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs" style="color: var(--ink-2);">
            <span class="inline-flex items-center gap-2"><span data-chart-swatch="income" class="h-2.5 w-2.5 rounded-sm"></span>Pemasukan</span>
            <span class="inline-flex items-center gap-2"><span data-chart-swatch="expense" class="h-2.5 w-2.5 rounded-sm"></span>Pengeluaran</span>
            <span class="inline-flex items-center gap-2"><span data-chart-swatch="net" class="h-0.5 w-4"></span>Selisih bersih</span>
        </div>
        <details class="mt-4">
            <summary class="cursor-pointer text-xs font-medium" style="color: var(--ink-2);">Lihat data sebagai tabel</summary>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead style="color: var(--ink-3);">
                        <tr>
                            <th class="py-2 pr-4 font-normal">Periode</th>
                            <th class="py-2 pr-4 text-right font-normal">Pemasukan</th>
                            <th class="py-2 pr-4 text-right font-normal">Pengeluaran</th>
                            <th class="py-2 text-right font-normal">Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($trendLabels as $index => $label)
                            <tr class="border-t" style="border-color: var(--hairline);">
                                <td class="py-2 pr-4" style="color: var(--ink-1);">{{ $label }}</td>
                                <td class="font-mono-num py-2 pr-4 text-right" style="color: var(--ink-2);">{{ $rp($trendIncome[$index]) }}</td>
                                <td class="font-mono-num py-2 pr-4 text-right" style="color: var(--ink-2);">{{ $rp($trendExpense[$index]) }}</td>
                                <td class="font-mono-num py-2 text-right font-medium" style="color: {{ $trendNet[$index] >= 0 ? 'var(--pos)' : 'var(--neg)' }};">{{ $trendNet[$index] >= 0 ? '+' : '-' }}{{ $rp(abs($trendNet[$index])) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    </div>

    <div class="surface rounded-xl p-5">
        <div class="mb-4 flex items-center justify-between gap-2">
            <h2 class="text-base font-medium" style="color: var(--ink-1);">Pengeluaran per kategori</h2>
            <span class="text-xs" style="color: var(--ink-3);">{{ $periodLabel }}</span>
        </div>

        @if ($categoryTotals->isEmpty())
            <div class="flex h-72 items-center justify-center text-sm" style="color: var(--ink-3);">
                Belum ada pengeluaran pada periode ini
            </div>
        @else
            <p class="font-mono-num mb-4 text-xl font-medium" style="color: var(--ink-1);">{{ $rp(array_sum($categoryTotals->all())) }}</p>
            <div class="space-y-3">
                @foreach ($categoryLabels as $idx => $catName)
                    @php
                        $catTotal = (int) $categoryTotals[$idx];
                        $pct = round(($catTotal / max(1, array_sum($categoryTotals->all()))) * 100);
                    @endphp
                    <div>
                        <div class="flex items-baseline justify-between gap-2 text-sm">
                            <span class="inline-flex min-w-0 items-center gap-2" style="color: var(--ink-1);">
                                <span class="h-2 w-2 shrink-0 rounded-sm" style="background-color: var(--accent);"></span>
                                <span class="truncate">{{ $catName }}</span>
                            </span>
                            <span class="font-mono-num shrink-0 text-xs" style="color: var(--ink-2);">{{ $rp($catTotal) }} <span style="color: var(--ink-3);">· {{ $pct }}%</span></span>
                        </div>
                        <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full" style="background-color: var(--raised);" role="img" aria-label="{{ $catName }} {{ $pct }} persen dari total pengeluaran">
                            <div class="bar-fill h-full rounded-full" style="width: {{ $pct }}%; background-color: var(--accent);"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if ($categoryTotals->isNotEmpty())
            <details class="mt-4">
                <summary class="cursor-pointer text-xs font-medium" style="color: var(--ink-2);">Lihat rincian kategori sebagai tabel</summary>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead style="color: var(--ink-3);"><tr><th class="py-2 font-normal">Kategori</th><th class="py-2 text-right font-normal">Jumlah</th></tr></thead>
                        <tbody>
                            @foreach ($categoryLabels as $idx => $catName)
                                <tr class="border-t" style="border-color: var(--hairline);">
                                    <td class="py-2" style="color: var(--ink-1);">{{ $catName }}</td>
                                    <td class="font-mono-num py-2 text-right" style="color: var(--ink-2);">{{ $rp($categoryTotals[$idx]) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
        @endif
    </div>
</section>

{{-- Form Catat Transaksi + Tambah Kategori --}}
<section class="surface mt-6 rounded-xl p-5">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-base font-medium" style="color: var(--ink-1);">Catat transaksi</h2>
        <details>
            <summary class="btn-ghost inline-flex h-8 cursor-pointer list-none items-center px-3 text-xs font-medium">
                + Tambah kategori
            </summary>
            <form method="POST" action="{{ route('categories.store') }}" class="surface-raised mt-3 flex flex-wrap items-end gap-3 rounded-lg p-4 relative">
                @csrf
                <div>
                    <label class="mb-1 block text-xs" style="color: var(--ink-3);">Nama kategori</label>
                    <input type="text" name="name" placeholder="Investasi, Kos" required class="ctrl h-9 px-3 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs" style="color: var(--ink-3);">Jenis</label>
                    <select name="type" class="ctrl h-9 px-3 text-sm">
                        <option value="expense">Pengeluaran</option>
                        <option value="income">Pemasukan</option>
                    </select>
                </div>
                <button type="submit" class="btn-accent h-9 px-4 text-sm font-medium">
                    Simpan
                </button>
                <button type="button" onclick="window.uangkuMotion.closeDetails(this.closest('details'))" class="absolute top-2 right-2 text-slate-400 hover:text-slate-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </form>
        </details>
    </div>

    <form method="POST" action="{{ route('transactions.store') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
        @csrf
        <div>
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Tanggal</label>
            <input type="date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" required
                class="ctrl h-10 w-full px-3 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Jenis</label>
            <select id="txType" name="type" class="ctrl h-10 w-full px-3 text-sm">
                <option value="expense" @selected(old('type', 'expense') === 'expense')>Pengeluaran</option>
                <option value="income" @selected(old('type') === 'income')>Pemasukan</option>
                <option value="transfer" @selected(old('type') === 'transfer')>Transfer</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Dompet</label>
            <select name="wallet_id" required class="ctrl h-10 w-full px-3 text-sm">
                @foreach ($wallets as $wallet)
                    <option value="{{ $wallet->id }}" @selected(old('wallet_id') == $wallet->id)>{{ $wallet->name }}</option>
                @endforeach
            </select>
        </div>
        <div id="txCategoryField" class="animate-in">
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Kategori</label>
            <select id="txCategory" name="category_id" class="ctrl h-10 w-full px-3 text-sm">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" data-type="{{ $category->type }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div id="txDestinationField" class="animate-in hidden">
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Dompet tujuan</label>
            <select id="txDestination" name="to_wallet_id" class="ctrl h-10 w-full px-3 text-sm">
                <option value="">Pilih dompet</option>
                @foreach ($wallets as $wallet)
                    <option value="{{ $wallet->id }}" @selected(old('to_wallet_id') == $wallet->id)>{{ $wallet->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label class="mb-1 block text-xs" style="color: var(--ink-3);">Nominal</label>
            <div class="ctrl flex h-10 items-center px-3 text-sm">
                <span class="mr-2 text-xs" style="color: var(--ink-3);">Rp</span>
                <input type="text" inputmode="numeric" data-money-target="tx_amount"
                    value="{{ old('amount') ? number_format((int) old('amount'), 0, ',', '.') : '' }}"
                    placeholder="50.000" required
                    class="money-display font-mono-num w-full bg-transparent text-right font-medium focus:outline-none">
                <input type="hidden" id="tx_amount" name="amount" value="{{ old('amount') }}">
            </div>
        </div>
        <div class="sm:col-span-2 lg:col-span-5">
            <input type="text" name="description" value="{{ old('description') }}" placeholder="Catatan"
                class="ctrl h-10 w-full px-3 text-sm">
        </div>
        <div class="flex items-end sm:col-span-2 lg:col-span-1">
            <button type="submit" class="btn-accent h-10 w-full text-sm font-medium">
                Simpan
            </button>
        </div>
    </form>
</section>

{{-- Riwayat Transaksi --}}
<section class="surface mt-6 rounded-xl p-5">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-base font-medium" style="color: var(--ink-1);">Riwayat transaksi · {{ $periodLabel }}</h2>
        <span class="font-mono-num text-xs" style="color: var(--ink-3);">{{ $transactions->count() }} transaksi</span>
    </div>

    <div class="mt-4 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b text-xs" style="border-color: var(--hairline); color: var(--ink-3);">
                <tr>
                    <th class="py-2.5 pr-4 font-normal">Tanggal</th>
                    <th class="py-2.5 pr-4 font-normal">Dompet</th>
                    <th class="py-2.5 pr-4 font-normal">Kategori</th>
                    <th class="py-2.5 pr-4 font-normal">Catatan</th>
                    <th class="py-2.5 pr-4 text-right font-normal">Nominal</th>
                    <th class="py-2.5 text-right font-normal">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y" style="border-color: var(--hairline);">
                @forelse ($transactions as $tx)
                    <tr class="transition-colors" style="border-color: var(--hairline);">
                        <td class="font-mono-num whitespace-nowrap py-3 pr-4 text-xs" style="color: var(--ink-3);">{{ $tx->transaction_date->format('d M Y') }}</td>
                        <td class="whitespace-nowrap py-3 pr-4 font-medium" style="color: var(--ink-1);">
                            {{ $tx->wallet->name }}{{ $tx->type === 'transfer' ? ' → ' . $tx->destinationWallet->name : '' }}
                        </td>
                        <td class="whitespace-nowrap py-3 pr-4" style="color: var(--ink-2);">{{ $tx->category?->name ?? 'Transfer' }}</td>
                        <td class="py-3 pr-4" style="color: var(--ink-3);">{{ $tx->description ?: '—' }}</td>
                        <td class="font-mono-num whitespace-nowrap py-3 pr-4 text-right font-medium" style="color: {{ $tx->type === 'income' ? 'var(--pos)' : ($tx->type === 'expense' ? 'var(--neg)' : 'var(--ink-2)') }};">
                            {{ $tx->type === 'income' ? '+' : ($tx->type === 'expense' ? '−' : '↔') }}{{ $rp($tx->amount) }}
                        </td>
                        <td class="whitespace-nowrap py-3 text-right">
                            <div class="inline-flex items-center justify-end gap-1">
                                <button
                                    type="button"
                                    class="btn-ghost h-8 px-2.5 text-xs font-medium"
                                    data-edit-tx
                                    data-action="{{ route('transactions.update', $tx) }}"
                                    data-date="{{ $tx->transaction_date->format('Y-m-d') }}"
                                    data-type="{{ $tx->type }}"
                                    data-wallet="{{ $tx->wallet_id }}"
                                    data-category="{{ $tx->category_id ?? '' }}"
                                    data-destination="{{ $tx->to_wallet_id ?? '' }}"
                                    data-amount="{{ $tx->amount }}"
                                    data-description="{{ $tx->description ?? '' }}"
                                >Edit</button>
                                <form method="POST" action="{{ route('transactions.destroy', $tx) }}" onsubmit="return confirm('Hapus transaksi ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex h-8 items-center rounded-lg px-2.5 text-xs font-medium hover:underline" style="color: var(--neg);">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-sm" style="color: var(--ink-3);">Belum ada transaksi pada periode ini</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- Modal Edit Transaksi --}}
<dialog id="editTxDialog" aria-labelledby="editTxTitle" class="surface m-auto w-[min(30rem,calc(100vw-2rem))] rounded-xl p-0 shadow-xl">
    <form method="POST" id="editTxForm" class="p-6">
        @csrf
        @method('PUT')
        <div class="flex items-center justify-between gap-4">
            <h3 id="editTxTitle" class="text-base font-medium" style="color: var(--ink-1);">Edit transaksi</h3>
            <button type="button" data-close-dialog aria-label="Tutup" class="btn-ghost inline-flex h-8 w-8 items-center justify-center">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="editTxDate" class="mb-1 block text-xs" style="color: var(--ink-3);">Tanggal</label>
                <input id="editTxDate" type="date" name="transaction_date" required class="ctrl h-10 w-full px-3 text-sm">
            </div>
            <div>
                <label for="editTxType" class="mb-1 block text-xs" style="color: var(--ink-3);">Jenis</label>
                <select id="editTxType" name="type" class="ctrl h-10 w-full px-3 text-sm">
                    <option value="expense">Pengeluaran</option>
                    <option value="income">Pemasukan</option>
                    <option value="transfer">Transfer</option>
                </select>
            </div>
            <div>
                <label for="editTxWallet" class="mb-1 block text-xs" style="color: var(--ink-3);">Dompet asal</label>
                <select id="editTxWallet" name="wallet_id" required class="ctrl h-10 w-full px-3 text-sm">
                    @foreach ($wallets as $wallet)
                        <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                    @endforeach
                </select>
            </div>
            <div id="editTxCategoryField" class="animate-in">
                <label for="editTxCategory" class="mb-1 block text-xs" style="color: var(--ink-3);">Kategori</label>
                <select id="editTxCategory" name="category_id" class="ctrl h-10 w-full px-3 text-sm">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" data-type="{{ $category->type }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div id="editTxDestinationField" class="animate-in hidden">
                <label for="editTxDestination" class="mb-1 block text-xs" style="color: var(--ink-3);">Dompet tujuan</label>
                <select id="editTxDestination" name="to_wallet_id" class="ctrl h-10 w-full px-3 text-sm">
                    <option value="">Pilih dompet</option>
                    @foreach ($wallets as $wallet)
                        <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label for="editTxAmountDisplay" class="mb-1 block text-xs" style="color: var(--ink-3);">Nominal</label>
                <div class="ctrl flex h-10 items-center px-3 text-sm">
                    <span class="mr-2 text-xs" style="color: var(--ink-3);">Rp</span>
                    <input id="editTxAmountDisplay" type="text" inputmode="numeric" data-money-target="editTxAmount" required class="money-display font-mono-num w-full bg-transparent text-right font-medium focus:outline-none">
                    <input type="hidden" id="editTxAmount" name="amount">
                </div>
            </div>
            <div class="sm:col-span-2">
                <label for="editTxDescription" class="mb-1 block text-xs" style="color: var(--ink-3);">Catatan</label>
                <input id="editTxDescription" type="text" name="description" placeholder="Tambahkan catatan" class="ctrl h-10 w-full px-3 text-sm">
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3 border-t pt-4" style="border-color: var(--hairline);">
            <button type="button" data-close-dialog class="btn-ghost h-10 px-4 text-sm font-medium">Batal</button>
            <button type="submit" class="btn-accent h-10 px-5 text-sm font-medium">Simpan perubahan</button>
        </div>
    </form>
</dialog>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const fmtId = new Intl.NumberFormat('id-ID');

    document.querySelectorAll('.money-display').forEach((input) => {
        const target = document.getElementById(input.dataset.moneyTarget);
        const sync = () => {
            const digits = input.value.replace(/\D/g, '');
            target.value = digits;
            input.value = digits ? fmtId.format(Number(digits)) : '';
        };
        input.addEventListener('input', sync);
        sync();
    });

    const periodSelect = document.getElementById('periodSelect');
    const filterMonth = document.getElementById('filterMonth');
    const filterQuarter = document.getElementById('filterQuarter');
    const filterYear = document.getElementById('filterYear');
    function syncPeriodInputs() {
        const p = periodSelect.value;
        filterMonth.classList.toggle('hidden', p !== 'month');
        filterQuarter.classList.toggle('hidden', p !== 'quarter');
        filterYear.classList.toggle('hidden', p !== 'quarter' && p !== 'year');
    }
    periodSelect.addEventListener('change', syncPeriodInputs);
    syncPeriodInputs();

    const txType = document.getElementById('txType');
    const txCategory = document.getElementById('txCategory');
    const txCategoryField = document.getElementById('txCategoryField');
    const txDestinationField = document.getElementById('txDestinationField');
    const txDestination = document.getElementById('txDestination');
    function syncTransactionFields(type, category, categoryField, destinationField, destination, wallet = null) {
        const isTransfer = type.value === 'transfer';
        categoryField.classList.toggle('hidden', isTransfer);
        destinationField.classList.toggle('hidden', !isTransfer);
        category.required = !isTransfer;
        destination.required = isTransfer;
        if (wallet) {
            for (const opt of destination.options) {
                opt.disabled = opt.value !== '' && opt.value === wallet.value;
                opt.hidden = opt.disabled;
            }
            if (destination.selectedOptions[0]?.disabled) destination.value = '';
        }

        let firstVisible = null;
        for (const opt of category.options) {
            const match = opt.dataset.type === type.value;
            opt.hidden = isTransfer || !match;
            opt.disabled = isTransfer || !match;
            if (match && !firstVisible) firstVisible = opt;
        }
        if (!isTransfer && category.selectedOptions[0]?.disabled && firstVisible) {
            category.value = firstVisible.value;
        }
    }
    const txWallet = document.querySelector('select[name="wallet_id"]');
    txType.addEventListener('change', () => syncTransactionFields(txType, txCategory, txCategoryField, txDestinationField, txDestination, txWallet));
    txWallet.addEventListener('change', () => syncTransactionFields(txType, txCategory, txCategoryField, txDestinationField, txDestination, txWallet));
    syncTransactionFields(txType, txCategory, txCategoryField, txDestinationField, txDestination, txWallet);

    const editTxDialog = document.getElementById('editTxDialog');
    const editTxForm = document.getElementById('editTxForm');
    const editTxDate = document.getElementById('editTxDate');
    const editTxType = document.getElementById('editTxType');
    const editTxWallet = document.getElementById('editTxWallet');
    const editTxCategory = document.getElementById('editTxCategory');
    const editTxCategoryField = document.getElementById('editTxCategoryField');
    const editTxDestinationField = document.getElementById('editTxDestinationField');
    const editTxDestination = document.getElementById('editTxDestination');
    const editTxAmountDisplay = document.getElementById('editTxAmountDisplay');
    const editTxDescription = document.getElementById('editTxDescription');

    editTxType.addEventListener('change', () => syncTransactionFields(editTxType, editTxCategory, editTxCategoryField, editTxDestinationField, editTxDestination, editTxWallet));
    editTxWallet.addEventListener('change', () => syncTransactionFields(editTxType, editTxCategory, editTxCategoryField, editTxDestinationField, editTxDestination, editTxWallet));

    document.querySelectorAll('[data-edit-tx]').forEach((btn) => {
        btn.addEventListener('click', () => {
            editTxForm.action = btn.dataset.action;
            editTxDate.value = btn.dataset.date;
            editTxType.value = btn.dataset.type;
            editTxWallet.value = btn.dataset.wallet;
            editTxCategory.value = btn.dataset.category;
            editTxDestination.value = btn.dataset.destination;
            editTxAmountDisplay.value = btn.dataset.amount;
            editTxAmountDisplay.dispatchEvent(new Event('input'));
            editTxDescription.value = btn.dataset.description;
            syncTransactionFields(editTxType, editTxCategory, editTxCategoryField, editTxDestinationField, editTxDestination, editTxWallet);
            window.uangkuMotion.openDialog(editTxDialog);
        });
    });

    editTxDialog.querySelectorAll('[data-close-dialog]').forEach((btn) => btn.addEventListener('click', () => window.uangkuMotion.closeDialog(editTxDialog)));
    editTxDialog.addEventListener('click', (e) => {
        if (e.target === editTxDialog) window.uangkuMotion.closeDialog(editTxDialog);
    });
    editTxDialog.addEventListener('cancel', (e) => {
        e.preventDefault();
        window.uangkuMotion.closeDialog(editTxDialog);
    });

    const formatRp = (val) => 'Rp ' + fmtId.format(val);
    const compactRp = (value) => {
        const n = Number(value);
        if (Math.abs(n) >= 1000000000) return `Rp ${(n / 1000000000).toLocaleString('id-ID', { maximumFractionDigits: 1 })} M`;
        if (Math.abs(n) >= 1000000) return `Rp ${(n / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 })} jt`;
        if (Math.abs(n) >= 1000) return `Rp ${(n / 1000).toLocaleString('id-ID', { maximumFractionDigits: 0 })} rb`;
        return formatRp(n);
    };
    const readChartPalette = () => {
        const cs = getComputedStyle(document.documentElement);
        return {
            ink1: cs.getPropertyValue('--ink-1').trim(),
            ink2: cs.getPropertyValue('--ink-2').trim(),
            ink3: cs.getPropertyValue('--ink-3').trim(),
            grid: cs.getPropertyValue('--hairline').trim(),
            surface: cs.getPropertyValue('--surface').trim(),
            raised: cs.getPropertyValue('--raised').trim(),
            pos: cs.getPropertyValue('--pos').trim(),
            neg: cs.getPropertyValue('--neg').trim(),
        };
    };

    const pal = readChartPalette();
    const incomeValues = @json($trendIncome);
    const expenseValues = @json($trendExpense);
    const netValues = @json($trendNet);
    const trendChart = new Chart(document.getElementById('trendChart'), {
        type: 'bar',
        data: {
            labels: @json($trendLabels),
            datasets: [
                {
                    type: 'bar',
                    label: 'Pemasukan',
                    data: incomeValues,
                    backgroundColor: pal.pos,
                    borderRadius: { topLeft: 4, topRight: 4, bottomLeft: 0, bottomRight: 0 },
                    borderSkipped: false,
                    borderColor: pal.surface,
                    borderWidth: 2,
                    barPercentage: 0.72,
                    categoryPercentage: 0.62,
                    order: 2
                },
                {
                    type: 'bar',
                    label: 'Pengeluaran',
                    data: expenseValues,
                    backgroundColor: pal.neg,
                    borderRadius: { topLeft: 4, topRight: 4, bottomLeft: 0, bottomRight: 0 },
                    borderSkipped: false,
                    borderColor: pal.surface,
                    borderWidth: 2,
                    barPercentage: 0.72,
                    categoryPercentage: 0.62,
                    order: 2
                },
                {
                    type: 'line',
                    label: 'Selisih bersih',
                    data: netValues,
                    borderColor: pal.ink1,
                    backgroundColor: pal.ink1,
                    borderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    pointBackgroundColor: pal.ink1,
                    pointBorderColor: pal.surface,
                    pointBorderWidth: 2,
                    tension: 0.28,
                    fill: false,
                    order: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: pal.surface,
                    titleColor: pal.ink1,
                    bodyColor: pal.ink2,
                    borderColor: pal.grid,
                    borderWidth: 1,
                    padding: 12,
                    displayColors: true,
                    callbacks: {
                        label: (ctx) => `${ctx.dataset.label}: ${formatRp(ctx.parsed.y)}`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: pal.ink3, maxRotation: 0, autoSkip: true }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: pal.grid },
                    border: { display: false },
                    ticks: {
                        color: pal.ink3,
                        maxTicksLimit: 6,
                        callback: (val) => compactRp(val)
                    }
                }
            }
        }
    });

    window.addEventListener('uangku-theme-change', () => {
        const next = readChartPalette();
        trendChart.data.datasets[0].backgroundColor = next.pos;
        trendChart.data.datasets[1].backgroundColor = next.neg;
        trendChart.data.datasets[2].borderColor = next.ink1;
        trendChart.data.datasets[2].backgroundColor = next.ink1;
        trendChart.data.datasets[2].pointBackgroundColor = next.ink1;
        trendChart.data.datasets[2].pointBorderColor = next.surface;
        trendChart.options.scales.x.ticks.color = next.ink3;
        trendChart.options.scales.y.ticks.color = next.ink3;
        trendChart.options.scales.y.grid.color = next.grid;
        trendChart.options.plugins.tooltip.backgroundColor = next.surface;
        trendChart.options.plugins.tooltip.titleColor = next.ink1;
        trendChart.options.plugins.tooltip.bodyColor = next.ink2;
        trendChart.options.plugins.tooltip.borderColor = next.grid;
        trendChart.update('none');
    });

    // Tableau colors identify series independently of legend/chart rendering.
    document.querySelectorAll('[data-chart-swatch="income"]').forEach(el => el.style.backgroundColor = pal.pos);
    document.querySelectorAll('[data-chart-swatch="expense"]').forEach(el => el.style.backgroundColor = pal.neg);
    document.querySelectorAll('[data-chart-swatch="net"]').forEach(el => el.style.backgroundColor = pal.ink3);
</script>
@endsection

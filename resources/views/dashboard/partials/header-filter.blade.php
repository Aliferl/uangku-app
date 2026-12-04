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

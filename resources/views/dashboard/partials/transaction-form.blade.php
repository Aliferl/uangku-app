{{-- Form Catat Transaksi + Tambah Kategori --}}
<section data-scroll-reveal class="surface mt-6 rounded-xl p-5">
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

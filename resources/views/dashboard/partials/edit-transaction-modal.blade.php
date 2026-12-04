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

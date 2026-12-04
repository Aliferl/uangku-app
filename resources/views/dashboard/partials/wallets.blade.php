{{-- Dompet Saya --}}
<section data-scroll-reveal class="surface mt-6 rounded-xl p-5">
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

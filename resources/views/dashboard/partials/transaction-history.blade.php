{{-- Riwayat Transaksi --}}
<section data-scroll-reveal class="surface mt-6 rounded-xl p-5">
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

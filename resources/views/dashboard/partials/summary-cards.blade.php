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

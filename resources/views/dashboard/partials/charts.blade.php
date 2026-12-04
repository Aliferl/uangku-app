{{-- Grafik Utama (2/3) + Rincian Kategori (1/3) --}}
<section data-scroll-reveal class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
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

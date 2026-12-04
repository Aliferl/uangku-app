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

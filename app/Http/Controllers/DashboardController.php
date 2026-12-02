<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $userId = Auth::id();

        $period = in_array($request->input('period'), ['month', 'quarter', 'year', 'all'], true)
            ? $request->input('period')
            : 'month';

        $monthInput = $request->input('month', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $monthInput)) {
            $monthInput = now()->format('Y-m');
        }

        $yearInput = $request->integer('year', now()->year);
        if ($yearInput < 2000 || $yearInput > 2100) {
            $yearInput = now()->year;
        }

        $quarterInput = $request->integer('quarter', now()->quarter);
        if ($quarterInput < 1 || $quarterInput > 4) {
            $quarterInput = now()->quarter;
        }

        $walletId = $request->filled('wallet_id') ? $request->integer('wallet_id') : null;
        $typeFilter = in_array($request->input('type'), ['income', 'expense', 'transfer'], true) ? $request->input('type') : null;

        if ($period === 'month') {
            $anchor = Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
            $startDate = $anchor->copy()->startOfMonth()->toDateString();
            $endDate = $anchor->copy()->endOfMonth()->toDateString();
            $periodLabel = $anchor->translatedFormat('M Y');
        } elseif ($period === 'quarter') {
            $startMonth = ($quarterInput - 1) * 3 + 1;
            $anchor = Carbon::create($yearInput, $startMonth, 1)->startOfMonth();
            $startDate = $anchor->copy()->toDateString();
            $endDate = $anchor->copy()->addMonths(2)->endOfMonth()->toDateString();
            $periodLabel = "Q{$quarterInput} {$yearInput}";
        } elseif ($period === 'year') {
            $anchor = Carbon::create($yearInput, 1, 1)->startOfYear();
            $startDate = $anchor->copy()->toDateString();
            $endDate = $anchor->copy()->endOfYear()->toDateString();
            $periodLabel = "Tahun {$yearInput}";
        } else {
            $anchor = now()->startOfMonth();
            $startDate = null;
            $endDate = null;
            $periodLabel = 'Semua Waktu';
        }

        $wallets = Wallet::where('user_id', $userId)
            ->withSum(['transactions as income_sum' => fn ($q) => $q->where('type', 'income')], 'amount')
            ->withSum(['transactions as expense_sum' => fn ($q) => $q->where('type', 'expense')], 'amount')
            ->withSum(['incomingTransfers as incoming_transfer_sum'], 'amount')
            ->withSum(['transactions as outgoing_transfer_sum' => fn ($q) => $q->where('type', 'transfer')], 'amount')
            ->orderBy('id')
            ->get();

        $totalBalance = $wallets->sum(fn ($w) => $w->current_balance);

        $categories = Category::where('user_id', $userId)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $baseQuery = Transaction::where('transactions.user_id', $userId)
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('transactions.transaction_date', [$startDate, $endDate]))
            ->when($walletId, fn ($q) => $q->where('transactions.wallet_id', $walletId));

        $periodIncome = (int) (clone $baseQuery)->where('transactions.type', 'income')->sum('transactions.amount');
        $periodExpense = (int) (clone $baseQuery)->where('transactions.type', 'expense')->sum('transactions.amount');
        $periodTransfers = (int) (clone $baseQuery)->where('transactions.type', 'transfer')->sum('transactions.amount');

        $transactions = (clone $baseQuery)
            ->with(['wallet', 'destinationWallet', 'category'])
            ->when($typeFilter, fn ($q) => $q->where('transactions.type', $typeFilter))
            ->orderByDesc('transactions.transaction_date')
            ->orderByDesc('transactions.id')
            ->get();

        // Chart 1: Trend sesuai periode
        $trendLabels = [];
        $trendIncome = [];
        $trendExpense = [];
        $trendNet = [];

        if ($period === 'quarter') {
            // 4 kuartal terakhir sampai kuartal terpilih
            $qEnd = Carbon::create($yearInput, $quarterInput * 3, 1)->endOfMonth();
            $qStart = $qEnd->copy()->subMonths(11)->startOfMonth();
            $rows = Transaction::where('user_id', $userId)
                ->selectRaw("EXTRACT(YEAR FROM transaction_date)::int as yr, EXTRACT(QUARTER FROM transaction_date)::int as qt, type, SUM(amount) as total")
                ->whereBetween('transaction_date', [$qStart->toDateString(), $qEnd->toDateString()])
                ->when($walletId, fn ($q) => $q->where('wallet_id', $walletId))
                ->groupBy('yr', 'qt', 'type')
                ->get();

            for ($i = 3; $i >= 0; $i--) {
                $targetQuarter = $quarterInput - $i;
                $targetYear = $yearInput;
                if ($targetQuarter <= 0) {
                    $targetQuarter += 4;
                    $targetYear--;
                }
                $trendLabels[] = "Q{$targetQuarter} {$targetYear}";
                $income = (int) ($rows->first(fn ($r) => (int) $r->yr === $targetYear && (int) $r->qt === $targetQuarter && $r->type === 'income')->total ?? 0);
                $expense = (int) ($rows->first(fn ($r) => (int) $r->yr === $targetYear && (int) $r->qt === $targetQuarter && $r->type === 'expense')->total ?? 0);
                $trendIncome[] = $income;
                $trendExpense[] = $expense;
                $trendNet[] = $income - $expense;
            }
            $trendTitle = 'Pemasukan vs Pengeluaran (4 Kuartal)';
        } elseif ($period === 'year') {
            $yStart = Carbon::create($yearInput, 1, 1)->toDateString();
            $yEnd = Carbon::create($yearInput, 12, 31)->toDateString();
            $rows = Transaction::where('user_id', $userId)
                ->selectRaw("TO_CHAR(transaction_date, 'YYYY-MM') as ym, type, SUM(amount) as total")
                ->whereBetween('transaction_date', [$yStart, $yEnd])
                ->when($walletId, fn ($q) => $q->where('wallet_id', $walletId))
                ->groupBy('ym', 'type')
                ->get();

            for ($m = 1; $m <= 12; $m++) {
                $d = Carbon::create($yearInput, $m, 1);
                $ym = $d->format('Y-m');
                $trendLabels[] = $d->translatedFormat('M');
                $income = (int) ($rows->first(fn ($r) => $r->ym === $ym && $r->type === 'income')->total ?? 0);
                $expense = (int) ($rows->first(fn ($r) => $r->ym === $ym && $r->type === 'expense')->total ?? 0);
                $trendIncome[] = $income;
                $trendExpense[] = $expense;
                $trendNet[] = $income - $expense;
            }
            $trendTitle = "Pemasukan vs Pengeluaran ({$yearInput})";
        } else {
            $refEnd = $period === 'month' ? $anchor->copy()->endOfMonth() : now()->endOfMonth();
            $refStart = $refEnd->copy()->subMonths(5)->startOfMonth();
            $rows = Transaction::where('user_id', $userId)
                ->selectRaw("TO_CHAR(transaction_date, 'YYYY-MM') as ym, type, SUM(amount) as total")
                ->whereBetween('transaction_date', [$refStart->toDateString(), $refEnd->toDateString()])
                ->when($walletId, fn ($q) => $q->where('wallet_id', $walletId))
                ->groupBy('ym', 'type')
                ->get();

            for ($i = 5; $i >= 0; $i--) {
                $d = $refEnd->copy()->startOfMonth()->subMonths($i);
                $ym = $d->format('Y-m');
                $trendLabels[] = $d->translatedFormat('M Y');
                $income = (int) ($rows->first(fn ($r) => $r->ym === $ym && $r->type === 'income')->total ?? 0);
                $expense = (int) ($rows->first(fn ($r) => $r->ym === $ym && $r->type === 'expense')->total ?? 0);
                $trendIncome[] = $income;
                $trendExpense[] = $expense;
                $trendNet[] = $income - $expense;
            }
            $trendTitle = 'Pemasukan vs Pengeluaran (6 Bulan)';
        }

        // Chart 2: Pengeluaran per kategori pada periode terpilih
        $expenseByCategory = (clone $baseQuery)
            ->where('transactions.type', 'expense')
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(transactions.amount) as total'))
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->get();

        $availableYears = range(now()->year + 1, max(2020, now()->year - 5));

        return view('dashboard', [
            'period' => $period,
            'periodLabel' => $periodLabel,
            'month' => $monthInput,
            'year' => $yearInput,
            'quarter' => $quarterInput,
            'availableYears' => $availableYears,
            'walletId' => $walletId,
            'typeFilter' => $typeFilter,
            'wallets' => $wallets,
            'categories' => $categories,
            'totalBalance' => $totalBalance,
            'monthlyIncome' => $periodIncome,
            'monthlyExpense' => $periodExpense,
            'periodTransfers' => $periodTransfers,
            'transactions' => $transactions,
            'trendTitle' => $trendTitle,
            'trendLabels' => $trendLabels,
            'trendIncome' => $trendIncome,
            'trendExpense' => $trendExpense,
            'trendNet' => $trendNet,
            'categoryLabels' => $expenseByCategory->pluck('name')->values(),
            'categoryTotals' => $expenseByCategory->pluck('total')->map(fn ($v) => (int) $v)->values(),
        ]);
    }
}

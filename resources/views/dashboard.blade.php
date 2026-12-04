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

@include('dashboard.partials.header-filter')
@include('dashboard.partials.summary-cards')
@include('dashboard.partials.wallets')
@include('dashboard.partials.charts')
@include('dashboard.partials.transaction-form')
@include('dashboard.partials.transaction-history')
@include('dashboard.partials.edit-transaction-modal')
@include('dashboard.partials.scripts')
@endsection

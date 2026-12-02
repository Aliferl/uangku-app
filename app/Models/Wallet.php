<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    protected $fillable = ['user_id', 'name', 'type', 'initial_balance'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function incomingTransfers(): HasMany
    {
        return $this->hasMany(Transaction::class, 'to_wallet_id');
    }

    public function getCurrentBalanceAttribute(): int
    {
        $income = $this->income_sum ?? $this->transactions()->where('type', 'income')->sum('amount');
        $expense = $this->expense_sum ?? $this->transactions()->where('type', 'expense')->sum('amount');
        $incomingTransfers = $this->incoming_transfer_sum ?? $this->incomingTransfers()->sum('amount');
        $outgoingTransfers = $this->outgoing_transfer_sum ?? $this->transactions()->where('type', 'transfer')->sum('amount');

        return (int) $this->initial_balance + (int) $income - (int) $expense + (int) $incomingTransfers - (int) $outgoingTransfers;
    }
}

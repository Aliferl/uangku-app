<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
    }

    public function test_transfer_changes_wallet_balances_without_changing_income_or_expense_totals(): void
    {
        $user = User::factory()->create();
        $from = Wallet::create(['user_id' => $user->id, 'name' => 'Bank', 'type' => 'bank', 'initial_balance' => 100000]);
        $to = Wallet::create(['user_id' => $user->id, 'name' => 'Cash', 'type' => 'cash', 'initial_balance' => 0]);
        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'wallet_id' => $from->id,
            'to_wallet_id' => $to->id,
            'type' => 'transfer',
            'amount' => 25000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('transactions', ['type' => 'transfer', 'category_id' => null, 'to_wallet_id' => $to->id]);
        $this->assertSame(75000, $from->fresh()->current_balance);
        $this->assertSame(25000, $to->fresh()->current_balance);
        $this->assertSame(0, Transaction::where('user_id', $user->id)->whereIn('type', ['income', 'expense'])->sum('amount'));
    }

    public function test_user_cannot_transfer_between_the_same_wallet_or_another_users_wallet(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::create(['user_id' => $user->id, 'name' => 'Bank', 'type' => 'bank', 'initial_balance' => 100000]);
        $otherWallet = Wallet::create(['user_id' => User::factory()->create()->id, 'name' => 'Other', 'type' => 'cash', 'initial_balance' => 0]);

        $this->actingAs($user)->post(route('transactions.store'), [
            'wallet_id' => $wallet->id,
            'to_wallet_id' => $wallet->id,
            'type' => 'transfer',
            'amount' => 1000,
            'transaction_date' => now()->toDateString(),
        ])->assertStatus(302);

        $this->actingAs($user)->post(route('transactions.store'), [
            'wallet_id' => $wallet->id,
            'to_wallet_id' => $otherWallet->id,
            'type' => 'transfer',
            'amount' => 1000,
            'transaction_date' => now()->toDateString(),
        ])->assertStatus(302);

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_transaction_can_be_edited_only_by_its_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $wallet = Wallet::create(['user_id' => $owner->id, 'name' => 'Bank', 'type' => 'bank', 'initial_balance' => 0]);
        $category = Category::create(['user_id' => $owner->id, 'name' => 'Gaji', 'type' => 'income']);
        $transaction = $owner->transactions()->create([
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'type' => 'income',
            'amount' => 1000,
            'transaction_date' => now()->toDateString(),
        ]);

        $this->assertSame($owner->id, $transaction->user_id);
        $this->actingAs($owner);
        $this->withoutMiddleware();

        $this->put(route('transactions.update', $transaction), [
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'type' => 'income',
            'amount' => 2500,
            'transaction_date' => now()->toDateString(),
        ])->assertStatus(302);

        $this->assertSame(2500, $transaction->fresh()->amount);
        $this->actingAs($otherUser)->put(route('transactions.update', $transaction), [])->assertForbidden();
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletBalanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_income_increases_wallet_balance(): void
    {
        $user = User::factory()->create();

        $wallet = $this->createWallet($user, 100000);

        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'income',
            'title' => 'Gaji',
            'amount' => 50000,
            'transaction_date' => now(),
        ]);

        $this->assertEquals(150000, $wallet->fresh()->current_balance);
    }

    public function test_expense_decreases_wallet_balance(): void
    {
        $user = User::factory()->create();

        $wallet = $this->createWallet($user, 100000);

        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'expense',
            'title' => 'Belanja',
            'amount' => 30000,
            'transaction_date' => now(),
        ]);

        $this->assertEquals(70000, $wallet->fresh()->current_balance);
    }

    public function test_transfer_updates_both_wallet_balances(): void
    {
        $user = User::factory()->create();

        $source = $this->createWallet($user, 100000);
        $destination = $this->createWallet($user, 50000);

        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $source->id,
            'destination_wallet_id' => $destination->id,
            'type' => 'transfer',
            'title' => 'Transfer',
            'amount' => 20000,
            'transaction_date' => now(),
        ]);

        $this->assertEquals(80000, $source->fresh()->current_balance);
        $this->assertEquals(70000, $destination->fresh()->current_balance);
    }

    public function test_deleting_transaction_restores_wallet_balance(): void
    {
        $user = User::factory()->create();

        $wallet = $this->createWallet($user, 100000);

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'expense',
            'title' => 'Belanja',
            'amount' => 30000,
            'transaction_date' => now(),
        ]);

        $transaction->delete();

        $this->assertEquals(100000, $wallet->fresh()->current_balance);
    }

    public function test_updating_transaction_amount_updates_wallet_balance(): void
    {
        $user = User::factory()->create();

        $wallet = $this->createWallet($user, 100000);

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'income',
            'title' => 'Gaji',
            'amount' => 50000,
            'transaction_date' => now(),
        ]);

        $transaction->update([
            'amount' => 80000,
        ]);

        $this->assertEquals(180000, $wallet->fresh()->current_balance);
    }

    public function test_deleting_transfer_restores_both_wallet_balances(): void
    {
        $user = User::factory()->create();

        $source = $this->createWallet($user, 100000);
        $destination = $this->createWallet($user, 50000);

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $source->id,
            'destination_wallet_id' => $destination->id,
            'type' => 'transfer',
            'title' => 'Transfer',
            'amount' => 20000,
            'transaction_date' => now(),
        ]);

        $transaction->delete();

        $this->assertEquals(100000, $source->fresh()->current_balance);
        $this->assertEquals(50000, $destination->fresh()->current_balance);
    }

    private function createWallet(User $user, float $balance): Wallet
    {
        return Wallet::create([
            'user_id' => $user->id,
            'name' => 'Wallet Test',
            'type' => 'cash',
            'initial_balance' => $balance,
            'currency' => 'IDR',
            'is_active' => true,
        ]);
    }
}

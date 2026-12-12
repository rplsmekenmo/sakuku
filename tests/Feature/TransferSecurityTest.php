<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransferSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createWallet(User $user, string $name, float $balance, bool $active = true): Wallet
    {
        return Wallet::create([
            'user_id' => $user->id,
            'name' => $name,
            'type' => 'cash',
            'initial_balance' => $balance,
            'currency' => 'IDR',
            'is_active' => $active,
        ]);
    }

    public function test_user_can_transfer_between_own_wallets(): void
    {
        $user = User::factory()->create();

        $source = $this->createWallet($user, 'Wallet Asal', 100000);
        $destination = $this->createWallet($user, 'Wallet Tujuan', 50000);

        $this->actingAs($user);

        $response = $this->post('/user/transfer', [
            'wallet_id' => $source->id,
            'destination_wallet_id' => $destination->id,
            'title' => 'Test Transfer',
            'amount' => 25000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('user.transactions.history'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'wallet_id' => $source->id,
            'destination_wallet_id' => $destination->id,
            'type' => 'transfer',
            'amount' => 25000,
        ]);

        $this->assertEquals(75000, $source->fresh()->current_balance);
        $this->assertEquals(75000, $destination->fresh()->current_balance);
    }

    public function test_user_cannot_transfer_more_than_available_balance(): void
    {
        $user = User::factory()->create();

        $source = $this->createWallet($user, 'Wallet Asal', 10000);
        $destination = $this->createWallet($user, 'Wallet Tujuan', 50000);

        $this->actingAs($user);

        $response = $this->from('/user/transfer/create')->post('/user/transfer', [
            'wallet_id' => $source->id,
            'destination_wallet_id' => $destination->id,
            'title' => 'Transfer Melebihi Saldo',
            'amount' => 20000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertRedirect('/user/transfer/create');
        $response->assertSessionHasErrors('amount');

        $this->assertDatabaseMissing('transactions', [
            'user_id' => $user->id,
            'type' => 'transfer',
        ]);
    }

    public function test_user_cannot_transfer_to_same_wallet(): void
    {
        $user = User::factory()->create();

        $wallet = $this->createWallet($user, 'Wallet Utama', 100000);

        $this->actingAs($user);

        $response = $this->from('/user/transfer/create')->post('/user/transfer', [
            'wallet_id' => $wallet->id,
            'destination_wallet_id' => $wallet->id,
            'title' => 'Transfer ke Wallet Sendiri',
            'amount' => 10000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertRedirect('/user/transfer/create');
        $response->assertSessionHasErrors('wallet_id');
    }

    public function test_user_cannot_use_another_users_wallet_for_transfer(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $source = $this->createWallet($userA, 'Wallet A', 100000);
        $destination = $this->createWallet($userB, 'Wallet B', 50000);

        $this->actingAs($userA);

        $response = $this->post('/user/transfer', [
            'wallet_id' => $source->id,
            'destination_wallet_id' => $destination->id,
            'title' => 'Transfer Antar User',
            'amount' => 10000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_user_cannot_transfer_using_inactive_wallet(): void
    {
        $user = User::factory()->create();

        $source = $this->createWallet($user, 'Wallet Nonaktif', 100000, false);
        $destination = $this->createWallet($user, 'Wallet Aktif', 50000);

        $this->actingAs($user);

        $response = $this->post('/user/transfer', [
            'wallet_id' => $source->id,
            'destination_wallet_id' => $destination->id,
            'title' => 'Transfer Wallet Nonaktif',
            'amount' => 10000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();

        $this->assertDatabaseCount('transactions', 0);
    }
}

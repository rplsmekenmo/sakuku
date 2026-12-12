<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_update_another_users_wallet(): void
    {
        // Membuat User A dan User B
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        // Membuat Wallet milik User B
        $wallet = Wallet::create([
            'user_id' => $userB->id,
            'name' => 'Wallet Pengujian B',
            'type' => 'cash',
            'initial_balance' => 12345,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        // Login sebagai User A
        $this->actingAs($userA);

        // User A mencoba mengubah Wallet User B
        $response = $this->put(
            "/user/wallets/{$wallet->id}",
            [
                'name' => 'Wallet Berhasil Diretas',
                'type' => 'cash',
                'currency' => 'IDR',
            ]
        );

        // Memastikan akses ditolak
        $response->assertNotFound();

        // Memastikan nama Wallet tidak berubah
        $this->assertDatabaseHas('wallets', [
            'id' => $wallet->id,
            'user_id' => $userB->id,
            'name' => 'Wallet Pengujian B',
        ]);
    }

    public function test_user_cannot_delete_another_users_wallet(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $wallet = Wallet::create([
            'user_id' => $userB->id,
            'name' => 'Wallet Pengujian B',
            'type' => 'cash',
            'initial_balance' => 12345,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        $this->actingAs($userA);

        $response = $this->delete(
            "/user/wallets/{$wallet->id}"
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('wallets', [
            'id' => $wallet->id,
            'user_id' => $userB->id,
            'name' => 'Wallet Pengujian B',
        ]);
    }

    public function test_user_cannot_toggle_another_users_wallet_status(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $wallet = Wallet::create([
            'user_id' => $userB->id,
            'name' => 'Wallet Pengujian B',
            'type' => 'cash',
            'initial_balance' => 12345,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        $this->actingAs($userA);

        $response = $this->patch(
            "/user/wallets/{$wallet->id}/toggle-status"
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('wallets', [
            'id' => $wallet->id,
            'user_id' => $userB->id,
            'is_active' => true,
        ]);
    }

    public function test_user_can_only_see_own_wallets(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        Wallet::create([
            'user_id' => $userA->id,
            'name' => 'Wallet Arief',
            'type' => 'cash',
            'initial_balance' => 500000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        Wallet::create([
            'user_id' => $userB->id,
            'name' => 'Wallet Pengujian B',
            'type' => 'cash',
            'initial_balance' => 12345,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        $this->actingAs($userA);

        $response = $this->get('/user/wallets');

        $response->assertOk();
        $response->assertSee('Wallet Arief');
        $response->assertDontSee('Wallet Pengujian B');
    }
}

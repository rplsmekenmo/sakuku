<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createTransaction(User $user, string $title): void
    {
        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Dompet Test',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'category_id' => null,
            'type' => 'expense',
            'title' => $title,
            'amount' => 50000,
            'transaction_date' => now()->format('Y-m-d'),
        ]);
    }

    public function test_guest_cannot_access_reports(): void
    {
        $response = $this->get(route('user.reports.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_user_can_only_see_own_transactions_in_reports(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->createTransaction($user, 'Transaksi Milik Saya');
        $this->createTransaction($otherUser, 'Transaksi Milik Orang Lain');

        $response = $this->actingAs($user)
            ->get(route('user.reports.index'));

        $response->assertOk();
        $response->assertSee('Transaksi Milik Saya');
        $response->assertDontSee('Transaksi Milik Orang Lain');
    }
}

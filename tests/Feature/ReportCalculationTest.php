<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportCalculationTest extends TestCase
{
    use RefreshDatabase;

    private function createWallet(User $user): Wallet
    {
        return Wallet::create([
            'user_id' => $user->id,
            'name' => 'Dompet Test',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);
    }

    private function createTransaction(
        User $user,
        Wallet $wallet,
        string $type,
        float $amount,
        string $title,
        string $date,
        ?int $destinationWalletId = null
    ): void {
        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'destination_wallet_id' => $destinationWalletId,
            'category_id' => null,
            'type' => $type,
            'title' => $title,
            'amount' => $amount,
            'transaction_date' => $date,
        ]);
    }

    public function test_report_calculates_income_expense_and_transfer_correctly(): void
    {
        $user = User::factory()->create();
        $wallet = $this->createWallet($user);
        $destination = $this->createWallet($user);

        $date = now()->format('Y-m-d');

        $this->createTransaction(
            $user,
            $wallet,
            'income',
            100000,
            'Pemasukan Test',
            $date
        );

        $this->createTransaction(
            $user,
            $wallet,
            'expense',
            30000,
            'Pengeluaran Test',
            $date
        );

        $this->createTransaction(
            $user,
            $wallet,
            'transfer',
            50000,
            'Transfer Test',
            $date,
            $destination->id
        );

        $response = $this->actingAs($user)
            ->get(route('user.reports.index'));

        $response->assertOk();

        $response->assertSee('100.000');
        $response->assertSee('30.000');
        $response->assertSee('50.000');
        $response->assertSee('70.000');
    }

    public function test_report_only_calculates_transactions_from_selected_month(): void
    {
        $user = User::factory()->create();
        $wallet = $this->createWallet($user);

        $this->createTransaction(
            $user,
            $wallet,
            'income',
            100000,
            'Transaksi Bulan Ini',
            now()->format('Y-m-d')
        );

        $this->createTransaction(
            $user,
            $wallet,
            'income',
            200000,
            'Transaksi Bulan Lalu',
            now()->subMonth()->format('Y-m-d')
        );

        $response = $this->actingAs($user)
            ->get(route('user.reports.index', [
                'month' => now()->format('Y-m'),
            ]));

        $response->assertOk();
        $response->assertSee('Transaksi Bulan Ini');
        $response->assertDontSee('Transaksi Bulan Lalu');
        $response->assertSee('100.000');
    }

    public function test_report_groups_expenses_by_category(): void
    {
        $user = User::factory()->create();
        $wallet = $this->createWallet($user);

        $this->createTransaction(
            $user,
            $wallet,
            'expense',
            40000,
            'Pengeluaran Pertama',
            now()->format('Y-m-d')
        );

        $this->createTransaction(
            $user,
            $wallet,
            'expense',
            60000,
            'Pengeluaran Kedua',
            now()->format('Y-m-d')
        );

        $response = $this->actingAs($user)
            ->get(route('user.reports.index'));

        $response->assertOk();
        $response->assertSee('Tanpa Kategori');
        $response->assertSee('100.000');
    }
}

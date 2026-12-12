<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_use_another_users_wallet_for_expense(): void
    {
        $userA = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $userB = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $walletB = Wallet::create([
            'user_id' => $userB->id,
            'name' => 'Wallet User B',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        $category = Category::create([
            'user_id' => null,
            'name' => 'Makanan',
            'type' => 'expense',
            'is_default' => true,
        ]);

        $this->actingAs($userA);

        $response = $this->post('/user/expense', [
            'wallet_id' => $walletB->id,
            'category_id' => $category->id,
            'title' => 'Pengujian Keamanan',
            'amount' => 50000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();

        $this->assertDatabaseMissing('transactions', [
            'user_id' => $userA->id,
            'wallet_id' => $walletB->id,
            'title' => 'Pengujian Keamanan',
        ]);
    }

    public function test_user_cannot_use_another_users_category_for_expense(): void
    {
        $userA = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $userB = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $wallet = Wallet::create([
            'user_id' => $userA->id,
            'name' => 'Wallet User A',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        $categoryB = Category::create([
            'user_id' => $userB->id,
            'name' => 'Kategori Pribadi B',
            'type' => 'expense',
            'is_default' => false,
        ]);

        $this->actingAs($userA);

        $response = $this->post('/user/expense', [
            'wallet_id' => $wallet->id,
            'category_id' => $categoryB->id,
            'title' => 'Pengujian Kategori',
            'amount' => 25000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();

        $this->assertDatabaseMissing('transactions', [
            'user_id' => $userA->id,
            'category_id' => $categoryB->id,
            'title' => 'Pengujian Kategori',
        ]);
    }

    public function test_user_cannot_use_inactive_wallet_for_expense(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Wallet Nonaktif',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => false,
        ]);

        $category = Category::create([
            'user_id' => null,
            'name' => 'Jajan',
            'type' => 'expense',
            'is_default' => true,
        ]);

        $this->actingAs($user);

        $response = $this->post('/user/expense', [
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'title' => 'Pengujian Wallet Nonaktif',
            'amount' => 10000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();

        $this->assertDatabaseMissing('transactions', [
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'title' => 'Pengujian Wallet Nonaktif',
        ]);
    }

    public function test_user_cannot_use_expense_category_for_income(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Wallet Pengujian',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        $category = Category::create([
            'user_id' => null,
            'name' => 'Jajan',
            'type' => 'expense',
            'is_default' => true,
        ]);

        $this->actingAs($user);

        $response = $this->post('/user/income', [
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'title' => 'Pengujian Kategori Pemasukan',
            'amount' => 50000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();

        $this->assertDatabaseMissing('transactions', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Pengujian Kategori Pemasukan',
        ]);
    }

    public function test_user_cannot_use_inactive_wallet_for_income(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Wallet Nonaktif',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => false,
        ]);

        $category = Category::create([
            'user_id' => null,
            'name' => 'Gaji',
            'type' => 'income',
            'is_default' => true,
        ]);

        $this->actingAs($user);

        $response = $this->post('/user/income', [
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'title' => 'Pengujian Pemasukan',
            'amount' => 50000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();

        $this->assertDatabaseMissing('transactions', [
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'title' => 'Pengujian Pemasukan',
        ]);
    }

    public function test_user_cannot_use_another_users_wallet_for_income(): void
    {
        $userA = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $userB = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $walletB = Wallet::create([
            'user_id' => $userB->id,
            'name' => 'Wallet User B',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        $category = Category::create([
            'user_id' => null,
            'name' => 'Gaji',
            'type' => 'income',
            'is_default' => true,
        ]);

        $this->actingAs($userA);

        $response = $this->post('/user/income', [
            'wallet_id' => $walletB->id,
            'category_id' => $category->id,
            'title' => 'Pengujian Wallet User Lain',
            'amount' => 50000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();

        $this->assertDatabaseMissing('transactions', [
            'user_id' => $userA->id,
            'wallet_id' => $walletB->id,
            'title' => 'Pengujian Wallet User Lain',
        ]);
    }

    public function test_user_cannot_use_income_category_for_expense(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Wallet Pengujian',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        $category = Category::create([
            'user_id' => null,
            'name' => 'Gaji',
            'type' => 'income',
            'is_default' => true,
        ]);

        $this->actingAs($user);

        $response = $this->post('/user/expense', [
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'title' => 'Pengujian Kategori Pengeluaran',
            'amount' => 25000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();

        $this->assertDatabaseMissing('transactions', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Pengujian Kategori Pengeluaran',
        ]);
    }

    public function test_user_cannot_use_another_users_category_for_income(): void
    {
        $userA = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $userB = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $wallet = Wallet::create([
            'user_id' => $userA->id,
            'name' => 'Wallet User A',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        $categoryB = Category::create([
            'user_id' => $userB->id,
            'name' => 'Kategori Pemasukan B',
            'type' => 'income',
            'is_default' => false,
        ]);

        $this->actingAs($userA);

        $response = $this->post('/user/income', [
            'wallet_id' => $wallet->id,
            'category_id' => $categoryB->id,
            'title' => 'Pengujian Kategori User Lain',
            'amount' => 50000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();

        $this->assertDatabaseMissing('transactions', [
            'user_id' => $userA->id,
            'category_id' => $categoryB->id,
            'title' => 'Pengujian Kategori User Lain',
        ]);
    }
}

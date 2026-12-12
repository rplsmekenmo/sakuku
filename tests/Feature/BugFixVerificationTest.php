<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\SavingGoal;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BugFixVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_seeder_sets_admin_role_and_can_login(): void
    {
        $this->seed(AdminSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@sakuku.com',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@sakuku.com',
            'password' => 'AdminSakuKu123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_user_dashboard_calculates_real_balance_and_renders_sections(): void
    {
        $user = User::factory()->create([
            'email' => 'budi@gmail.com',
            'role' => 'user',
            'is_active' => true,
        ]);

        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Dompet Utama',
            'type' => 'cash',
            'initial_balance' => 150000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'income',
            'title' => 'Bonus Proyek',
            'amount' => 50000,
            'transaction_date' => now()->toDateString(),
        ]);

        SavingGoal::create([
            'user_id' => $user->id,
            'name' => 'Dana Darurat',
            'target_amount' => 1000000,
            'current_amount' => 250000,
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->get(route('user.dashboard'));

        $response->assertOk();
        $response->assertSee('Rp 200.000');
        $response->assertSee('Dompet Utama');
        $response->assertSee('Bonus Proyek');
        $response->assertSee('Dana Darurat');
        $response->assertSee('Financial Overview');
        $response->assertSee(route('logout'));
    }

    public function test_transaction_create_pages_render_without_corrupted_markup(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $this->actingAs($user);

        $income = $this->get(route('user.income.create'));
        $income->assertOk();
        $income->assertDontSee('\<style>', false);

        $expense = $this->get(route('user.expense.create'));
        $expense->assertOk();
        $expense->assertDontSee('\<h2>', false);
        $expense->assertDontSee('```', false);

        $transfer = $this->get(route('user.transfer.create'));
        $transfer->assertOk();
        $transfer->assertDontSee('```', false);
    }

    public function test_admin_cannot_update_user_email_to_invalid_domain_for_role(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@sakuku.com',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'email' => 'rina@gmail.com',
            'role' => 'user',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.users.edit', $user))
            ->put(route('admin.users.update', $user), [
                'name' => 'Rina Updated',
                'email' => 'rina@yahoo.com',
            ]);

        $response->assertRedirect(route('admin.users.edit', $user));
        $response->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'rina@gmail.com',
        ]);
    }

    public function test_user_can_update_saving_goal_with_past_target_date(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $pastDate = now()->subDays(5)->toDateString();

        $goal = SavingGoal::create([
            'user_id' => $user->id,
            'name' => 'Target Lama',
            'target_amount' => 500000,
            'current_amount' => 100000,
            'target_date' => $pastDate,
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)
            ->put(route('user.saving-goals.update', $goal), [
                'name' => 'Target Diperbarui',
                'target_amount' => 750000,
                'target_date' => $pastDate,
            ]);

        $response->assertRedirect(route('user.saving-goals.index'));

        $this->assertDatabaseHas('saving_goals', [
            'id' => $goal->id,
            'name' => 'Target Diperbarui',
            'target_amount' => 750000,
        ]);
    }

    public function test_styled_user_and_admin_pages_render_with_app_layouts(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $defaultCategory = Category::create([
            'user_id' => null,
            'name' => 'Gaji',
            'type' => 'income',
            'is_default' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.categories.edit', $defaultCategory))
            ->assertOk()
            ->assertSee('sidebar-menu');

        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $this->actingAs($user)
            ->get(route('user.categories.index'))
            ->assertOk()
            ->assertSee('sidebar-menu');

        $this->actingAs($user)
            ->get(route('user.budgets.create'))
            ->assertOk()
            ->assertSee('sidebar-menu');

        $this->actingAs($user)
            ->get(route('user.expense.index'))
            ->assertOk()
            ->assertSee('sidebar-menu');
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Budget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_update_another_users_budget(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $budget = $this->createBudget($userB);

        $this->actingAs($userA);

        $response = $this->put("/user/budgets/{$budget->id}", [
            'name' => 'Budget Diretas',
            'amount' => 999999,
            'period' => 'monthly',
            'start_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();

        $this->assertDatabaseHas('budgets', [
            'id' => $budget->id,
            'user_id' => $userB->id,
            'name' => 'Budget Test',
        ]);
    }

    public function test_user_cannot_delete_another_users_budget(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $budget = $this->createBudget($userB);

        $this->actingAs($userA);

        $response = $this->delete("/user/budgets/{$budget->id}");

        $response->assertNotFound();

        $this->assertDatabaseHas('budgets', [
            'id' => $budget->id,
            'user_id' => $userB->id,
        ]);
    }

    public function test_user_cannot_toggle_another_users_budget(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $budget = $this->createBudget($userB);

        $this->actingAs($userA);

        $response = $this->patch(
            "/user/budgets/{$budget->id}/toggle-status"
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('budgets', [
            'id' => $budget->id,
            'user_id' => $userB->id,
            'is_active' => true,
        ]);
    }

    public function test_user_can_only_see_own_budgets(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $this->createBudget($userA, 'Budget Arief');
        $this->createBudget($userB, 'Budget User B');

        $this->actingAs($userA);

        $response = $this->get('/user/budgets');

        $response->assertOk();
        $response->assertSee('Budget Arief');
        $response->assertDontSee('Budget User B');
    }

    private function createBudget(
        User $user,
        string $name = 'Budget Test'
    ): Budget {
        return Budget::create([
            'user_id' => $user->id,
            'name' => $name,
            'amount' => 100000,
            'period' => 'monthly',
            'start_date' => now()->toDateString(),
            'end_date' => null,
            'is_active' => true,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\SavingGoal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavingGoalSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createGoal(User $user): SavingGoal
    {
        return SavingGoal::create([
            'user_id' => $user->id,
            'name' => 'Beli Laptop',
            'target_amount' => 12000000,
            'current_amount' => 200000,
            'status' => 'active',
        ]);
    }

    public function test_user_cannot_edit_another_users_goal(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $goal = $this->createGoal($owner);

        $this->actingAs($otherUser)
            ->get(route('user.saving-goals.edit', $goal))
            ->assertForbidden();
    }

    public function test_user_cannot_update_another_users_goal(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $goal = $this->createGoal($owner);

        $this->actingAs($otherUser)
            ->put(route('user.saving-goals.update', $goal), [
                'name' => 'Target Baru',
                'target_amount' => 15000000,
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('saving_goals', [
            'id' => $goal->id,
            'name' => 'Beli Laptop',
        ]);
    }

    public function test_user_cannot_delete_another_users_goal(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $goal = $this->createGoal($owner);

        $this->actingAs($otherUser)
            ->delete(route('user.saving-goals.destroy', $goal))
            ->assertNotFound();

        $this->assertDatabaseHas('saving_goals', [
            'id' => $goal->id,
        ]);
    }

    public function test_user_cannot_update_another_users_goal_progress(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $goal = $this->createGoal($owner);

        $this->actingAs($otherUser)
            ->patch(route('user.saving-goals.progress', $goal), [
                'amount' => 100000,
                'action' => 'add',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('saving_goals', [
            'id' => $goal->id,
            'current_amount' => 200000,
        ]);
    }

    public function test_user_cannot_toggle_another_users_goal_status(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $goal = $this->createGoal($owner);

        $this->actingAs($otherUser)
            ->patch(route('user.saving-goals.toggle-status', $goal))
            ->assertNotFound();

        $this->assertDatabaseHas('saving_goals', [
            'id' => $goal->id,
            'status' => 'active',
        ]);
    }
}

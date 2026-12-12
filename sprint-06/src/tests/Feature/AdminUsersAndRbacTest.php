<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUsersAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_users_and_update_a_user_role(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Karim Admin']);
        $target = User::factory()->student()->create(['name' => 'Youssef Apprenant']);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertStatus(200)
            ->assertSee('Administration des Rôles Utilisateurs')
            ->assertSee('Youssef Apprenant');

        $this->actingAs($admin)
            ->put(route('admin.users.updateRole', $target), [
                'role' => UserRole::Moderator->value,
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertSame(UserRole::Moderator, $target->fresh()->role);
    }

    public function test_admin_cannot_remove_own_admin_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put(route('admin.users.updateRole', $admin), [
                'role' => UserRole::Laureate->value,
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertSame(UserRole::Admin, $admin->fresh()->role);
    }

    public function test_non_admin_roles_receive_403_on_admin_users_route(): void
    {
        $moderator = User::factory()->moderator()->create();
        $laureate = User::factory()->create();
        $student = User::factory()->student()->create();
        $target = User::factory()->create();

        foreach ([$moderator, $laureate, $student] as $user) {
            $this->actingAs($user)
                ->get('/admin/users')
                ->assertStatus(403);

            $this->actingAs($user)
                ->put(route('admin.users.updateRole', $target), ['role' => UserRole::Admin->value])
                ->assertStatus(403);
        }
    }

    public function test_laureate_and_student_receive_403_on_categories_and_moderation(): void
    {
        $laureate = User::factory()->create();
        $student = User::factory()->student()->create();

        foreach ([$laureate, $student] as $user) {
            $this->actingAs($user)->get('/admin/categories')->assertStatus(403);
            $this->actingAs($user)->get('/admin/moderation')->assertStatus(403);
        }

        $this->actingAs($student)->get('/dashboard/articles')->assertStatus(403);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_laureate_can_register_and_is_authenticated(): void
    {
        $response = $this->post('/register', [
            'name' => 'Sara Benjelloun',
            'email' => 'sara.test@solicode.ma',
            'promotion' => 'Promo 2025',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard.articles.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'sara.test@solicode.ma',
            'promotion' => 'Promo 2025',
        ]);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'yassine@solicode.ma',
            'password' => 'password123',
        ]);

        $loginResponse = $this->post('/login', [
            'email' => 'yassine@solicode.ma',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(route('dashboard.articles.index'));
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'yassine@solicode.ma',
            'password' => 'password123',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'yassine@solicode.ma',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_cannot_access_profile_and_is_redirected(): void
    {
        $this->get('/profile')->assertRedirect(route('login'));
    }

    public function test_authenticated_laureate_can_update_profile(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put('/profile', [
            'name' => 'Amina Updated',
            'promotion' => 'Promo 2024',
            'bio' => 'Nouvelle bio technique.',
            'linkedin_url' => 'https://linkedin.com/in/amina',
            'github_url' => 'https://github.com/amina',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Amina Updated',
            'promotion' => 'Promo 2024',
        ]);
    }
}

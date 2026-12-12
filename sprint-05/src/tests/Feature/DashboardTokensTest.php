<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTokensTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_tokens_page(): void
    {
        $this->get('/dashboard/tokens')->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_and_revoke_personal_access_token(): void
    {
        $user = User::factory()->create();

        $createResponse = $this->actingAs($user)->post('/dashboard/tokens', [
            'token_name' => 'Postman Local',
        ]);

        $createResponse->assertRedirect(route('dashboard.tokens.index'));
        $createResponse->assertSessionHas('plain_text_token');
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'Postman Local',
        ]);

        $tokenId = $user->tokens()->firstOrFail()->id;

        $this->actingAs($user)
            ->delete('/dashboard/tokens/' . $tokenId)
            ->assertRedirect(route('dashboard.tokens.index'));

        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);
    }
}

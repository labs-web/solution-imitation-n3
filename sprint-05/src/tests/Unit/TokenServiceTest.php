<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\TokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokenServiceTest extends TestCase
{
    use RefreshDatabase;

    private TokenService $tokenService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tokenService = new TokenService();
    }

    public function test_it_creates_lists_and_revokes_tokens_for_owner_only(): void
    {
        $owner = User::factory()->create(['email' => 'sara@solicode.ma', 'password' => 'password123']);
        $other = User::factory()->create();

        $issued = $this->tokenService->createToken($owner, 'Client CLI');
        $this->assertNotEmpty($issued->plainTextToken);

        $tokens = $this->tokenService->listUserTokens($owner);
        $this->assertCount(1, $tokens);
        $this->assertSame('Client CLI', $tokens->first()->name);

        $otherRevoke = $this->tokenService->revokeToken($other, $issued->accessToken->id);
        $this->assertFalse($otherRevoke);
        $this->assertCount(1, $this->tokenService->listUserTokens($owner));

        $ownerRevoke = $this->tokenService->revokeToken($owner, $issued->accessToken->id);
        $this->assertTrue($ownerRevoke);
        $this->assertCount(0, $this->tokenService->listUserTokens($owner));
    }

    public function test_it_issues_api_token_only_with_valid_credentials(): void
    {
        User::factory()->create(['email' => 'sara@solicode.ma', 'password' => 'password123']);

        $this->assertNull($this->tokenService->issueApiToken('sara@solicode.ma', 'mauvais'));
        $token = $this->tokenService->issueApiToken('SARA@Solicode.ma', 'password123', 'Postman');

        $this->assertNotNull($token);
        $this->assertSame('Postman', $token->accessToken->name);
    }
}

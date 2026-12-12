<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\NewAccessToken;
use Laravel\Sanctum\PersonalAccessToken;

class TokenService
{
    /**
     * List personal access tokens belonging to the user.
     *
     * @return Collection<int, PersonalAccessToken>
     */
    public function listUserTokens(User $user): Collection
    {
        return $user->tokens()
            ->latest('created_at')
            ->get();
    }

    /**
     * Create a new Sanctum Personal Access Token for a user.
     *
     * @param array<int, string> $abilities
     */
    public function createToken(User $user, string $name, array $abilities = ['*']): NewAccessToken
    {
        return $user->createToken(trim($name), $abilities);
    }

    /**
     * Verify credentials and issue a Sanctum token for API clients.
     */
    public function issueApiToken(string $email, string $password, string $deviceName = 'api-client'): ?NewAccessToken
    {
        $user = User::query()
            ->where('email', strtolower(trim($email)))
            ->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            return null;
        }

        return $this->createToken($user, $deviceName);
    }

    /**
     * Revoke a token owned by the given user.
     */
    public function revokeToken(User $user, int $tokenId): bool
    {
        return (bool) $user->tokens()
            ->where('id', $tokenId)
            ->delete();
    }
}

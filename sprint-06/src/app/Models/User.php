<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'promotion',
    'bio',
    'linkedin_url',
    'github_url',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /**
     * Determine whether the user holds at least one of the given roles.
     *
     * @param UserRole|string|array<int, UserRole|string> $roles
     */
    public function hasRole(UserRole|string|array $roles): bool
    {
        $allowed = is_array($roles) ? $roles : [$roles];
        $currentRole = $this->role ?? UserRole::Laureate;

        foreach ($allowed as $role) {
            $value = $role instanceof UserRole ? $role->value : strtolower(trim((string) $role));
            if ($currentRole->value === $value) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get the articles written by this laureate.
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}

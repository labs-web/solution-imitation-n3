<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserService
{
    /**
     * Register a new laureate account.
     *
     * @param array{name: string, email: string, password: string, promotion?: ?string} $data
     */
    public function registerLaureate(array $data): User
    {
        return User::query()->create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'password' => $data['password'],
            'role' => UserRole::Laureate,
            'promotion' => $data['promotion'] ?? null,
        ]);
    }

    /**
     * Update the authenticated user's profile attributes.
     *
     * @param array{name: string, promotion?: ?string, bio?: ?string, linkedin_url?: ?string, github_url?: ?string} $data
     */
    public function updateProfile(User $user, array $data): User
    {
        $user->update([
            'name' => trim($data['name']),
            'promotion' => $data['promotion'] ?? null,
            'bio' => $data['bio'] ?? null,
            'linkedin_url' => $data['linkedin_url'] ?? null,
            'github_url' => $data['github_url'] ?? null,
        ]);

        $user->articles()->update(['author_name' => $user->name]);

        return $user->refresh();
    }

    /**
     * List all laureates with their published articles count.
     *
     * @return Collection<int, User>
     */
    public function listLaureatesWithArticleCount(): Collection
    {
        return User::query()
            ->withCount(['articles' => fn ($query) => $query->published()])
            ->orderBy('name')
            ->get();
    }

    /**
     * Retrieve a laureate profile with published articles or fail with 404.
     *
     * @throws ModelNotFoundException
     */
    public function getLaureateWithPublishedArticlesOrFail(int $id): User
    {
        return User::query()
            ->with([
                'articles' => fn ($query) => $query
                    ->with(['category', 'tags'])
                    ->published()
                    ->latest('published_at'),
            ])
            ->findOrFail($id);
    }

    /**
     * Paginate all users for the admin role management screen.
     */
    public function paginateUsersForAdmin(int $perPage = 15): LengthAwarePaginator
    {
        return User::query()
            ->withCount('articles')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Update a user's role while preventing self-demotion by the current admin.
     *
     * @throws DomainException
     */
    public function updateUserRole(User $actor, User $target, UserRole $role): User
    {
        if ($actor->id === $target->id && $role !== UserRole::Admin) {
            throw new DomainException('Impossible de retirer votre propre rôle administrateur.');
        }

        $target->update(['role' => $role]);

        return $target->refresh();
    }
}

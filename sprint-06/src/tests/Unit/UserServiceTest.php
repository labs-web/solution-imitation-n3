<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\Article;
use App\Models\User;
use App\Services\UserService;
use DomainException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    use RefreshDatabase;

    private UserService $userService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userService = new UserService();
    }

    public function test_it_registers_a_new_laureate_with_hashed_password(): void
    {
        $user = $this->userService->registerLaureate([
            'name' => 'Sara Benjelloun',
            'email' => 'SARA@Solicode.ma',
            'password' => 'secret1234',
            'promotion' => 'Promo 2025',
        ]);

        $this->assertSame('sara@solicode.ma', $user->email);
        $this->assertTrue(Hash::check('secret1234', $user->password));
        $this->assertSame('Promo 2025', $user->promotion);
    }

    public function test_it_updates_laureate_profile(): void
    {
        $user = User::factory()->create(['name' => 'Ancien Nom']);

        $updated = $this->userService->updateProfile($user, [
            'name' => 'Sara Updated',
            'promotion' => 'Promo 2024',
            'bio' => 'Développeuse Laravel.',
            'linkedin_url' => 'https://linkedin.com/in/sara',
            'github_url' => 'https://github.com/sara',
        ]);

        $this->assertSame('Sara Updated', $updated->name);
        $this->assertSame('Promo 2024', $updated->promotion);
        $this->assertSame('https://github.com/sara', $updated->github_url);
    }

    public function test_it_lists_laureates_with_published_articles_count(): void
    {
        $laureate = User::factory()->create(['name' => 'Amina El Idrissi']);
        Article::factory()->create(['user_id' => $laureate->id, 'is_published' => true]);
        Article::factory()->draft()->create(['user_id' => $laureate->id]);

        $list = $this->userService->listLaureatesWithArticleCount();

        $this->assertSame(1, $list->firstWhere('id', $laureate->id)->articles_count);
    }

    public function test_it_throws_exception_when_laureate_not_found(): void
    {
        $this->expectException(ModelNotFoundException::class);
        $this->userService->getLaureateWithPublishedArticlesOrFail(999999);
    }

    public function test_admin_can_update_user_role_but_cannot_demote_self(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->student()->create();

        $updated = $this->userService->updateUserRole($admin, $target, UserRole::Moderator);

        $this->assertSame(UserRole::Moderator, $updated->role);

        $this->expectException(DomainException::class);
        $this->userService->updateUserRole($admin, $admin, UserRole::Laureate);
    }
}

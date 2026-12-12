<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaureateDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_laureates_directory_displays_laureates_and_published_article_counts(): void
    {
        $laureate = User::factory()->create([
            'name' => 'Sara Benjelloun',
            'promotion' => 'Promo 2025',
        ]);
        Article::factory()->count(2)->create([
            'user_id' => $laureate->id,
            'is_published' => true,
        ]);
        Article::factory()->draft()->create([
            'user_id' => $laureate->id,
        ]);

        $response = $this->get('/laureats');

        $response->assertStatus(200);
        $response->assertSee('Sara Benjelloun');
        $response->assertSee('Promo 2025');
        $response->assertSee('2 article(s)');
    }

    public function test_laureate_profile_page_displays_bio_links_and_published_articles_only(): void
    {
        $laureate = User::factory()->create([
            'name' => 'Yassine Chami',
            'bio' => 'Architecte Laravel à Tanger.',
        ]);
        $published = Article::factory()->create([
            'user_id' => $laureate->id,
            'title' => 'Article Public Lauréat',
            'is_published' => true,
        ]);
        $draft = Article::factory()->draft()->create([
            'user_id' => $laureate->id,
            'title' => 'Brouillon Privé Lauréat',
        ]);

        $response = $this->get('/laureats/' . $laureate->id);

        $response->assertStatus(200);
        $response->assertSee('Yassine Chami');
        $response->assertSee('Architecte Laravel à Tanger.');
        $response->assertSee($published->title);
        $response->assertDontSee($draft->title);
    }

    public function test_unknown_laureate_returns_404(): void
    {
        $this->get('/laureats/999999')->assertStatus(404);
    }
}

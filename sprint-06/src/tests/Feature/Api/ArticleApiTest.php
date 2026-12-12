<?php

namespace Tests\Feature\Api;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_api_lists_published_articles_filtered_by_search_category_and_tag(): void
    {
        $author = User::factory()->create([
            'name' => 'Sara Benjelloun',
            'email' => 'secret@solicode.ma',
            'promotion' => 'Promo 2025',
        ]);
        $laravelCat = Category::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
        $devopsCat = Category::factory()->create(['name' => 'DevOps', 'slug' => 'devops']);
        $eloquentTag = Tag::factory()->create(['name' => 'Eloquent', 'slug' => 'eloquent']);

        $matching = Article::factory()->create([
            'user_id' => $author->id,
            'category_id' => $laravelCat->id,
            'title' => 'Optimiser Eloquent MySQL',
            'author_name' => 'Sara Benjelloun',
        ]);
        $matching->tags()->sync([$eloquentTag->id]);

        Article::factory()->create([
            'user_id' => $author->id,
            'category_id' => $devopsCat->id,
            'title' => 'Configurer Nginx',
        ]);
        Article::factory()->draft()->create([
            'user_id' => $author->id,
            'category_id' => $laravelCat->id,
            'title' => 'Brouillon Eloquent Secret',
        ]);

        $response = $this->getJson('/api/v1/articles?q=Eloquent&category=laravel&tag=eloquent');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Optimiser Eloquent MySQL')
            ->assertJsonPath('data.0.author.name', 'Sara Benjelloun')
            ->assertJsonPath('data.0.author.promotion', 'Promo 2025')
            ->assertJsonMissing(['email' => 'secret@solicode.ma'])
            ->assertDontSee('Brouillon Eloquent Secret');
    }

    public function test_public_api_shows_published_article_and_returns_404_for_draft(): void
    {
        $published = Article::factory()->create(['title' => 'Article API Public']);
        $draft = Article::factory()->draft()->create(['title' => 'Article API Brouillon']);

        $this->getJson('/api/v1/articles/' . $published->id)
            ->assertStatus(200)
            ->assertJsonPath('data.title', 'Article API Public');

        $this->getJson('/api/v1/articles/' . $draft->id)->assertStatus(404);
        $this->getJson('/api/v1/articles/999999')->assertStatus(404);
    }
}

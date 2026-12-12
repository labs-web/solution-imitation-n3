<?php

namespace Database\Factories;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);
        $paragraphs = fake()->paragraphs(5);
        $content = implode("\n\n", $paragraphs);

        return [
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::lower(Str::random(4)),
            'excerpt' => fake()->paragraph(2),
            'content' => $content,
            'author_name' => fake()->name(),
            'reading_time' => max(1, (int) ceil(str_word_count($content) / 200)),
            'views_count' => fake()->numberBetween(5, 120),
            'is_published' => true,
            'status' => ArticleStatus::Published,
            'rejection_reason' => null,
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
        ];
    }

    /**
     * Indicate that the article is an unpublished draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'status' => ArticleStatus::Draft,
            'published_at' => null,
            'views_count' => 0,
        ]);
    }

    /**
     * Indicate that the article is waiting for moderation review.
     */
    public function inReview(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'status' => ArticleStatus::Review,
            'published_at' => null,
            'views_count' => 0,
        ]);
    }

    /**
     * Indicate that the article is archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'status' => ArticleStatus::Archived,
        ]);
    }
}

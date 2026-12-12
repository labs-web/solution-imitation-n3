<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Article */
class ArticleResource extends JsonResource
{
    /**
     * Transform the article into a public/API JSON representation.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'author_name' => $this->author_name,
            'reading_time' => $this->reading_time,
            'views_count' => $this->views_count,
            'status' => $this->status?->value,
            'published_at' => $this->published_at?->toIso8601String(),
            'published_date' => $this->published_at?->format('d/m/Y'),
            'url' => route('articles.show', $this->id),
            'category' => CategoryResource::make($this->whenLoaded('category')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'author' => AuthorSummaryResource::make($this->whenLoaded('user')),
        ];
    }
}

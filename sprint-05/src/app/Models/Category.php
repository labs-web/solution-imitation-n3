<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'color',
    'description',
])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    public const ALLOWED_COLORS = [
        'indigo' => 'Indigo',
        'emerald' => 'Émeraude',
        'amber' => 'Ambre',
        'sky' => 'Ciel',
        'purple' => 'Violet',
    ];

    private const BADGE_CLASSES = [
        'indigo' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'amber' => 'bg-amber-50 text-amber-700 border-amber-200',
        'sky' => 'bg-sky-50 text-sky-700 border-sky-200',
        'purple' => 'bg-purple-50 text-purple-700 border-purple-200',
    ];

    /**
     * Get the articles belonging to this category.
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    /**
     * Return Tailwind badge classes matching the category color.
     */
    public function badgeClasses(): string
    {
        return self::BADGE_CLASSES[$this->color] ?? self::BADGE_CLASSES['indigo'];
    }
}

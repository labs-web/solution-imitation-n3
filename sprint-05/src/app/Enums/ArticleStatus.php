<?php

namespace App\Enums;

enum ArticleStatus: string
{
    case Draft = 'draft';
    case Review = 'review';
    case Published = 'published';
    case Archived = 'archived';

    /**
     * Return human-readable French label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Brouillon',
            self::Review => 'En relecture',
            self::Published => 'Publié',
            self::Archived => 'Archivé',
        };
    }

    /**
     * Return Tailwind badge CSS classes for the status.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-100 text-slate-700 border-slate-200',
            self::Review => 'bg-amber-50 text-amber-700 border-amber-200',
            self::Published => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Archived => 'bg-purple-50 text-purple-700 border-purple-200',
        };
    }

    /**
     * List valid next statuses from the current status.
     *
     * @return array<int, self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Draft => [self::Review],
            self::Review => [self::Published, self::Draft],
            self::Published => [self::Archived],
            self::Archived => [self::Draft],
        };
    }

    /**
     * Check whether transitioning to the target status is allowed.
     */
    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->allowedTransitions(), true);
    }
}

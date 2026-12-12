<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Moderator = 'moderator';
    case Laureate = 'laureate';
    case Student = 'student';

    /**
     * Return all raw string values for validation rules.
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $role): string => $role->value, self::cases());
    }

    /**
     * Human-readable French label for UI display.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrateur',
            self::Moderator => 'Modérateur',
            self::Laureate => 'Lauréat',
            self::Student => 'Apprenant',
        };
    }

    /**
     * Tailwind CSS badge styling for the role.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Admin => 'bg-rose-50 text-rose-700 border-rose-200',
            self::Moderator => 'bg-amber-50 text-amber-800 border-amber-200',
            self::Laureate => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            self::Student => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function isAdmin(): bool
    {
        return $this === self::Admin;
    }

    public function canModerate(): bool
    {
        return $this === self::Admin || $this === self::Moderator;
    }
}

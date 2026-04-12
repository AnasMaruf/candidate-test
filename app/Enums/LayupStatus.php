<?php

namespace App\Enums;

enum LayupStatus: string
{
    case Active = 'active';
    case Draft = 'draft';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Draft => 'Draft',
            self::Archived => 'Archived',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Active => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
            self::Draft => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
            self::Archived => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
        };
    }

    public static function values(): array
    {
        return array_map(static fn (self $status) => $status->value, self::cases());
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $status) {
            $options[$status->value] = $status->label();
        }

        return $options;
    }
}

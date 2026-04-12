<?php

namespace App\Enums;

enum LayerGrade: string
{
    case C24 = 'C24';
    case C16 = 'C16';
    case GL24h = 'GL24h';
    case GL28h = 'GL28h';

    public function badgeClasses(): string
    {
        return match ($this) {
            self::C24 => 'bg-emerald-50 text-emerald-700',
            self::C16 => 'bg-amber-50 text-amber-700',
            self::GL24h => 'bg-sky-50 text-sky-700',
            self::GL28h => 'bg-violet-50 text-violet-700',
        };
    }

    public static function values(): array
    {
        return array_map(static fn (self $grade) => $grade->value, self::cases());
    }
}

<?php

namespace App\Enums;

enum ImportConflictStrategy: string
{
    case Skip = 'skip';
    case Overwrite = 'overwrite';
    case Duplicate = 'duplicate';
    case Reject = 'reject';
    case Manual = 'manual';

    public function label(): string
    {
        return match ($this) {
            self::Skip => 'Skip conflicts (Default)',
            self::Overwrite => 'Overwrite existing',
            self::Duplicate => 'Duplicate layup',
            self::Reject => 'Reject entire import',
            self::Manual => 'Resolve manually',
        };
    }

    public static function values(): array
    {
        return array_map(static fn (self $strategy) => $strategy->value, self::cases());
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $strategy) {
            $options[$strategy->value] = $strategy->label();
        }

        return $options;
    }
}

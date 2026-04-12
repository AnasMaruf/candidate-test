<?php

namespace App\Enums;

enum LayerAngle: int
{
    case Longitudinal = 0;
    case Transverse = 90;

    public function label(): string
    {
        return match ($this) {
            self::Longitudinal => '0°',
            self::Transverse => '90°',
        };
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $angle) {
            $options[(string) $angle->value] = $angle->label();
        }

        return $options;
    }
}

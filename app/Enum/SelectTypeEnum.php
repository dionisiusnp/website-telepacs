<?php

namespace App\Enum;

enum SelectTypeEnum: string
{
    case single = 'single';
    case multiple = 'multiple';
    public function label(): string
    {
        return match ($this) {
            self::single => 'Single',
            self::multiple => 'Multiple',
        };
    }
    /**
     * Ambil semua nilai enum (misalnya untuk dropdown).
     */
    public static function options(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}

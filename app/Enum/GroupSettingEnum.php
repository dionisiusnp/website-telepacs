<?php

namespace App\Enum;

enum GroupSettingEnum: string
{
    case general = 'general';
    case pacs_config = 'pacs_config';
    public function label(): string
    {
        return match ($this) {
            self::general => 'General',
            self::pacs_config => 'PACS Configuration',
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

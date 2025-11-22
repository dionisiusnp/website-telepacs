<?php

namespace App\Enum;

enum GroupSettingEnum: string
{
    case general = 'general';
    case pacs_connection = 'pacs_connection';
    case cloud_connection = 'cloud_connection';
    case middleware_connection = 'middleware_connection';
    public function label(): string
    {
        return match ($this) {
            self::general => 'General',
            self::pacs_connection => 'PACS Connection',
            self::cloud_connection => 'Cloud Connection',
            self::middleware_connection => 'Middleware Connection',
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

<?php

namespace App\Enum;

enum DeletePeriodEnum: string
{
    case never = 'never';
    case daily = 'daily';
    case weekly = 'weekly';
    case monthly = 'monthly';
    case annualy = 'annualy';
    public function label(): string
    {
        return match ($this) {
            self::never => 'Never',
            self::daily => 'Daily',
            self::weekly => 'Weekly',
            self::monthly => 'Monthly',
            self::annualy => 'Annualy',
        };
    }
    public static function options(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}

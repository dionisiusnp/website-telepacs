<?php

namespace App\Enum;

enum FieldTypeEnum: string
{
    case text = 'text';
    case number = 'number';
    case select = 'select';
    case radio = 'radio';
    case file = 'file';
    case date = 'date';
    public function label(): string
    {
        return match ($this) {
            self::text => 'Text',
            self::number => 'Number',
            self::select => 'Select',
            self::radio => 'Radio',
            self::file => 'File',
            self::date => 'Date',
        };
    }
    public static function options(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}

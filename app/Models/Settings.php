<?php

namespace App\Models;

use App\Enum\FieldTypeEnum;
use App\Enum\GroupSettingEnum;
use App\Enum\SelectTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Settings extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'settings';

    protected $fillable = [
        'group',
        'sequence',
        'key',
        'name',
        'description',
        'column_type',
        'select_endpoint',
        'select_label',
        'select_type',
        'placeholder',
        'current_value',
    ];

    protected $casts = [
        'group' => GroupSettingEnum::class,
        'column_type' => FieldTypeEnum::class,
        'select_type' => SelectTypeEnum::class,
        'sequence' => 'integer',
    ];
}

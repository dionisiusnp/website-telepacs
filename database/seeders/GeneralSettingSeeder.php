<?php

namespace Database\Seeders;

use App\Enum\DeletePeriodEnum;
use App\Enum\FieldTypeEnum;
use App\Enum\GroupSettingEnum;
use App\Enum\SelectTypeEnum;
use App\Models\Settings;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GeneralSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'group' => GroupSettingEnum::general->value,
                'sequence' => 1,
                'key' => 'hospital_name',
                'name' => 'Hospital Name',
                'description' => 'Specifies the official name of the hospital that will be displayed.',
                'column_type' => FieldTypeEnum::text->value,
                'placeholder' => 'Input hospital name',
                'current_value' => null,
            ],
            [
                'group' => GroupSettingEnum::general->value,
                'sequence' => 2,
                'key' => 'compression_ratio',
                'name' => 'Compression Ratio (%)',
                'description' => 'Image compression ratio applied during the DICOM to JPEG2000 conversion process.',
                'column_type' => FieldTypeEnum::number->value,
                'placeholder' => '80',
                'current_value' => null,
            ],
            [
                'group' => GroupSettingEnum::general->value,
                'sequence' => 3,
                'key' => 'delete_schedule',
                'name' => 'Delete schedule',
                'description' => 'Determines how frequently the system automatically deletes DICOM data from cloud.',
                'column_type' => FieldTypeEnum::select->value,
                'select_type' => SelectTypeEnum::single->value,
                'select_label' => 'Choose Period',
                'placeholder' => 'Choose Period',
                'select_endpoint' => DeletePeriodEnum::class,
                'current_value' => DeletePeriodEnum::never->value,
            ],
        ];

        foreach ($settings as $data) {
            Settings::updateOrCreate(
                ['key' => $data['key']],
                $data
            );
        }
    }
}

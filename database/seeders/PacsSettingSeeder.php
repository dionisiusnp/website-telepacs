<?php

namespace Database\Seeders;

use App\Enum\FieldTypeEnum;
use App\Enum\GroupSettingEnum;
use App\Models\Settings;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PacsSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // === PACS APP CONFIG (Server) ===
            [
                'group' => GroupSettingEnum::pacs_connection->value,
                'sequence' => 1,
                'key' => 'pacs_ae_title',
                'name' => 'PACS AE Title',
                'description' => 'AE Title of the hospital PACS server used for DICOM communication (e.g., C-MOVE, C-FIND, C-STORE).',
                'column_type' => FieldTypeEnum::text->value,
                'placeholder' => 'Enter PACS AE Title (e.g., PACS_SERVER_AE)',
                'current_value' => null,
            ],
            [
                'group' => GroupSettingEnum::pacs_connection->value,
                'sequence' => 2,
                'key' => 'pacs_ip',
                'name' => 'PACS IP Address',
                'description' => 'IP address of the PACS server used for image retrieval and communication.',
                'column_type' => FieldTypeEnum::text->value,
                'placeholder' => 'Enter PACS IP (e.g., 192.168.1.10)',
                'current_value' => null,
            ],
            [
                'group' => GroupSettingEnum::pacs_connection->value,
                'sequence' => 3,
                'key' => 'pacs_port',
                'name' => 'PACS Port',
                'description' => 'The DICOM communication port used by the PACS server (typically 104 or 11112).',
                'column_type' => FieldTypeEnum::number->value,
                'placeholder' => 'Enter PACS port (e.g., 104)',
                'current_value' => 104,
            ],
            [
                'group' => GroupSettingEnum::pacs_connection->value,
                'sequence' => 4,
                'key' => 'pacs_description',
                'name' => 'PACS Description',
                'description' => 'Description for the PACS Server configuration.',
                'column_type' => FieldTypeEnum::text->value,
                'placeholder' => 'PACS server radiologi',
                'current_value' => null,
            ],

            // === TELEPACS APP CONFIG (Laravel) ===
            [
                'group' => GroupSettingEnum::cloud_connection->value,
                'sequence' => 5,
                'key' => 'telepacs_ae_title',
                'name' => 'TelePACS AE Title',
                'description' => 'AE Title used by the Laravel application to identify itself in DICOM transactions.',
                'column_type' => FieldTypeEnum::text->value,
                'placeholder' => 'Enter AE Title for TelePACS (e.g., TELEPACS_APP)',
                'current_value' => 'TELEPACS_APP',
            ],
            [
                'group' => GroupSettingEnum::cloud_connection->value,
                'sequence' => 6,
                'key' => 'telepacs_ip',
                'name' => 'TelePACS IP Address',
                'description' => 'The IP address of the Laravel application, used when other systems initiate DICOM communication.',
                'column_type' => FieldTypeEnum::text->value,
                'placeholder' => 'Enter Laravel app IP (e.g., 192.168.1.20)',
                'current_value' => '127.0.0.1',
            ],
            [
                'group' => GroupSettingEnum::cloud_connection->value,
                'sequence' => 7,
                'key' => 'telepacs_port',
                'name' => 'TelePACS Port',
                'description' => 'Network port associated with the Laravel app, if used for API-based DICOM communication.',
                'column_type' => FieldTypeEnum::number->value,
                'placeholder' => 'Enter app port (e.g., 8000)',
                'current_value' => 8000,
            ],
            [
                'group' => GroupSettingEnum::cloud_connection->value,
                'sequence' => 8,
                'key' => 'telepacs_description',
                'name' => 'TelePACS Description',
                'description' => 'Description for the TelePACS Admin Panel configuration.',
                'column_type' => FieldTypeEnum::text->value,
                'placeholder' => 'admin panel',
                'current_value' => null,
            ],

            // === DICOM LISTENER CONFIG (Python/Flask service) ===
            [
                'group' => GroupSettingEnum::middleware_connection->value,
                'sequence' => 9,
                'key' => 'listener_ae_title',
                'name' => 'Listener AE Title',
                'description' => 'AE Title of the DICOM listener service that receives incoming DICOM files (C-STORE SCP).',
                'column_type' => FieldTypeEnum::text->value,
                'placeholder' => 'Enter AE Title for Listener (e.g., TELEPACS_LISTENER)',
                'current_value' => 'TELEPACS_LISTENER',
            ],
            [
                'group' => GroupSettingEnum::middleware_connection->value,
                'sequence' => 10,
                'key' => 'listener_ip',
                'name' => 'Listener IP Address',
                'description' => 'The IP address of the DICOM listener service (Python/Flask) used for receiving C-STORE requests.',
                'column_type' => FieldTypeEnum::text->value,
                'placeholder' => 'Enter Listener IP (e.g., 192.168.1.30)',
                'current_value' => '127.0.0.1',
            ],
            [
                'group' => GroupSettingEnum::middleware_connection->value,
                'sequence' => 11,
                'key' => 'listener_port',
                'name' => 'Listener Port',
                'description' => 'Port number where the DICOM listener service is running (e.g., 11112).',
                'column_type' => FieldTypeEnum::number->value,
                'placeholder' => 'Enter Listener port (e.g., 11112)',
                'current_value' => 11112,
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

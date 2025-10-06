<?php

namespace App\Enum;

enum ModalityEnum: string
{
    case CT = 'CT';      // Computed Tomography
    case MR = 'MR';      // Magnetic Resonance
    case CR = 'CR';      // Computed Radiography
    case US = 'US';      // Ultrasound
    case NM = 'NM';      // Nuclear Medicine
    case XA = 'XA';      // X-Ray Angiography
    case RF = 'RF';      // Radio Fluoroscopy
    case DX = 'DX';      // Digital Radiography
    case MG = 'MG';      // Mammography
    case PT = 'PT';      // Positron Emission Tomography
    case SC = 'SC';      // Secondary Capture
    case OT = 'OT';      // Other

    /**
     * Dapatkan label lengkap modality.
     */
    public function label(): string
    {
        return match ($this) {
            self::CT => 'Computed Tomography',
            self::MR => 'Magnetic Resonance Imaging',
            self::CR => 'Computed Radiography',
            self::US => 'Ultrasound',
            self::NM => 'Nuclear Medicine',
            self::XA => 'X-Ray Angiography',
            self::RF => 'Radio Fluoroscopy',
            self::DX => 'Digital Radiography',
            self::MG => 'Mammography',
            self::PT => 'Positron Emission Tomography',
            self::SC => 'Secondary Capture',
            self::OT => 'Other Modality',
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
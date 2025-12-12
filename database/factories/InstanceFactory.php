<?php

namespace Database\Factories;

use App\Models\Series;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Instance>
 */
class InstanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sopClasses = [
            '1.2.840.10008.5.1.4.1.1.2', // CT Image Storage
            '1.2.840.10008.5.1.4.1.1.4', // MR Image Storage
            '1.2.840.10008.5.1.4.1.1.7', // Secondary Capture Image Storage
            '1.2.840.10008.5.1.4.1.1.6.1', // Ultrasound Image Storage
            '1.2.840.10008.5.1.4.1.1.12.1', // X-Ray Angiographic Image Storage
            '1.2.840.10008.5.1.4.1.1.13.1.1', // X-Ray Radiofluoroscopic Image Storage
        ];
        
        $photometricInterpretations = ['MONOCHROME1', 'MONOCHROME2', 'RGB', 'PALETTE COLOR', 'YBR_FULL'];
        $imageTypes = ['ORIGINAL', 'PRIMARY', 'DERIVED', 'SECONDARY'];
        
        return [
            'series_id' => Series::factory(),
            'sop_instance_uid' => $this->generateDicomUid(),
            'sop_class_uid' => fake()->randomElement($sopClasses),
            'instance_number' => fake()->numberBetween(1, 9999),
            'frame_of_reference_uid' => $this->generateDicomUid(),
            'image_position_patient' => json_encode([
                fake()->randomFloat(2, -500, 500),
                fake()->randomFloat(2, -500, 500),
                fake()->randomFloat(2, -500, 500)
            ]),
            'image_orientation_patient' => json_encode([
                fake()->randomFloat(6, -1, 1),
                fake()->randomFloat(6, -1, 1),
                fake()->randomFloat(6, -1, 1),
                fake()->randomFloat(6, -1, 1),
                fake()->randomFloat(6, -1, 1),
                fake()->randomFloat(6, -1, 1)
            ]),
            'slice_location' => fake()->randomFloat(2, -500, 500),
            'pixel_spacing' => json_encode([
                fake()->randomFloat(3, 0.1, 5.0),
                fake()->randomFloat(3, 0.1, 5.0)
            ]),
            'slice_thickness' => fake()->randomFloat(2, 0.5, 10.0),
            'rows' => fake()->randomElement([512, 256, 1024, 768]),
            'columns' => fake()->randomElement([512, 256, 1024, 768]),
            'samples_per_pixel' => fake()->randomElement([1, 3]),
            'number_of_frames' => fake()->numberBetween(1, 1),
            'is_multiframe' => false,
            'bits_allocated' => fake()->randomElement([8, 16, 32]),
            'bits_stored' => fake()->randomElement([8, 12, 16]),
            'high_bit' => fake()->randomElement([7, 11, 15]),
            'photometric_interpretation' => fake()->randomElement($photometricInterpretations),
            'image_type' => json_encode([fake()->randomElement($imageTypes)]),
            'file_path' => 'storage/dicom/' . fake()->uuid() . '.dcm',
            'is_folder' => false,
            'metadata' => json_encode([
                'transfer_syntax_uid' => '1.2.840.10008.1.2.1',
                'implementation_class_uid' => '1.2.276.0.7230010.3.0.3.6.1'
            ]),
            'converted' => fake()->boolean(30), // 30% chance of being converted
            'converted_path' => fake()->optional(0.3)->filePath(),
            'compression_ratio' => fake()->optional(0.3)->randomFloat(2, 1.5, 10.0),
        ];
    }

    /**
     * Generate a realistic DICOM UID
     */
    private function generateDicomUid(): string
    {
        return '1.2.840.' . fake()->numerify('######.####.####.####.####.####');
    }

    /**
     * Create a CT instance
     */
    public function ct(): static
    {
        return $this->state(fn (array $attributes) => [
            'sop_class_uid' => '1.2.840.10008.5.1.4.1.1.2',
            'photometric_interpretation' => 'MONOCHROME2',
            'samples_per_pixel' => 1,
            'bits_allocated' => 16,
            'bits_stored' => 12,
            'high_bit' => 11,
            'rows' => 512,
            'columns' => 512,
        ]);
    }

    /**
     * Create an MRI instance
     */
    public function mri(): static
    {
        return $this->state(fn (array $attributes) => [
            'sop_class_uid' => '1.2.840.10008.5.1.4.1.1.4',
            'photometric_interpretation' => 'MONOCHROME2',
            'samples_per_pixel' => 1,
            'bits_allocated' => 16,
            'bits_stored' => 16,
            'high_bit' => 15,
            'rows' => 512,
            'columns' => 512,
        ]);
    }

    /**
     * Create an X-ray instance
     */
    public function xray(): static
    {
        return $this->state(fn (array $attributes) => [
            'sop_class_uid' => '1.2.840.10008.5.1.4.1.1.7',
            'photometric_interpretation' => 'MONOCHROME2',
            'samples_per_pixel' => 1,
            'bits_allocated' => 16,
            'bits_stored' => 12,
            'high_bit' => 11,
            'rows' => fake()->randomElement([2048, 1024, 512]),
            'columns' => fake()->randomElement([2048, 1024, 512]),
        ]);
    }

    /**
     * Create an ultrasound instance
     */
    public function ultrasound(): static
    {
        return $this->state(fn (array $attributes) => [
            'sop_class_uid' => '1.2.840.10008.5.1.4.1.1.6.1',
            'photometric_interpretation' => fake()->randomElement(['RGB', 'PALETTE COLOR']),
            'samples_per_pixel' => 3,
            'bits_allocated' => 8,
            'bits_stored' => 8,
            'high_bit' => 7,
            'rows' => 640,
            'columns' => 480,
        ]);
    }

    /**
     * Create a multiframe instance
     */
    public function multiframe(): static
    {
        return $this->state(fn (array $attributes) => [
            'number_of_frames' => fake()->numberBetween(2, 50),
            'is_multiframe' => true,
        ]);
    }

    /**
     * Create a converted instance
     */
    public function converted(): static
    {
        return $this->state(fn (array $attributes) => [
            'converted' => true,
            'converted_path' => 'storage/converted/' . fake()->uuid() . '.jpg',
            'compression_ratio' => fake()->randomFloat(2, 1.5, 10.0),
        ]);
    }

    /**
     * Create an instance stored as folder
     */
    public function asFolder(): static
    {
        return $this->state(fn (array $attributes) => [
            'file_path' => 'storage/dicom/' . fake()->uuid() . '/',
            'is_folder' => true,
        ]);
    }

    /**
     * Create a high-resolution instance
     */
    public function highResolution(): static
    {
        return $this->state(fn (array $attributes) => [
            'rows' => 1024,
            'columns' => 1024,
            'pixel_spacing' => json_encode([0.25, 0.25]),
            'slice_thickness' => fake()->randomFloat(2, 0.5, 2.0),
        ]);
    }

    /**
     * Create a low-resolution instance
     */
    public function lowResolution(): static
    {
        return $this->state(fn (array $attributes) => [
            'rows' => 256,
            'columns' => 256,
            'pixel_spacing' => json_encode([1.0, 1.0]),
            'slice_thickness' => fake()->randomFloat(2, 5.0, 15.0),
        ]);
    }

    /**
     * Create an instance with complete metadata
     */
    public function complete(): static
    {
        return $this->state(fn (array $attributes) => [
            'metadata' => json_encode([
                'transfer_syntax_uid' => '1.2.840.10008.1.2.1',
                'implementation_class_uid' => '1.2.276.0.7230010.3.0.3.6.1',
                'device_serial_number' => fake()->numerify('######'),
                'software_versions' => [fake()->semver()],
                'study_date' => fake()->date('Ymd'),
                'study_time' => fake()->time('His'),
                'patient_position' => fake()->randomElement(['HFS', 'HFP', 'FFS', 'FFP']),
            ]),
        ]);
    }
}
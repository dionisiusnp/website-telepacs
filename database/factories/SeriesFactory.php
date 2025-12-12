<?php

namespace Database\Factories;

use App\Models\Study;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Series>
 */
class SeriesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $seriesDate = fake()->dateTimeBetween('-2 years', 'now');
        $modalities = ['CT', 'MRI', 'XR', 'US', 'PT', 'NM', 'DR', 'CR', 'MG', 'RF'];
        $bodyParts = ['CHEST', 'ABDOMEN', 'HEAD', 'NECK', 'SPINE', 'PELVIS', 'EXTREMITY', 'BREAST'];
        
        return [
            'study_id' => Study::factory(),
            'series_instance_uid' => $this->generateDicomUid(),
            'series_number' => fake()->numberBetween(1, 999),
            'frame_of_reference_uid' => $this->generateDicomUid(),
            'modality' => fake()->randomElement($modalities),
            'series_description' => fake()->randomElement([
                'Axial', 'Coronal', 'Sagittal', '3D Reconstruction', 'MIP', 'MPR',
                'Scout', 'Localizer', 'Contrast Enhanced', 'Non-contrast', 'Arterial Phase',
                'Venous Phase', 'Delayed Phase', 'T1 Weighted', 'T2 Weighted', 'FLAIR'
            ]),
            'body_part_examined' => fake()->randomElement($bodyParts),
            'laterality' => fake()->optional(0.3)->randomElement(['L', 'R', 'B']),
            'manufacturer' => fake()->randomElement([
                'Siemens Healthineers', 'GE Healthcare', 'Philips Medical Systems',
                'Canon Medical Systems', 'Hitachi Medical', 'Toshiba Medical'
            ]),
            'manufacturer_model_name' => fake()->randomElement([
                'SOMATOM Definition', 'Discovery CT750', 'Ingenia', 'Aquilion ONE',
                'Achieva', 'Optima', 'Vantage', 'Skyra', 'Revolution'
            ]),
            'station_name' => fake()->randomElement([
                'CT01', 'MRI01', 'XR01', 'US01', 'CT02', 'MRI02', 'ANGIO01', 'NUC01'
            ]),
            'protocol_name' => fake()->randomElement([
                'Chest Protocol', 'Abdomen Protocol', 'Brain Protocol', 'Spine Protocol',
                'Angio Protocol', 'Cardiac Protocol', 'Trauma Protocol', 'Screening Protocol'
            ]),
            'performed_procedure_step_description' => fake()->optional(0.7)->sentence(),
            'series_date' => $seriesDate->format('Y-m-d'),
            'series_time' => $seriesDate->format('H:i:s'),
            'instance_count' => fake()->numberBetween(1, 500),
            'is_multiframe' => fake()->boolean(20), // 20% chance of being multiframe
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
     * Create a CT series
     */
    public function ct(): static
    {
        return $this->state(fn (array $attributes) => [
            'modality' => 'CT',
            'manufacturer' => fake()->randomElement(['Siemens Healthineers', 'GE Healthcare', 'Canon Medical Systems']),
            'manufacturer_model_name' => fake()->randomElement(['SOMATOM Definition', 'Discovery CT750', 'Aquilion ONE']),
            'series_description' => fake()->randomElement([
                'Axial CT', 'Coronal Reconstruction', 'Sagittal Reconstruction', 'CT Angiography',
                'High Resolution CT', 'Low Dose CT', 'Contrast Enhanced CT'
            ]),
        ]);
    }

    /**
     * Create an MRI series
     */
    public function mri(): static
    {
        return $this->state(fn (array $attributes) => [
            'modality' => 'MRI',
            'manufacturer' => fake()->randomElement(['Siemens Healthineers', 'GE Healthcare', 'Philips Medical Systems']),
            'manufacturer_model_name' => fake()->randomElement(['Skyra', 'Achieva', 'Ingenia', 'Signa']),
            'series_description' => fake()->randomElement([
                'T1 Weighted', 'T2 Weighted', 'FLAIR', 'DWI', 'T1 Post Contrast',
                'MRA', 'MRV', 'Functional MRI', 'Diffusion Tensor Imaging'
            ]),
        ]);
    }

    /**
     * Create an X-ray series
     */
    public function xray(): static
    {
        return $this->state(fn (array $attributes) => [
            'modality' => 'XR',
            'manufacturer' => fake()->randomElement(['GE Healthcare', 'Philips Medical Systems', 'Canon Medical Systems']),
            'manufacturer_model_name' => fake()->randomElement(['Definium', 'DigitalDiagnost', 'CXDI']),
            'series_description' => fake()->randomElement([
                'PA View', 'Lateral View', 'AP View', 'Oblique View', 'Portable',
                'Scout Image', 'Localizer', 'Fluoroscopy'
            ]),
            'instance_count' => fake()->numberBetween(1, 5),
        ]);
    }

    /**
     * Create an ultrasound series
     */
    public function ultrasound(): static
    {
        return $this->state(fn (array $attributes) => [
            'modality' => 'US',
            'manufacturer' => fake()->randomElement(['GE Healthcare', 'Philips Medical Systems', 'Siemens Healthineers']),
            'manufacturer_model_name' => fake()->randomElement(['Voluson', 'iU22', 'Acuson', 'LOGIQ']),
            'series_description' => fake()->randomElement([
                'B-Mode', 'Color Doppler', 'Power Doppler', 'M-Mode', '3D Ultrasound',
                '4D Ultrasound', 'Contrast Enhanced', 'Elastography'
            ]),
            'instance_count' => fake()->numberBetween(10, 100),
        ]);
    }

    /**
     * Create a multiframe series
     */
    public function multiframe(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_multiframe' => true,
            'instance_count' => fake()->numberBetween(1, 10),
        ]);
    }

    /**
     * Create a series with many instances
     */
    public function manyInstances(): static
    {
        return $this->state(fn (array $attributes) => [
            'instance_count' => fake()->numberBetween(200, 500),
        ]);
    }

    /**
     * Create a series with few instances
     */
    public function fewInstances(): static
    {
        return $this->state(fn (array $attributes) => [
            'instance_count' => fake()->numberBetween(1, 10),
        ]);
    }

    /**
     * Create a series with complete information
     */
    public function complete(): static
    {
        return $this->state(fn (array $attributes) => [
            'laterality' => fake()->randomElement(['L', 'R', 'B']),
            'performed_procedure_step_description' => fake()->sentence(),
        ]);
    }
}
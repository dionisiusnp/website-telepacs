<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Study>
 */
class StudyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $studyDate = fake()->dateTimeBetween('-2 years', 'now');
        $modalities = ['CT', 'MRI', 'XR', 'US', 'PT', 'NM', 'DR', 'CR', 'MG', 'RF'];
        
        return [
            'patient_id' => Patient::factory(),
            'study_instance_uid' => $this->generateDicomUid(),
            'study_id' => fake()->numerify('STUDY###'),
            'accession_number' => fake()->optional(0.8)->numerify('ACC######'),
            'study_description' => fake()->randomElement([
                'Chest X-ray', 'Abdominal CT', 'Brain MRI', 'Pelvic Ultrasound',
                'Cardiac PET', 'Bone Scan', 'Mammography', 'Spine X-ray',
                'Head CT', 'Abdominal Ultrasound', 'Knee MRI', 'Chest CT'
            ]),
            'modality' => fake()->randomElement($modalities),
            'study_date' => $studyDate->format('Y-m-d'),
            'study_time' => $studyDate->format('H:i:s'),
            'referring_physician_name' => fake()->name() . ', MD',
            'institution_name' => fake()->randomElement([
                'General Hospital', 'Medical Center', 'University Hospital',
                'Community Hospital', 'Specialty Clinic', 'Imaging Center'
            ]),
            'performing_physician_name' => fake()->optional(0.7)->name() . ', MD',
            'source' => fake()->randomElement(['listener', 'manual', 'api']),
            'uploaded_by' => User::factory(),
            'retention_until' => fake()->dateTimeBetween('+5 years', '+10 years'),
            'retention_status' => fake()->randomElement(['active', 'archived', 'expired']),
        ];
    }

    /**
     * Generate a realistic DICOM UID
     */
    private function generateDicomUid(): string
    {
        // DICOM UID format: 1.2.840.113619.2.55.3.604688237.761.1243134237.589
        return '1.2.840.' . fake()->numerify('######.####.####.####.####.####');
    }

    /**
     * Create a CT study
     */
    public function ct(): static
    {
        return $this->state(fn (array $attributes) => [
            'modality' => 'CT',
            'study_description' => fake()->randomElement([
                'Chest CT with contrast', 'Abdominal CT', 'Head CT without contrast',
                'CT Angiography', 'CT Pulmonary Angiogram', 'CT Abdomen Pelvis'
            ]),
        ]);
    }

    /**
     * Create an MRI study
     */
    public function mri(): static
    {
        return $this->state(fn (array $attributes) => [
            'modality' => 'MRI',
            'study_description' => fake()->randomElement([
                'Brain MRI with contrast', 'Spine MRI', 'Knee MRI',
                'Shoulder MRI', 'Pelvic MRI', 'Cardiac MRI'
            ]),
        ]);
    }

    /**
     * Create an X-ray study
     */
    public function xray(): static
    {
        return $this->state(fn (array $attributes) => [
            'modality' => 'XR',
            'study_description' => fake()->randomElement([
                'Chest X-ray PA/Lateral', 'Abdominal X-ray', 'Spine X-ray',
                'Extremity X-ray', 'Skull X-ray', 'Sinus X-ray'
            ]),
        ]);
    }

    /**
     * Create an ultrasound study
     */
    public function ultrasound(): static
    {
        return $this->state(fn (array $attributes) => [
            'modality' => 'US',
            'study_description' => fake()->randomElement([
                'Abdominal Ultrasound', 'Pelvic Ultrasound', 'Carotid Doppler',
                'Obstetric Ultrasound', 'Thyroid Ultrasound', 'Testicular Ultrasound'
            ]),
        ]);
    }

    /**
     * Create an emergency study
     */
    public function emergency(): static
    {
        return $this->state(fn (array $attributes) => [
            'study_description' => fake()->randomElement([
                'Trauma CT', 'Emergency Head CT', 'Stat Chest X-ray',
                'Acute Abdomen CT', 'Emergency Ultrasound', 'Stat Spine CT'
            ]),
            'study_date' => fake()->dateTimeBetween('-7 days', 'now')->format('Y-m-d'),
            'study_time' => fake()->dateTimeBetween('-7 days', 'now')->format('H:i:s'),
        ]);
    }

    /**
     * Create a study with complete information
     */
    public function complete(): static
    {
        return $this->state(fn (array $attributes) => [
            'accession_number' => fake()->numerify('ACC######'),
            'performing_physician_name' => fake()->name() . ', MD',
        ]);
    }

    /**
     * Create a study from listener source
     */
    public function fromListener(): static
    {
        return $this->state(fn (array $attributes) => [
            'source' => 'listener',
        ]);
    }

    /**
     * Create a manually entered study
     */
    public function manual(): static
    {
        return $this->state(fn (array $attributes) => [
            'source' => 'manual',
        ]);
    }
}
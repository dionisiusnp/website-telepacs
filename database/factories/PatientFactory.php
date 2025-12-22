<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gender = fake()->randomElement(['M', 'F', 'O']);
        $birthDate = fake()->dateTimeBetween('-80 years', '-1 day');
        
        return [
            'user_id' => User::factory(),
            'patient_id' => 'PATIENT_' . fake()->unique()->numerify('######'),
            'name_dicom' => fake()->name($gender === 'M' ? 'male' : ($gender === 'F' ? 'female' : null)),
            'other_patient_ids' => fake()->optional(0.3)->numerify('ALT###'),
            'other_patient_names' => fake()->optional(0.2)->name(),
            'address' => fake()->optional(0.8)->address(),
            'birth_date' => $birthDate->format('Y-m-d'),
            'gender' => $gender,
            'patient_comments' => fake()->optional(0.4)->sentence(),
            'fhir_patient_id' => 'urn:uuid:' . fake()->uuid(),
            'created_by' => User::factory(),
            'updated_by' => User::factory(),
        ];
    }

    /**
     * Create a pediatric patient (under 18 years)
     */
    public function pediatric(): static
    {
        return $this->state(fn (array $attributes) => [
            'birth_date' => fake()->dateTimeBetween('-17 years', '-1 day')->format('Y-m-d'),
        ]);
    }

    /**
     * Create an elderly patient (over 65 years)
     */
    public function elderly(): static
    {
        return $this->state(fn (array $attributes) => [
            'birth_date' => fake()->dateTimeBetween('-90 years', '-65 years')->format('Y-m-d'),
        ]);
    }

    /**
     * Create a patient without FHIR integration
     */
    public function withoutFhir(): static
    {
        return $this->state(fn (array $attributes) => [
            'fhir_patient_id' => null,
        ]);
    }

    /**
     * Create a patient with complete information
     */
    public function complete(): static
    {
        return $this->state(fn (array $attributes) => [
            'other_patient_ids' => fake()->numerify('ALT###'),
            'other_patient_names' => fake()->name(),
            'address' => fake()->address(),
            'patient_comments' => fake()->sentence(),
        ]);
    }
}
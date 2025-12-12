<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Create an admin user.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => fake()->name('male'),
            'email' => 'admin.' . fake()->unique()->userName() . '@telepacs',
            'phone' => '08' . fake()->numerify('##########'),
            'nik' => fake()->numerify('##################'),
            'is_active' => true,
        ]);
    }

    /**
     * Create a doctor user.
     */
    public function doctor(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'dr. ' . fake()->name('male'),
            'email' => 'dr.' . fake()->unique()->userName() . '@telepacs',
            'phone' => '08' . fake()->numerify('##########'),
            'nik' => fake()->numerify('##################'),
            'is_active' => true,
        ]);
    }

    /**
     * Create a radiologist user.
     */
    public function radiologist(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'dr. ' . fake()->name('male') . ', Sp.Rad',
            'email' => 'rad.' . fake()->unique()->userName() . '@telepacs',
            'phone' => '08' . fake()->numerify('##########'),
            'nik' => fake()->numerify('##################'),
            'is_active' => true,
        ]);
    }

    /**
     * Create a technician user.
     */
    public function technician(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => fake()->name(),
            'email' => 'tech.' . fake()->unique()->userName() . '@telepacs',
            'phone' => '08' . fake()->numerify('##########'),
            'nik' => fake()->numerify('##################'),
            'is_active' => true,
        ]);
    }

    /**
     * Create a patient user.
     */
    public function patient(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => fake()->name(),
            'email' => 'patient.' . fake()->unique()->userName() . '@telepacs',
            'phone' => '08' . fake()->numerify('##########'),
            'nik' => fake()->numerify('##################'),
            'is_active' => true,
        ]);
    }

    /**
     * Create an inactive user.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
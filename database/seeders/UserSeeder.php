<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['id' => 1],
            [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@telepacs',
                'password' => Hash::make('admintelepacs'),
                'phone' => '085708251737',
                'nik' => '1234567890123456',
                'is_active' => true,
            ]
        );

        // Create sample users for each role
        User::factory()->doctor()->create([
            'email' => 'doctor@telepacs',
            'password' => Hash::make('doctortelepacs'),
        ]);

        User::factory()->radiologist()->create([
            'email' => 'radiologist@telepacs',
            'password' => Hash::make('radtelepacs'),
        ]);

        User::factory()->technician()->create([
            'email' => 'technician@telepacs',
            'password' => Hash::make('techtelepacs'),
        ]);

        User::factory()->patient()->create([
            'email' => 'patient@telepacs',
            'password' => Hash::make('patienttelepacs'),
        ]);

        // Create an inactive user
        User::factory()->inactive()->create([
            'email' => 'inactive@telepacs',
            'password' => Hash::make('inactivetelepacs'),
        ]);
    }
}

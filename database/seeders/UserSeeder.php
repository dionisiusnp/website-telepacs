<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use App\Models\Study;
use App\Models\Series;
use App\Models\Instance;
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



        // Create 2 users with patients and related studies/series/instances
        $user1 = User::factory()->create([
            'phone' => '08' . fake()->numerify('##########'),
        ]);
        $user2 = User::factory()->create([
            'phone' => '08' . fake()->numerify('##########'),
        ]);

        $patient1 = Patient::factory()->complete()->create([
            'user_id' => $user1->id,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        $patient2 = Patient::factory()->complete()->create([
            'user_id' => $user2->id,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        // For each patient, create 3-5 studies with 3-5 series each, and 3-5 instances per series
        foreach ([$patient1, $patient2] as $patient) {
            $studies = Study::factory()->complete()->count(rand(3, 5))->create([
                'patient_id' => $patient->id,
                'uploaded_by' => 1,
            ]);
            foreach ($studies as $study) {
                $series = Series::factory()->complete()->count(rand(3, 5))->create(['study_id' => $study->id]);
                foreach ($series as $serie) {
                    Instance::factory()->complete()->count(rand(3, 5))->create(['series_id' => $serie->id]);
                }
            }
        }
    }
}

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
        $users = $this->admin();
        foreach ($users as $user) {
            User::updateOrCreate(
                ['id' => $user['id']],
                $user
            );
        }
    }

    private function admin() 
    {
        $user = [
            [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@telepacs',
                'password' => Hash::make('admintelepacs'),
                'phone' => '085708251737',
                'is_active' => true,
            ],
        ];
        return $user;
    }
}

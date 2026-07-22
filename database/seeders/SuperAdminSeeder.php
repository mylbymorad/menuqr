<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'phone' => '09120000000',
            'email' => 'admin@example.com',
            'password' => bcrypt('12345678'),
        ]);

        $user->assignRole('Super Admin');
    }
}

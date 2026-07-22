<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Restaurant Owner',
            'phone' => '09121111111',
            'email' => 'owner@example.com',
            'password' => bcrypt('12345678'),
        ]);

        $user->assignRole('Restaurant Owner');
    }
}

<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::create([
            'name' => 'Free',
            'price' => 0,
            'duration_days' => 30,
            'max_products' => 20,
            'max_categories' => 5,
            'is_active' => true,
        ]);

        Plan::create([
            'name' => 'Basic',
            'price' => 500000,
            'duration_days' => 30,
            'max_products' => 100,
            'max_categories' => 20,
            'is_active' => true,
        ]);

        Plan::create([
            'name' => 'Pro',
            'price' => 1000000,
            'duration_days' => 30,
//            'max_products' => -1,
//            'max_categories' => -1,
            'is_active' => true,
        ]);
    }
}

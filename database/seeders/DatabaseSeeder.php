<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@agileagency.com',
            'password' => bcrypt('password'),
        ]);

        // Seed agency data
        $this->call([
            ServiceSeeder::class,
            TeamMemberSeeder::class,
            PricingPlanSeeder::class,
            SettingSeeder::class,
        ]);
    }
}

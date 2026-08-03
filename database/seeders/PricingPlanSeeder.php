<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PricingPlan;

class PricingPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pricingPlans = [
            [
                'name' => 'Basic',
                'price' => 29.00,
                'currency' => 'USD',
                'period' => 'month',
                'description' => 'Perfect for startups',
                'features' => ['5 Projects', '10GB Storage', 'Basic Support', 'Email Integration'],
                'is_featured' => false,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Standard',
                'price' => 59.00,
                'currency' => 'USD',
                'period' => 'month',
                'description' => 'Great for growing businesses',
                'features' => ['15 Projects', '50GB Storage', 'Priority Support', 'Email Integration', 'Analytics'],
                'is_featured' => true,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Premium',
                'price' => 99.00,
                'currency' => 'USD',
                'period' => 'month',
                'description' => 'Best for established companies',
                'features' => ['Unlimited Projects', '200GB Storage', '24/7 Support', 'All Integrations', 'Advanced Analytics', 'Custom Domain'],
                'is_featured' => false,
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($pricingPlans as $plan) {
            PricingPlan::create($plan);
        }
    }
}

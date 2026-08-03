<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'title' => 'Web Design',
                'description' => 'Create beautiful and responsive websites that work on all devices.',
                'icon' => 'fa-desktop',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Development',
                'description' => 'Build robust and scalable web applications using modern technologies.',
                'icon' => 'fa-code',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'SEO Optimization',
                'description' => 'Improve your website ranking on search engines.',
                'icon' => 'fa-search',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Digital Marketing',
                'description' => 'Grow your business with effective digital marketing strategies.',
                'icon' => 'fa-bullhorn',
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}

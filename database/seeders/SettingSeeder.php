<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'site_title',
                'value' => 'Agile Agency',
                'type' => 'string',
                'description' => 'Website title',
            ],
            [
                'key' => 'site_description',
                'value' => 'Professional Web Solutions',
                'type' => 'string',
                'description' => 'Website meta description',
            ],
            [
                'key' => 'contact_email',
                'value' => 'info@agileagency.com',
                'type' => 'string',
                'description' => 'Contact email address',
            ],
            [
                'key' => 'contact_phone',
                'value' => '+1 234 567 8900',
                'type' => 'string',
                'description' => 'Contact phone number',
            ],
            [
                'key' => 'contact_address',
                'value' => '123 Business Street, City, Country',
                'type' => 'string',
                'description' => 'Company address',
            ],
            [
                'key' => 'social_facebook',
                'value' => 'https://facebook.com/agileagency',
                'type' => 'string',
                'description' => 'Facebook page URL',
            ],
            [
                'key' => 'social_twitter',
                'value' => 'https://twitter.com/agileagency',
                'type' => 'string',
                'description' => 'Twitter profile URL',
            ],
            [
                'key' => 'social_linkedin',
                'value' => 'https://linkedin.com/company/agileagency',
                'type' => 'string',
                'description' => 'LinkedIn company URL',
            ],
            [
                'key' => 'social_instagram',
                'value' => 'https://instagram.com/agileagency',
                'type' => 'string',
                'description' => 'Instagram profile URL',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}

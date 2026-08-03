<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeamMember;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teamMembers = [
            [
                'name' => 'John Doe',
                'position' => 'CEO & Founder',
                'bio' => 'Experienced entrepreneur with 15+ years in the industry.',
                'image' => 'team-1.jpg',
                'facebook' => '#',
                'twitter' => '#',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Jane Smith',
                'position' => 'Creative Director',
                'bio' => 'Award-winning designer with a passion for creativity.',
                'image' => 'team-2.jpg',
                'facebook' => '#',
                'twitter' => '#',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Mike Johnson',
                'position' => 'Lead Developer',
                'bio' => 'Full-stack developer specializing in modern web technologies.',
                'image' => 'team-3.jpg',
                'facebook' => '#',
                'twitter' => '#',
                'linkedin' => '#',
                'instagram' => '#',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($teamMembers as $member) {
            TeamMember::create($member);
        }
    }
}

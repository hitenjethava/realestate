<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name' => 'Sophia Laurent',
                'title' => 'Senior Agent',
                'location' => 'Beverly Hills',
                'avatar' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=400&q=80',
                'rating' => 4.9,
                'sales_count' => 320,
                'sales_label' => 'sales',
                'sort_order' => 1,
            ],
            [
                'name' => 'James Whitmore',
                'title' => 'Luxury Specialist',
                'location' => 'Manhattan',
                'avatar' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80',
                'rating' => 4.8,
                'sales_count' => 280,
                'sales_label' => 'sales',
                'sort_order' => 2,
            ],
            [
                'name' => 'Emma Rhodes',
                'title' => 'Coastal Properties',
                'location' => 'Malibu',
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&q=80',
                'rating' => 4.7,
                'sales_count' => 190,
                'sales_label' => 'sales',
                'sort_order' => 3,
            ],
            [
                'name' => 'Marcus Chen',
                'title' => 'Urban Rentals',
                'location' => 'NYC & Austin',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80',
                'rating' => 4.6,
                'sales_count' => 410,
                'sales_label' => 'rentals',
                'sort_order' => 4,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::query()->updateOrCreate(
                ['name' => $member['name']],
                [
                    'name' => $member['name'],
                    'title' => $member['title'],
                    'location' => $member['location'],
                    'avatar' => $member['avatar'],
                    'rating' => $member['rating'],
                    'sales_count' => $member['sales_count'],
                    'sales_label' => $member['sales_label'],
                    'sort_order' => $member['sort_order'],
                    'is_active' => true,
                    'is_featured' => true,
                ]
            );
        }
    }
}

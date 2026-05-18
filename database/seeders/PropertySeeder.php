<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyType;
use App\Models\TeamMember;
use App\Support\PropertyAmenityOptions;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $properties = [
            [
                'title' => 'The Crescent Villa',
                'type' => 'Villa',
                'agent' => 'Sophia Laurent',
                'status' => 'For Sale',
                'price' => 2850000,
                'location' => 'Beverly Hills, CA',
                'area' => 4200,
                'bedrooms' => 5,
                'bathrooms' => 4,
                'garage_spaces' => 2,
                'year_built' => 2021,
                'description' => "A masterpiece of contemporary architecture nestled in the prestigious hills of Beverly Hills. This stunning villa boasts panoramic city views, a resort-style infinity pool, and bespoke Italian interiors. Every detail has been thoughtfully curated for the discerning buyer who demands nothing but perfection.",
                'amenities' => ['Pool', 'Gym', 'Parking', 'WiFi', 'Security', 'Garden', 'Home Theater', 'Wine Cellar'],
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600566753151-384129cf4e3e?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600573472592-401b489a3cdc?w=1200&q=80',
                ],
            ],
            [
                'title' => 'Skyline Penthouse',
                'type' => 'Penthouse',
                'agent' => 'James Whitmore',
                'status' => 'For Sale',
                'price' => 4500000,
                'location' => 'Manhattan, NY',
                'area' => 3100,
                'bedrooms' => 4,
                'bathrooms' => 3,
                'garage_spaces' => 2,
                'year_built' => 2022,
                'description' => "Perched atop one of Manhattan's most coveted addresses, this extraordinary penthouse offers 360-degree views of the iconic New York City skyline. Floor-to-ceiling windows flood the open-plan living spaces with natural light, while the private rooftop terrace provides an unparalleled entertaining experience.",
                'amenities' => ['Pool', 'Gym', 'Parking', 'WiFi', 'Concierge', 'City View', 'Spa', 'Private Terrace'],
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?w=1200&q=80',
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1200&q=80',
                ],
            ],
            [
                'title' => 'Coastal Dream Estate',
                'type' => 'House',
                'agent' => 'Emma Rhodes',
                'status' => 'For Sale',
                'price' => 1950000,
                'location' => 'Malibu, CA',
                'area' => 3600,
                'bedrooms' => 4,
                'bathrooms' => 3,
                'garage_spaces' => 2,
                'year_built' => 2020,
                'description' => "Wake up to breathtaking ocean views every morning in this magnificent coastal estate. Thoughtfully designed to embrace the natural beauty of Malibu, this home features open-plan living spaces, a chef's kitchen, and direct beach access from your own private pathway.",
                'amenities' => ['Beach Access', 'Pool', 'Parking', 'WiFi', 'Ocean View', 'Garden'],
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1200&q=80',
                    'https://images.unsplash.com/photo-1560185893-a55cbc8c57e8?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600047509358-9dc75507daeb?w=1200&q=80',
                ],
            ],
            [
                'title' => 'The Modern Loft',
                'type' => 'Apartment',
                'agent' => 'Marcus Chen',
                'status' => 'For Rent',
                'price' => 8500,
                'price_suffix' => '/mo',
                'location' => 'SoHo, NY',
                'area' => 1800,
                'bedrooms' => 2,
                'bathrooms' => 2,
                'garage_spaces' => 1,
                'year_built' => 2023,
                'description' => "Iconic SoHo loft with exposed brick, soaring 12-foot ceilings, and original cast-iron details seamlessly blended with contemporary finishes. This designer space is a rare find in one of New York's most coveted neighborhoods.",
                'amenities' => ['Parking', 'WiFi', 'Security', 'Gym'],
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1560448204-603b3fc33ddc?w=1200&q=80',
                    'https://images.unsplash.com/photo-1560185127-6ed189bf02f4?w=1200&q=80',
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200&q=80',
                    'https://images.unsplash.com/photo-1615873968403-89e068629265?w=1200&q=80',
                ],
            ],
            [
                'title' => 'Heritage Manor',
                'type' => 'House',
                'agent' => 'Sophia Laurent',
                'status' => 'For Sale',
                'price' => 3200000,
                'location' => 'Hamptons, NY',
                'area' => 5100,
                'bedrooms' => 6,
                'bathrooms' => 5,
                'garage_spaces' => 3,
                'year_built' => 2019,
                'description' => 'A timeless Hamptons estate reimagined for modern luxury living. Set on 2 acres of manicured grounds, Heritage Manor combines classic architectural details with state-of-the-art amenities. Perfect for those who appreciate history, craftsmanship, and elite entertaining.',
                'amenities' => ['Pool', 'Gym', 'Parking', 'WiFi', 'Garden', 'Security', 'Wine Cellar'],
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600573472592-401b489a3cdc?w=1200&q=80',
                ],
            ],
            [
                'title' => 'Lakefront Retreat',
                'type' => 'Villa',
                'agent' => 'Emma Rhodes',
                'status' => 'For Sale',
                'price' => 2100000,
                'location' => 'Lake Tahoe, NV',
                'area' => 3800,
                'bedrooms' => 4,
                'bathrooms' => 3,
                'garage_spaces' => 2,
                'year_built' => 2021,
                'description' => "Escape to your own private lakefront sanctuary. This gorgeous mountain villa offers direct lake access, a private dock, and stunning mountain views from every room. Designed for year-round enjoyment with heated floors, a grand fireplace, and a chef's kitchen.",
                'amenities' => ['Dock', 'Pool', 'Parking', 'WiFi', 'Fireplace', 'Sauna'],
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?w=1200&q=80',
                    'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1200&q=80',
                ],
            ],
            [
                'title' => 'Downtown Studio Deluxe',
                'type' => 'Apartment',
                'agent' => 'Marcus Chen',
                'status' => 'For Rent',
                'price' => 3200,
                'price_suffix' => '/mo',
                'location' => 'Austin, TX',
                'area' => 650,
                'bedrooms' => 1,
                'bathrooms' => 1,
                'garage_spaces' => 0,
                'year_built' => 2023,
                'description' => "Chic downtown studio in the heart of Austin's vibrant arts district. Features polished concrete floors, custom cabinetry, and a private balcony overlooking the city. Walk to top restaurants, bars, and cultural venues.",
                'amenities' => ['WiFi', 'Gym', 'Security', 'City View', 'Cafe', 'Bike Storage'],
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200&q=80',
                    'https://images.unsplash.com/photo-1560448204-603b3fc33ddc?w=1200&q=80',
                    'https://images.unsplash.com/photo-1560185127-6ed189bf02f4?w=1200&q=80',
                    'https://images.unsplash.com/photo-1615873968403-89e068629265?w=1200&q=80',
                ],
            ],
            [
                'title' => 'Prestige Office Tower',
                'type' => 'Commercial',
                'agent' => 'James Whitmore',
                'status' => 'For Rent',
                'price' => 45000,
                'price_suffix' => '/mo',
                'location' => 'Chicago, IL',
                'area' => 12000,
                'bedrooms' => 0,
                'bathrooms' => 8,
                'garage_spaces' => 20,
                'year_built' => 2022,
                'description' => "Premium Class A office space in Chicago's prestigious financial district. This full-floor opportunity offers sweeping lake views, a collaborative open-plan layout, and access to world-class building amenities. Ideal for growing companies that demand excellence.",
                'amenities' => ['Parking', 'WiFi', 'Security', 'Cafe', 'Gym', 'City View', 'Concierge', 'Conference Rooms'],
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1200&q=80',
                    'https://images.unsplash.com/photo-1497366216548-37526070297c?w=1200&q=80',
                    'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1200&q=80',
                    'https://images.unsplash.com/photo-1541746972996-4e0b0f43e02a?w=1200&q=80',
                ],
            ],
            [
                'title' => 'Botanical Garden Home',
                'type' => 'House',
                'agent' => 'Emma Rhodes',
                'status' => 'For Sale',
                'price' => 1650000,
                'location' => 'Portland, OR',
                'area' => 2900,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'garage_spaces' => 1,
                'year_built' => 2020,
                'description' => 'A beautifully curated modern home set within its own botanical garden. This extraordinary property features a Japanese-inspired landscaped garden, a meditation pavilion, and a seamless indoor-outdoor flow that brings nature into every room.',
                'amenities' => ['Garden', 'Parking', 'WiFi', 'Greenhouse', 'Meditation Area'],
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600047509358-9dc75507daeb?w=1200&q=80',
                    'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1200&q=80',
                    'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=1200&q=80',
                ],
            ],
        ];

        foreach ($properties as $data) {
            $type = PropertyType::query()->where('name', $data['type'])->firstOrFail();
            $teamMember = TeamMember::query()->where('name', $data['agent'])->firstOrFail();

            $property = Property::query()->updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'property_type_id' => $type->id,
                    'team_member_id' => $teamMember->id,
                    'title' => $data['title'],
                    'status' => $data['status'],
                    'price' => $data['price'],
                    'price_suffix' => $data['price_suffix'] ?? null,
                    'location' => $data['location'],
                    'area' => $data['area'],
                    'bedrooms' => $data['bedrooms'],
                    'bathrooms' => $data['bathrooms'],
                    'garage_spaces' => $data['garage_spaces'],
                    'year_built' => $data['year_built'],
                    'description' => $data['description'],
                    'amenities' => PropertyAmenityOptions::normalizeMany($data['amenities']),
                    'is_featured' => $data['is_featured'],
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );

            foreach ($data['images'] as $index => $imagePath) {
                PropertyImage::query()->updateOrCreate(
                    [
                        'property_id' => $property->id,
                        'path' => $imagePath,
                    ],
                    [
                        'alt_text' => $property->title,
                        'sort_order' => $index + 1,
                        'is_primary' => $index === 0,
                    ]
                );
            }
        }
    }
}

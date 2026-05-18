<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $publishedAt = Carbon::now()->subDays(7);

        $testimonials = [
            [
                'author_name' => 'Sarah K.',
                'author_role' => 'NYC Penthouse Buyer',
                'author_avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&q=80',
                'content' => 'Luxe Estates exceeded every expectation. They found us a breathtaking penthouse in Manhattan within two weeks. The process was seamless, professional, and genuinely enjoyable.',
                'sort_order' => 1,
            ],
            [
                'author_name' => 'David M.',
                'author_role' => 'Investment Buyer, LA',
                'author_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80',
                'content' => 'I\'ve worked with many agents over the years, but Luxe Estates is in a different league. Their market knowledge and attention to detail helped me secure a property well below asking price.',
                'sort_order' => 2,
            ],
            [
                'author_name' => 'Priya R.',
                'author_role' => 'Malibu Villa Owner',
                'author_avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=100&q=80',
                'content' => 'From the first call to closing day, everything was absolutely perfect. Our dream Malibu home became a reality thanks to the incredible dedication of the Luxe Estates team.',
                'sort_order' => 3,
            ],
            [
                'author_name' => 'Tom W.',
                'author_role' => 'First-Time Buyer',
                'author_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&q=80',
                'content' => 'The EMI calculator and market reports helped me understand exactly what I was investing in. I felt fully informed and confident throughout the entire purchase process.',
                'sort_order' => 4,
            ],
            [
                'author_name' => 'Lisa C.',
                'author_role' => 'Property Seller, Hamptons',
                'author_avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&q=80',
                'content' => 'Sold my Hampton property at 15% above asking price within 10 days. Luxe Estates\' network and marketing strategy is truly world-class.',
                'sort_order' => 5,
            ],
            [
                'author_name' => 'Alex J.',
                'author_role' => 'SoHo Renter',
                'author_avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&q=80',
                'content' => 'Renting through Luxe Estates was the best decision. They matched us with a SoHo loft that checked every single box. The entire experience was elegant and stress-free.',
                'sort_order' => 6,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate([
                'author_name' => $testimonial['author_name'],
            ], [
                'author_name' => $testimonial['author_name'],
                'author_role' => $testimonial['author_role'],
                'author_avatar' => $testimonial['author_avatar'],
                'content' => $testimonial['content'],
                'sort_order' => $testimonial['sort_order'],
                'rating' => 5,
                'is_active' => true,
                'is_featured' => true,
                'submitted_at' => $publishedAt,
                'published_at' => $publishedAt,
            ]);
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_featured_active_testimonials(): void
    {
        Testimonial::query()->create([
            'author_name' => 'Future User',
            'author_role' => 'Verified Buyer',
            'content' => 'This testimonial came from the database.',
            'rating' => 5,
            'is_active' => true,
            'is_featured' => true,
        ]);

        Testimonial::query()->create([
            'author_name' => 'Hidden User',
            'author_role' => 'Draft Reviewer',
            'content' => 'This should not be shown.',
            'rating' => 5,
            'is_active' => false,
            'is_featured' => true,
        ]);

        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertSee('This testimonial came from the database.')
            ->assertDontSee('This should not be shown.');
    }
}

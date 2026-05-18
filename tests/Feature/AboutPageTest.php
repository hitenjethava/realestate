<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_displays_featured_active_team_members(): void
    {
        TeamMember::query()->create([
            'name' => 'Dynamic Agent',
            'title' => 'Market Advisor',
            'location' => 'Ahmedabad',
            'avatar' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=400&q=80',
            'rating' => 4.9,
            'sales_count' => 100,
            'sales_label' => 'sales',
            'is_active' => true,
            'is_featured' => true,
        ]);

        TeamMember::query()->create([
            'name' => 'Hidden Agent',
            'title' => 'Draft Agent',
            'location' => 'Surat',
            'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80',
            'rating' => 4.1,
            'sales_count' => 10,
            'sales_label' => 'sales',
            'is_active' => false,
            'is_featured' => true,
        ]);

        $response = $this->get(route('about'));

        $response
            ->assertOk()
            ->assertSee('Dynamic Agent')
            ->assertDontSee('Hidden Agent');
    }
}

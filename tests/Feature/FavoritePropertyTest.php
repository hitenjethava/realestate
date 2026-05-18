<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\PropertyType;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoritePropertyTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_add_property_to_favorites(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $property = $this->createPublishedProperty();

        $response = $this->actingAs($user)->post(route('favorites.store', $property->id));

        $response->assertOk()->assertJsonFragment(['message' => 'Added to favorites.']);
        $this->assertDatabaseHas('favorite_properties', [
            'user_id' => $user->id,
            'property_id' => $property->id,
        ]);
    }

    public function test_authenticated_user_can_remove_property_from_favorites(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $property = $this->createPublishedProperty();
        $user->favoriteProperties()->attach($property->id);

        $response = $this->actingAs($user)->delete(route('favorites.destroy', $property->id));

        $response->assertOk()->assertJsonFragment(['message' => 'Removed from favorites.']);
        $this->assertDatabaseMissing('favorite_properties', [
            'user_id' => $user->id,
            'property_id' => $property->id,
        ]);
    }

    public function test_guest_cannot_favorite_property(): void
    {
        $property = $this->createPublishedProperty();

        $this->post(route('favorites.store', $property->id))
            ->assertRedirect(route('login'));
    }

    private function createPublishedProperty(): Property
    {
        $type = PropertyType::create([
            'name' => 'Villa',
            'slug' => 'villa',
            'is_active' => true,
        ]);

        $teamMember = TeamMember::create([
            'name' => 'Agent Smith',
            'title' => 'Senior Agent',
            'rating' => 4.9,
            'is_active' => true,
        ]);

        return Property::create([
            'property_type_id' => $type->id,
            'team_member_id' => $teamMember->id,
            'title' => 'Favorite Ready Property',
            'slug' => 'favorite-ready-property',
            'status' => 'For Sale',
            'price' => 990000,
            'location' => 'Austin, TX',
            'area' => 2400,
            'bedrooms' => 4,
            'bathrooms' => 3,
            'garage_spaces' => 2,
            'description' => 'Property for favorite tests.',
            'amenities' => ['pool'],
            'is_featured' => false,
            'is_published' => true,
            'published_at' => now(),
        ]);
    }
}

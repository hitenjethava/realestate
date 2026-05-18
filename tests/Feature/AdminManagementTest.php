<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\PropertyType;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_and_view_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secret123',
            'is_admin' => true,
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_can_create_a_property_with_images(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['is_admin' => true]);
        $type = PropertyType::create(['name' => 'Villa', 'slug' => 'villa', 'is_active' => true]);
        $teamMember = TeamMember::create([
            'name' => 'Agent Smith',
            'title' => 'Senior Agent',
            'rating' => 4.9,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.properties.store'), [
            'property_type_id' => $type->id,
            'team_member_id' => $teamMember->id,
            'title' => 'Test Estate',
            'status' => 'For Sale',
            'price' => 1250000,
            'location' => 'Austin, TX',
            'area' => 2400,
            'bedrooms' => 4,
            'bathrooms' => 3,
            'garage_spaces' => 2,
            'description' => 'A beautiful test estate.',
            'is_featured' => '1',
            'is_published' => '1',
            'images' => [
                UploadedFile::fake()->image('front.jpg'),
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('properties', [
            'title' => 'Test Estate',
            'slug' => 'test-estate',
        ]);
        $this->assertDatabaseCount('property_images', 1);
    }

    public function test_admin_can_update_inquiry_status_and_notes(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $inquiry = Inquiry::create([
            'first_name' => 'Jane',
            'last_name' => 'Buyer',
            'email' => 'jane@example.com',
            'phone' => '1234567890',
            'inquiry_type' => 'buying',
            'subject' => 'Interested in a listing',
            'message' => 'Please call me back.',
            'status' => 'new',
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($admin)->put(route('admin.inquiries.update', $inquiry), [
            'status' => 'contacted',
            'admin_notes' => 'Left a voicemail and sent brochure.',
        ]);

        $response->assertRedirect(route('admin.inquiries.edit', $inquiry));
        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'contacted',
            'admin_notes' => 'Left a voicemail and sent brochure.',
        ]);
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_inquiry_can_be_submitted(): void
    {
        $response = $this->post(route('contact.submit'), [
            'first_name' => 'Hiten',
            'last_name' => 'Patel',
            'email' => 'hiten@gmail.com',
            'phone' => '+91 9876543210',
            'inquiry_type' => 'buying',
            'subject' => 'Need help buying a home',
            'message' => 'Please contact me with options in Ahmedabad.',
        ]);

        $response
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'first_name' => 'Hiten',
            'last_name' => 'Patel',
            'email' => 'hiten@gmail.com',
            'inquiry_type' => 'buying',
            'subject' => 'Need help buying a home',
        ]);
    }

    public function test_inquiry_validation_errors_are_returned(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.submit'), [
            'first_name' => '',
            'last_name' => '',
            'email' => 'invalid-email',
            'inquiry_type' => 'unsupported',
            'subject' => '',
            'message' => '',
        ]);

        $response
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors([
                'first_name',
                'last_name',
                'email',
                'inquiry_type',
                'subject',
                'message',
            ]);
    }

    public function test_inquiry_can_be_submitted_via_json(): void
    {
        $response = $this->postJson(route('contact.submit'), [
            'first_name' => 'Hiten',
            'last_name' => 'Patel',
            'email' => 'hiten@gmail.com',
            'phone' => '+91 9876543210',
            'inquiry_type' => 'general',
            'subject' => 'Need a callback',
            'message' => 'Please call me back tomorrow afternoon.',
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'message' => 'Your inquiry has been submitted successfully. Our team will reach out within 24 hours.',
            ]);

        $this->assertDatabaseHas('inquiries', [
            'email' => 'hiten@gmail.com',
            'inquiry_type' => 'general',
            'subject' => 'Need a callback',
        ]);
    }

    public function test_inquiry_json_validation_errors_are_returned(): void
    {
        $response = $this->postJson(route('contact.submit'), [
            'first_name' => '',
            'last_name' => '',
            'email' => 'invalid-email',
            'inquiry_type' => 'unsupported',
            'subject' => '',
            'message' => '',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'first_name',
                'last_name',
                'email',
                'inquiry_type',
                'subject',
                'message',
            ]);
    }
}

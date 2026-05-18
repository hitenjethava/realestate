<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_public_login_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sign In')
            ->assertSee('Create Account');
    }

    public function test_user_can_register_from_public_auth_page(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Hiten Patel',
            'email' => 'hiten@example.com',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'hiten@example.com',
            'is_admin' => false,
        ]);
    }

    public function test_normal_user_can_sign_in(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'secret123',
            'is_admin' => false,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_cannot_use_normal_user_login(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secret123',
            'is_admin' => true,
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }
}

<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'role' => 'student',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_employer_registration_creates_a_linked_profile(): void
    {
        $this->post('/register', [
            'name' => 'Atelier Indigo', 'role' => 'entreprise',
            'email' => 'atelier@example.com',
            'password' => 'password', 'password_confirmation' => 'password',
        ])->assertRedirect(route('entreprise.create'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('entreprises', [
            'user_id' => auth()->id(), 'email' => 'atelier@example.com',
        ]);
    }

    public function test_admin_registration_is_rejected(): void
    {
        $this->post('/register', [
            'name' => 'Test Admin', 'role' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password', 'password_confirmation' => 'password',
        ])->assertSessionHasErrors('role');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }
}

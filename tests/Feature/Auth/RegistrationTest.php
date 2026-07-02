<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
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

    public function test_new_student_can_register_and_gets_a_student_profile(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'role' => 'student',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'student@example.com')->first();
        $this->assertSame(UserRole::Student, $user->role);
        $this->assertNotNull($user->studentProfile);
        $this->assertNull($user->tutorProfile);
    }

    public function test_new_tutor_can_register_and_gets_a_tutor_profile_with_slug(): void
    {
        $this->post('/register', [
            'name' => 'Rajesh Kumar',
            'email' => 'tutor@example.com',
            'role' => 'tutor',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'tutor@example.com')->first();
        $this->assertSame(UserRole::Tutor, $user->role);
        $this->assertNotNull($user->tutorProfile);
        $this->assertSame('rajesh-kumar', $user->tutorProfile->slug);
        $this->assertNull($user->studentProfile);
    }

    public function test_role_is_required_and_admin_cannot_be_self_registered(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Sneaky',
            'email' => 'sneaky@example.com',
            'role' => 'admin',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'sneaky@example.com']);
    }
}

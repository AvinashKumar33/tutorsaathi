<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_and_lists_featured_tutors(): void
    {
        $approved = TutorProfile::factory()->featured()->create();
        $pending = TutorProfile::factory()->create();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Trusted home tutors')
            ->assertSee($approved->user->name)
            ->assertDontSee($pending->user->name);
    }

    public function test_dashboard_redirects_student_to_student_dashboard(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);

        $this->actingAs($student)->get(route('dashboard'))
            ->assertRedirect(route('student.dashboard'));
    }

    public function test_student_dashboard_renders(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);

        $this->actingAs($student)->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Student Dashboard');
    }

    public function test_dashboard_redirects_tutor_to_tutor_dashboard(): void
    {
        $tutor = User::factory()->create(['role' => UserRole::Tutor]);
        TutorProfile::factory()->create(['user_id' => $tutor->id]);

        $this->actingAs($tutor)->get(route('dashboard'))
            ->assertRedirect(route('tutor.dashboard'));
    }

    public function test_student_cannot_reach_tutor_dashboard(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);

        $this->actingAs($student)->get(route('tutor.dashboard'))->assertForbidden();
    }
}

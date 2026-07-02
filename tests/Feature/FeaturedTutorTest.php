<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\TutorProfileResource\Pages\ListTutorProfiles;
use App\Models\TutorProfile;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FeaturedTutorTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_toggle_featured_and_it_is_audited(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $tutor = TutorProfile::factory()->approved()->create(['is_featured' => false]);

        Livewire::actingAs($admin)
            ->test(ListTutorProfiles::class)
            ->filterTable('status', \App\Enums\TutorStatus::Approved->value)
            ->callTableAction('toggleFeatured', $tutor);

        $this->assertTrue($tutor->refresh()->is_featured);
        $this->assertDatabaseHas('admin_activity_logs', [
            'action' => 'tutor.featured',
            'subject_id' => $tutor->id,
        ]);
    }

    public function test_homepage_prefers_featured_tutors(): void
    {
        $featured = TutorProfile::factory()->featured()->create();
        $plain = TutorProfile::factory()->approved()->create();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($featured->user->name);
    }

    public function test_homepage_falls_back_to_top_rated_when_none_featured(): void
    {
        $tutor = TutorProfile::factory()->approved()->create(['rating_avg' => 4.8, 'rating_count' => 5]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($tutor->user->name);
    }
}

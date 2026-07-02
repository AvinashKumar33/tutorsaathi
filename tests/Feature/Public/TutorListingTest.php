<?php

namespace Tests\Feature\Public;

use App\Models\Subject;
use App\Models\TutorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutorListingTest extends TestCase
{
    use RefreshDatabase;

    public function test_listing_shows_only_approved_tutors(): void
    {
        $approved = TutorProfile::factory()->approved()->create();
        $pending = TutorProfile::factory()->create();   // pending

        $response = $this->get(route('tutors.index'));

        $response->assertOk()
            ->assertSee($approved->user->name)
            ->assertDontSee($pending->user->name);
    }

    public function test_listing_can_filter_by_subject(): void
    {
        $maths = Subject::create(['name' => 'Maths']);
        $science = Subject::create(['name' => 'Science']);

        $mathsTutor = TutorProfile::factory()->approved()->create();
        $mathsTutor->subjects()->attach($maths);

        $scienceTutor = TutorProfile::factory()->approved()->create();
        $scienceTutor->subjects()->attach($science);

        $response = $this->get(route('tutors.index', ['subject' => 'maths']));

        $response->assertOk()
            ->assertSee($mathsTutor->user->name)
            ->assertDontSee($scienceTutor->user->name);
    }

    public function test_invalid_filter_value_is_rejected(): void
    {
        $this->get(route('tutors.index', ['subject' => 'does-not-exist']))
            ->assertSessionHasErrors('subject');
    }

    public function test_detail_page_renders_for_approved_tutor(): void
    {
        $tutor = TutorProfile::factory()->approved()->create(['headline' => 'Expert Physics tutor']);

        $this->get(route('tutors.show', $tutor->slug))
            ->assertOk()
            ->assertSee($tutor->user->name)
            ->assertSee('Expert Physics tutor');
    }

    public function test_detail_page_404_for_pending_or_unknown_tutor(): void
    {
        $pending = TutorProfile::factory()->create();   // pending

        $this->get(route('tutors.show', $pending->slug))->assertNotFound();
        $this->get(route('tutors.show', 'no-such-tutor'))->assertNotFound();
    }
}

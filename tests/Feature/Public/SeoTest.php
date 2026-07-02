<?php

namespace Tests\Feature\Public;

use App\Models\City;
use App\Models\Subject;
use App\Models\TutorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_subject_landing_page_renders_with_seo_title(): void
    {
        Subject::create(['name' => 'Mathematics', 'slug' => 'mathematics']);
        City::create(['name' => 'Pune', 'slug' => 'pune']);

        $this->get(route('seo.subject', 'mathematics'))
            ->assertOk()
            ->assertSee('Mathematics Tutors')
            ->assertSee('Browse by city')
            ->assertSee('Mathematics tutors in Pune');
    }

    public function test_city_landing_page_lists_only_approved_tutors(): void
    {
        $city = City::create(['name' => 'Pune', 'slug' => 'pune']);
        $approved = TutorProfile::factory()->approved()->create(['city_id' => $city->id]);
        $pending = TutorProfile::factory()->create(['city_id' => $city->id]);

        $this->get(route('seo.city', 'pune'))
            ->assertOk()
            ->assertSee('Tutors in Pune')
            ->assertSee($approved->user->name)
            ->assertDontSee($pending->user->name);
    }

    public function test_subject_city_landing_page_renders(): void
    {
        Subject::create(['name' => 'Physics', 'slug' => 'physics']);
        City::create(['name' => 'Mumbai', 'slug' => 'mumbai']);

        $this->get(route('seo.subject_city', ['subject' => 'physics', 'city' => 'mumbai']))
            ->assertOk()
            ->assertSee('Physics Tutors in Mumbai');
    }

    public function test_unknown_landing_slug_returns_404(): void
    {
        $this->get(route('seo.subject', 'no-such-subject'))->assertNotFound();
        $this->get(route('seo.city', 'no-such-city'))->assertNotFound();
    }

    public function test_sitemap_is_valid_xml_and_lists_tutor(): void
    {
        $tutor = TutorProfile::factory()->approved()->create();

        $response = $this->get(route('sitemap'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<urlset', false)
            ->assertSee(route('tutors.show', $tutor->slug), false);
    }

    public function test_robots_txt_points_to_sitemap_and_blocks_private_areas(): void
    {
        $this->get(route('robots'))
            ->assertOk()
            ->assertSee('Sitemap: '.route('sitemap'))
            ->assertSee('Disallow: /admin');
    }
}

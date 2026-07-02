<?php

namespace Tests\Feature\Public;

use App\Models\TutorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SitemapCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_is_cached_between_requests(): void
    {
        $first = TutorProfile::factory()->approved()->create();

        // Prime the cache.
        $this->get(route('sitemap'))->assertOk()->assertSee($first->slug, false);

        // A tutor added after caching should NOT appear until the cache expires/clears.
        $second = TutorProfile::factory()->approved()->create();

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee($first->slug, false)
            ->assertDontSee($second->slug, false);

        // Clearing the cache reveals the new tutor.
        Cache::forget('sitemap.xml');

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee($second->slug, false);
    }
}

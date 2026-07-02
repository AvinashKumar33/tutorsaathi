<?php

namespace Tests\Feature\Public;

use App\Models\TutorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MapSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // MySQL has trig functions natively; SQLite (test DB) does not, so
        // register them on the PDO connection to exercise the real Haversine SQL.
        if (DB::connection()->getDriverName() === 'sqlite') {
            $pdo = DB::connection()->getPdo();
            $pdo->sqliteCreateFunction('acos', 'acos', 1);
            $pdo->sqliteCreateFunction('cos', 'cos', 1);
            $pdo->sqliteCreateFunction('sin', 'sin', 1);
            $pdo->sqliteCreateFunction('radians', fn ($deg) => deg2rad((float) $deg), 1);
        }
    }

    public function test_radius_search_returns_nearby_and_excludes_far_tutors(): void
    {
        // Pune centre.
        $lat = 18.5204;
        $lng = 73.8567;

        $near = TutorProfile::factory()->approved()->create([
            'latitude' => 18.5300, 'longitude' => 73.8600,   // ~1 km away
        ]);
        $far = TutorProfile::factory()->approved()->create([
            'latitude' => 19.0760, 'longitude' => 72.8777,   // Mumbai, ~150 km
        ]);

        $response = $this->get(route('tutors.index', [
            'lat' => $lat, 'lng' => $lng, 'radius' => 10,
        ]));

        $response->assertOk()
            ->assertSee($near->user->name)
            ->assertDontSee($far->user->name);
    }

    public function test_tutor_without_coordinates_is_excluded_from_radius_search(): void
    {
        $noCoords = TutorProfile::factory()->approved()->create([
            'latitude' => null, 'longitude' => null,
        ]);

        $this->get(route('tutors.index', ['lat' => 18.52, 'lng' => 73.85, 'radius' => 50]))
            ->assertOk()
            ->assertDontSee($noCoords->user->name);
    }

    public function test_invalid_coordinates_are_rejected(): void
    {
        $this->get(route('tutors.index', ['lat' => 999, 'lng' => 73.85]))
            ->assertSessionHasErrors('lat');
    }

    public function test_lat_without_lng_is_rejected(): void
    {
        $this->get(route('tutors.index', ['lat' => 18.52]))
            ->assertSessionHasErrors('lng');
    }
}

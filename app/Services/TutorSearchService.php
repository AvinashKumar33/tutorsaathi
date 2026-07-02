<?php

namespace App\Services;

use App\Enums\TeachingMode;
use App\Models\TutorProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class TutorSearchService
{
    /** Default radius (km) when a location is given without an explicit radius. */
    private const DEFAULT_RADIUS_KM = 15;

    /**
     * Build and run the public tutor search. Only approved tutors are ever
     * returned. Filters are taken from the validated request input.
     *
     * @param  array<string, mixed>  $filters
     */
    public function search(array $filters): LengthAwarePaginator
    {
        $query = TutorProfile::query()
            ->approved()
            ->with(['user:id,name', 'city:id,name,slug', 'subjects:id,name'])
            ->withCount('subjects');

        $this->applySubject($query, $filters['subject'] ?? null);
        $this->applyClass($query, $filters['class'] ?? null);
        $this->applyCity($query, $filters['city'] ?? null);
        $this->applyMode($query, $filters['mode'] ?? null);
        $this->applyMaxFee($query, $filters['fee_max'] ?? null);
        $this->applyMinRating($query, $filters['rating'] ?? null);

        // Location (radius) search takes over ordering when coordinates are given.
        $nearby = $this->applyNearby(
            $query,
            $filters['lat'] ?? null,
            $filters['lng'] ?? null,
            $filters['radius'] ?? null,
        );

        if (! $nearby) {
            $this->applySort($query, $filters['sort'] ?? null);
        }

        return $query->paginate(12)->withQueryString();
    }

    private function applySubject(Builder $query, ?string $slug): void
    {
        if ($slug) {
            $query->whereHas('subjects', fn (Builder $q) => $q->where('slug', $slug));
        }
    }

    private function applyClass(Builder $query, ?string $slug): void
    {
        if ($slug) {
            $query->whereHas('classLevels', fn (Builder $q) => $q->where('slug', $slug));
        }
    }

    private function applyCity(Builder $query, ?string $slug): void
    {
        if ($slug) {
            $query->whereHas('city', fn (Builder $q) => $q->where('slug', $slug));
        }
    }

    private function applyMode(Builder $query, ?string $mode): void
    {
        $enum = TeachingMode::tryFrom((string) $mode);

        if ($enum === null) {
            return;
        }

        // "both" tutors match either filter; a home/online filter also matches "both".
        $query->whereIn('teaching_mode', [$enum->value, TeachingMode::Both->value]);
    }

    private function applyMaxFee(Builder $query, mixed $feeMax): void
    {
        if (is_numeric($feeMax)) {
            $query->where('fee_min', '<=', (int) $feeMax);
        }
    }

    private function applyMinRating(Builder $query, mixed $rating): void
    {
        if (is_numeric($rating)) {
            $query->where('rating_avg', '>=', (float) $rating);
        }
    }

    /**
     * Radius search using the MySQL Haversine formula (no PostGIS needed).
     * Returns true when a location filter was applied so the caller can skip
     * the normal sort and keep the nearest-first ordering.
     */
    private function applyNearby(Builder $query, mixed $lat, mixed $lng, mixed $radius): bool
    {
        if (! is_numeric($lat) || ! is_numeric($lng)) {
            return false;
        }

        // Cast + format with a fixed decimal point (locale-independent, no
        // exponent) so the values can be embedded directly — safe because they
        // are numeric. This avoids fragile placeholder-binding alignment with
        // paginate()/withCount()/with() on the same query.
        $lat = sprintf('%.7F', (float) $lat);
        $lng = sprintf('%.7F', (float) $lng);
        $radius = sprintf('%.4F', is_numeric($radius) ? (float) $radius : self::DEFAULT_RADIUS_KM);

        $haversine = "(6371 * acos(cos(radians($lat)) * cos(radians(latitude)) "
            ."* cos(radians(longitude) - radians($lng)) + sin(radians($lat)) * sin(radians(latitude))))";

        $query->select('tutor_profiles.*')
            ->selectRaw("$haversine AS distance")
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereRaw("$haversine <= $radius")
            ->orderBy('distance');

        return true;
    }

    private function applySort(Builder $query, ?string $sort): void
    {
        match ($sort) {
            'fee_low' => $query->orderByRaw('fee_min IS NULL, fee_min asc'),
            'fee_high' => $query->orderByDesc('fee_min'),
            'rating' => $query->orderByDesc('rating_avg')->orderByDesc('rating_count'),
            'latest' => $query->latest(),
            // Default "relevance": featured first, then best rated, then newest.
            default => $query->orderByDesc('is_featured')
                ->orderByDesc('rating_avg')
                ->latest(),
        };
    }
}

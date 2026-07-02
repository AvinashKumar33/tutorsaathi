<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\ClassLevel;
use App\Models\Subject;
use App\Services\TutorSearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TutorListingController extends Controller
{
    public function index(Request $request, TutorSearchService $search): View
    {
        $filters = $request->validate([
            'subject' => ['nullable', 'string', 'exists:subjects,slug'],
            'class' => ['nullable', 'string', 'exists:class_levels,slug'],
            'city' => ['nullable', 'string', 'exists:cities,slug'],
            'mode' => ['nullable', 'in:home,online,both'],
            'fee_max' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'sort' => ['nullable', 'in:relevance,fee_low,fee_high,rating,latest'],
            'lat' => ['nullable', 'numeric', 'between:-90,90', 'required_with:lng'],
            'lng' => ['nullable', 'numeric', 'between:-180,180', 'required_with:lat'],
            'radius' => ['nullable', 'numeric', 'min:1', 'max:200'],
        ]);

        $tutors = $search->search($filters);

        // Coordinates for markers (only tutors on the current page that have them).
        $mapPoints = $tutors->getCollection()
            ->filter(fn ($t) => $t->latitude && $t->longitude)
            ->map(fn ($t) => [
                'name' => $t->user->name,
                'lat' => (float) $t->latitude,
                'lng' => (float) $t->longitude,
                'url' => route('tutors.show', $t->slug),
                'fee' => $t->fee_min,
            ])->values();

        return view('public.tutors.index', [
            'tutors' => $tutors,
            'filters' => $filters,
            'mapPoints' => $mapPoints,
            'subjects' => Subject::active()->orderBy('name')->get(),
            'classLevels' => ClassLevel::active()->orderBy('sort_order')->get(),
            'cities' => City::active()->orderBy('name')->get(),
        ]);
    }
}

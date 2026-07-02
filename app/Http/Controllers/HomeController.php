<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Subject;
use App\Models\TutorProfile;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $withRelations = fn ($q) => $q->with(['user:id,name', 'city:id,name']);

        // Prefer genuinely featured tutors; fall back to top-rated if none.
        $featuredTutors = $withRelations(
            TutorProfile::approved()->where('is_featured', true)->latest()
        )->limit(6)->get();

        if ($featuredTutors->isEmpty()) {
            $featuredTutors = $withRelations(
                TutorProfile::approved()->orderByDesc('rating_avg')->latest()
            )->limit(6)->get();
        }

        return view('home', [
            'featuredTutors' => $featuredTutors,
            'subjects' => Subject::active()->orderBy('name')->limit(12)->get(),
            'cities' => City::active()->orderBy('name')->limit(12)->get(),
            'tutorCount' => TutorProfile::approved()->count(),
        ]);
    }
}

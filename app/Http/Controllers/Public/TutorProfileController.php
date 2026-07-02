<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TutorProfile;
use Illuminate\View\View;

class TutorProfileController extends Controller
{
    /**
     * Show a single approved tutor by slug. Pending/rejected/soft-deleted
     * tutors return a 404 — they are never publicly visible.
     */
    public function show(string $slug): View
    {
        $tutor = TutorProfile::approved()
            ->with([
                'user:id,name',
                'city:id,name,slug',
                'board:id,name',
                'subjects:id,name',
                'classLevels:id,name,sort_order',
                'reviews' => fn ($q) => $q->approved()->with('student:id,name')->latest()->limit(10),
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $isSaved = ($user = request()->user())
            && $user->isStudent()
            && $user->savedTutors()->whereKey($tutor->id)->exists();

        return view('public.tutors.show', [
            'tutor' => $tutor,
            'isSaved' => $isSaved,
        ]);
    }
}

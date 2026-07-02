<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\TutorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavedTutorController extends Controller
{
    public function index(Request $request): View
    {
        $tutors = $request->user()->savedTutors()
            ->approved()
            ->with(['user:id,name', 'city:id,name,slug'])
            ->withCount('subjects')
            ->orderByDesc('saved_tutors.created_at')
            ->paginate(12);

        return view('student.saved.index', compact('tutors'));
    }

    /**
     * Toggle a tutor in the student's saved list.
     */
    public function toggle(Request $request, string $slug): RedirectResponse
    {
        $tutor = TutorProfile::approved()->where('slug', $slug)->firstOrFail();

        $result = $request->user()->savedTutors()->toggle($tutor->id);

        $saved = ! empty($result['attached']);

        return back()->with('status', $saved ? 'tutor-saved' : 'tutor-unsaved');
    }
}

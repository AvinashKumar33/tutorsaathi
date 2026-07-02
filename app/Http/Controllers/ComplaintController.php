<?php

namespace App\Http\Controllers;

use App\Enums\ComplaintStatus;
use App\Http\Requests\StoreComplaintRequest;
use App\Models\TutorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $complaints = $request->user()->complaints()
            ->with('tutorProfile.user:id,name')
            ->latest()
            ->paginate(15);

        return view('complaints.index', compact('complaints'));
    }

    public function create(Request $request): View
    {
        // Optionally pre-select a tutor (e.g. "report" from a tutor page).
        $tutor = null;
        if ($slug = $request->query('tutor')) {
            $tutor = TutorProfile::approved()->with('user:id,name')->where('slug', $slug)->first();
        }

        return view('complaints.create', ['tutor' => $tutor]);
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $request->user()->complaints()->create([
            ...$request->validated(),
            'status' => ComplaintStatus::Open,
        ]);

        return redirect()
            ->route('complaints.index')
            ->with('status', 'complaint-filed');
    }
}

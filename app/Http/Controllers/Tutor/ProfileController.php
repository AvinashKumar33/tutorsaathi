<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\UpdateTutorProfileRequest;
use App\Models\Board;
use App\Models\City;
use App\Models\ClassLevel;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $profile = $request->user()->tutorProfile()
            ->with(['subjects:id', 'classLevels:id', 'documents'])
            ->firstOrFail();

        return view('tutor.profile.edit', [
            'profile' => $profile,
            'subjects' => Subject::active()->orderBy('name')->get(),
            'classLevels' => ClassLevel::active()->orderBy('sort_order')->get(),
            'boards' => Board::active()->orderBy('name')->get(),
            'cities' => City::active()->orderBy('name')->get(),
            'selectedSubjects' => $profile->subjects->pluck('id')->all(),
            'selectedClassLevels' => $profile->classLevels->pluck('id')->all(),
        ]);
    }

    public function update(UpdateTutorProfileRequest $request): RedirectResponse
    {
        $profile = $request->user()->tutorProfile()->firstOrFail();
        $this->authorize('update', $profile);

        $data = $request->safe()->except(['photo', 'subjects', 'class_levels']);

        if ($request->hasFile('photo')) {
            if ($profile->photo) {
                Storage::disk('public')->delete($profile->photo);
            }
            $data['photo'] = $request->file('photo')->store('tutor-photos', 'public');
        }

        $profile->update($data);
        $profile->subjects()->sync($request->validated('subjects', []));
        $profile->classLevels()->sync($request->validated('class_levels', []));

        return redirect()
            ->route('tutor.profile.edit')
            ->with('status', 'profile-updated');
    }
}

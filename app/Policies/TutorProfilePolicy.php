<?php

namespace App\Policies;

use App\Models\TutorProfile;
use App\Models\User;

class TutorProfilePolicy
{
    /**
     * The owning tutor may manage their own profile. Admins are granted
     * everything via the Gate::before hook in AppServiceProvider.
     */
    public function update(User $user, TutorProfile $tutorProfile): bool
    {
        return $user->id === $tutorProfile->user_id;
    }

    public function manageDocuments(User $user, TutorProfile $tutorProfile): bool
    {
        return $user->id === $tutorProfile->user_id;
    }
}

<?php

namespace App\Models;

use App\Enums\RequestStatus;
use App\Enums\TeachingMode;
use Database\Factories\TuitionRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class TuitionRequest extends Model
{
    /** @use HasFactory<TuitionRequestFactory> */
    use HasFactory;

    /**
     * Protected contact fields. Hidden by default so an accidental
     * ->toArray()/->toJson() (e.g. an API response) never leaks them.
     */
    protected $hidden = [
        'student_name',
        'parent_name',
        'phone',
        'email',
        'message',
    ];

    protected $fillable = [
        'student_id',
        'tutor_profile_id',
        'subject_id',
        'class_level_id',
        'city_id',
        'mode',
        'area',
        'preferred_time',
        'student_name',
        'parent_name',
        'phone',
        'email',
        'message',
        'status',
        'contact_released',
        'released_at',
        'released_by',
    ];

    protected function casts(): array
    {
        return [
            'mode' => TeachingMode::class,
            'status' => RequestStatus::class,
            'contact_released' => 'boolean',
            'released_at' => 'datetime',
        ];
    }

    /**
     * The tutor-facing hint: only the student's first name is ever exposed
     * before the admin releases the full contact.
     */
    public function firstName(): string
    {
        return Str::of($this->student_name)->trim()->explode(' ')->first() ?: 'Student';
    }

    public function isReleased(): bool
    {
        return $this->contact_released;
    }

    /**
     * Whether the given user may see the full contact details.
     * Admins always may; the owning tutor may only after release.
     */
    public function contactVisibleTo(User $user): bool
    {
        if ($user->isAdmin() || $user->id === $this->student_id) {
            return true;
        }

        return $this->isReleased() && $user->id === $this->tutorProfile?->user_id;
    }

    // Relationships -------------------------------------------------------

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function classLevel(): BelongsTo
    {
        return $this->belongsTo(ClassLevel::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function releasedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'released_by');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}

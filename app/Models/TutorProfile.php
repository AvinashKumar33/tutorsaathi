<?php

namespace App\Models;

use App\Enums\FeeType;
use App\Enums\TeachingMode;
use App\Enums\TutorStatus;
use Database\Factories\TutorProfileFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class TutorProfile extends Model
{
    /** @use HasFactory<TutorProfileFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'slug',
        'photo',
        'headline',
        'bio',
        'qualification',
        'experience_years',
        'teaching_mode',
        'board_id',
        'fee_min',
        'fee_max',
        'fee_type',
        'availability_text',
        'city_id',
        'area',
        'latitude',
        'longitude',
        'status',
        'is_featured',
        'rating_avg',
        'rating_count',
    ];

    protected function casts(): array
    {
        return [
            'teaching_mode' => TeachingMode::class,
            'fee_type' => FeeType::class,
            'status' => TutorStatus::class,
            'is_featured' => 'boolean',
            'experience_years' => 'integer',
            'fee_min' => 'integer',
            'fee_max' => 'integer',
            'rating_avg' => 'decimal:2',
            'rating_count' => 'integer',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TutorProfile $profile) {
            if (empty($profile->slug)) {
                $name = $profile->user?->name
                    ?? User::find($profile->user_id)?->name
                    ?? 'tutor';
                $profile->slug = static::uniqueSlug(Str::slug($name));
            }
        });
    }

    protected static function uniqueSlug(string $base): string
    {
        $base = $base !== '' ? $base : 'tutor';
        $slug = $base;
        $suffix = 2;

        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Relationships -------------------------------------------------------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function board(): BelongsTo
    {
        return $this->belongsTo(Board::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(TutorDocument::class);
    }

    public function tuitionRequests(): HasMany
    {
        return $this->hasMany(TuitionRequest::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class);
    }

    public function classLevels(): BelongsToMany
    {
        return $this->belongsToMany(ClassLevel::class);
    }

    // Scopes --------------------------------------------------------------

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', TutorStatus::Approved);
    }
}

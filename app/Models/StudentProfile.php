<?php

namespace App\Models;

use App\Enums\TeachingMode;
use Database\Factories\StudentProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    /** @use HasFactory<StudentProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'parent_name',
        'class_level_id',
        'city_id',
        'preferred_mode',
        'area',
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'preferred_mode' => TeachingMode::class,
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function classLevel(): BelongsTo
    {
        return $this->belongsTo(ClassLevel::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}

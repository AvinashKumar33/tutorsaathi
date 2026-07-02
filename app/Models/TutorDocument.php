<?php

namespace App\Models;

use App\Enums\DocumentType;
use App\Enums\TutorStatus;
use Database\Factories\TutorDocumentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorDocument extends Model
{
    /** @use HasFactory<TutorDocumentFactory> */
    use HasFactory;

    protected $fillable = [
        'tutor_profile_id',
        'type',
        'original_name',
        'path',
        'mime_type',
        'size',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'type' => DocumentType::class,
            'status' => TutorStatus::class,
            'size' => 'integer',
        ];
    }

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicalNote extends Model
{
    protected $fillable = [
        'clinical_encounter_id',
        'patient_id',
        'author_id',
        'note_type',
        'title',
        'note_content',
        'recorded_at',
        'is_confidential',
    ];

    protected function casts(): array
    {
        return [
            'recorded_at' => 'datetime',
            'is_confidential' => 'boolean',
        ];
    }

    public function clinicalEncounter(): BelongsTo
    {
        return $this->belongsTo(ClinicalEncounter::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
